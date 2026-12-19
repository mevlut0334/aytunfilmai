<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppController extends Controller
{
    public function index(): View
    {
        $apps = App::with('developer')->latest()->get();

        return view('admin.apps.index', ['apps' => $apps]);
    }

    public function create(): View
    {
        return view('admin.apps.form', [
            'app' => null,
            'developers' => $this->developerOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:apps,slug'],
            'developer_id' => ['required', Rule::in($this->developerOptions()->pluck('id')->all())],
        ], $this->messages(), $this->attributes());

        $app = new App();
        $app->name = $data['name'];
        $app->slug = $data['slug'];
        $app->developer_id = $data['developer_id'];
        $app->save();

        return redirect()->route('admin.apps.index')->with('status', $app->name.' eklendi.');
    }

    public function edit(App $app): View
    {
        return view('admin.apps.form', [
            'app' => $app,
            'developers' => $this->developerOptions($app),
        ]);
    }

    public function update(Request $request, App $app): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'developer_id' => ['required', Rule::in($this->developerOptions($app)->pluck('id')->all())],
        ], $this->messages(), $this->attributes());

        $app->name = $data['name'];
        $app->developer_id = $data['developer_id'];
        $app->save();

        return redirect()->route('admin.apps.index')->with('status', $app->name.' güncellendi.');
    }

    /**
     * Seçilebilecek geliştiriciler: yalnızca onaylılar.
     * Düzenlemede mevcut sahip, durumu ne olursa olsun listede kalır.
     */
    private function developerOptions(?App $app = null)
    {
        return User::where('role', User::ROLE_DEVELOPER)
            ->where(function ($query) use ($app) {
                $query->where('status', User::STATUS_APPROVED);

                if ($app) {
                    $query->orWhere('id', $app->developer_id);
                }
            })
            ->orderBy('name')
            ->get();
    }

    private function messages(): array
    {
        return [
            'slug.regex' => 'Slug yalnızca küçük harf, rakam ve tire içerebilir (ör. test-app).',
            'developer_id.in' => 'Lütfen listeden onaylı bir geliştirici seçin.',
        ];
    }

    private function attributes(): array
    {
        return [
            'name' => 'Uygulama adı',
            'slug' => 'Slug',
            'developer_id' => 'Geliştirici',
        ];
    }
}
