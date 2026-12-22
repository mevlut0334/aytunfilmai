<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LanguageController extends Controller
{
    public function index()
    {
        $languages = Language::orderByDesc('is_default')->orderBy('name')->get();

        return view('admin.languages.index', compact('languages'));
    }

    public function create()
    {
        return view('admin.languages.form', ['language' => new Language()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:10', 'regex:/^[a-z]{2,3}(-[A-Z]{2})?$/', 'unique:languages,code'],
            'name' => ['required', 'string', 'max:255'],
        ], [
            'code.required' => 'Dil kodu zorunludur.',
            'code.max' => 'Dil kodu en fazla 10 karakter olabilir.',
            'code.regex' => 'Dil kodu "tr", "en" ya da "pt-BR" biçiminde olmalıdır.',
            'code.unique' => 'Bu dil kodu zaten kayıtlı.',
            'name.required' => 'Dil adı zorunludur.',
            'name.max' => 'Dil adı en fazla 255 karakter olabilir.',
        ]);

        Language::create($data + ['is_active' => false, 'is_default' => false]);

        return redirect()->route('admin.languages.index')
            ->with('success', 'Dil eklendi. Hazır olunca aktif yapabilirsiniz.');
    }

    public function edit(Language $language)
    {
        return view('admin.languages.form', compact('language'));
    }

    public function update(Request $request, Language $language)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ], [
            'name.required' => 'Dil adı zorunludur.',
            'name.max' => 'Dil adı en fazla 255 karakter olabilir.',
        ]);

        $language->update($data);

        return redirect()->route('admin.languages.index')
            ->with('success', 'Dil güncellendi.');
    }

    public function toggle(Language $language)
    {
        if ($language->is_default) {
            return back()->with('error', 'Varsayılan dil pasife alınamaz.');
        }

        $language->update(['is_active' => ! $language->is_active]);

        return back()->with('success', 'Dil durumu güncellendi.');
    }

    public function makeDefault(Language $language)
    {
        DB::transaction(function () use ($language) {
            Language::where('id', '!=', $language->id)->update(['is_default' => false]);

            $language->update(['is_default' => true, 'is_active' => true]);
        });

        return back()->with('success', 'Varsayılan dil değiştirildi.');
    }
}
