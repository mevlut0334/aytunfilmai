<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\Viewer;
use Illuminate\View\View;

class ViewerController extends Controller
{
    /**
     * Seçilen uygulamanın izleyicileri (salt okunur), en yeni üstte.
     */
    public function index(App $app): View
    {
        $viewers = Viewer::with('language')
            ->where('app_id', $app->id)
            ->orderByDesc('id')
            ->paginate(50);

        $total = $viewers->total();
        $accounts = Viewer::where('app_id', $app->id)->whereNotNull('email')->count();

        return view('admin.viewers.index', [
            'app' => $app,
            'viewers' => $viewers,
            'total' => $total,
            'accounts' => $accounts,
            'guests' => $total - $accounts,
        ]);
    }
}
