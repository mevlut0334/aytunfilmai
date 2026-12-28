<?php

use App\Http\Controllers\Admin\AdSettingController;
use App\Http\Controllers\Admin\AppController;
use App\Http\Controllers\Admin\AppStoreCredentialController;
use App\Http\Controllers\Admin\ApprovedEpisodeController;
use App\Http\Controllers\Admin\AutonomousController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContentRequestController;
use App\Http\Controllers\Admin\CreditController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeveloperApplicationController;
use App\Http\Controllers\Admin\EpisodeController;
use App\Http\Controllers\Admin\HomeSectionController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\SeasonController;
use App\Http\Controllers\Admin\SeriesController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SlideController;
use App\Http\Controllers\Admin\SuperAdminController;
use App\Http\Controllers\Admin\UiTranslationController;
use App\Http\Controllers\Admin\ViewerController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'approved', 'role:super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/basvurular', [DeveloperApplicationController::class, 'index'])->name('applications');
        Route::post('/basvurular/{user}/onayla', [DeveloperApplicationController::class, 'approve'])->name('applications.approve');
        Route::post('/basvurular/{user}/reddet', [DeveloperApplicationController::class, 'reject'])->name('applications.reject');
        Route::get('/gelistiriciler', [DeveloperApplicationController::class, 'developers'])->name('developers');

        Route::get('/gelistiriciler/{user}/bakiye', [CreditController::class, 'show'])->name('credits.show');
        Route::post('/gelistiriciler/{user}/bakiye', [CreditController::class, 'store'])->name('credits.store');

        Route::get('/talepler', [ContentRequestController::class, 'index'])->name('requests.index');
        Route::post('/talepler/{contentRequest}/iptal', [ContentRequestController::class, 'cancel'])->name('requests.cancel');
        Route::post('/talepler/bolumler/{episode}/tekrar-onaya', [ContentRequestController::class, 'resubmit'])->name('requests.resubmit');
        Route::get('/talep-gorselleri/{image}', [ContentRequestController::class, 'image'])->name('requests.images.show');

        Route::get('/onaylananlar', [ApprovedEpisodeController::class, 'index'])->name('approved.index');
        Route::post('/onaylananlar/{episode}/yayin', [ApprovedEpisodeController::class, 'publish'])->name('approved.publish');

        Route::get('/otonom', [AutonomousController::class, 'index'])->name('autonomous.index');
        Route::post('/otonom/{app}/kalan', [AutonomousController::class, 'updateRemaining'])->name('autonomous.remaining');
        Route::post('/otonom/{app}/yeni-dongu', [AutonomousController::class, 'newCycle'])->name('autonomous.cycle');

        Route::get('/uygulamalar', [AppController::class, 'index'])->name('apps.index');
        Route::get('/uygulamalar/ekle', [AppController::class, 'create'])->name('apps.create');
        Route::post('/uygulamalar', [AppController::class, 'store'])->name('apps.store');
        Route::get('/uygulamalar/{app}/duzenle', [AppController::class, 'edit'])->name('apps.edit');
        Route::put('/uygulamalar/{app}', [AppController::class, 'update'])->name('apps.update');

        Route::get('/uygulamalar/{app}/izleyiciler', [ViewerController::class, 'index'])->name('viewers.index');

        Route::get('/uygulamalar/{app}/reklam', [AdSettingController::class, 'edit'])->name('ad-settings.edit');
        Route::put('/uygulamalar/{app}/reklam', [AdSettingController::class, 'update'])->name('ad-settings.update');

        Route::get('/uygulamalar/{app}/magaza', [AppStoreCredentialController::class, 'edit'])->name('store-settings.edit');
        Route::put('/uygulamalar/{app}/magaza', [AppStoreCredentialController::class, 'update'])->name('store-settings.update');

        Route::get('/uygulamalar/{app}/ana-sayfa', [HomeSectionController::class, 'index'])->name('home-sections.index');
        Route::get('/uygulamalar/{app}/ana-sayfa/ekle', [HomeSectionController::class, 'create'])->name('home-sections.create');
        Route::post('/uygulamalar/{app}/ana-sayfa', [HomeSectionController::class, 'store'])->name('home-sections.store');
        Route::get('/uygulamalar/{app}/ana-sayfa/{section}/duzenle', [HomeSectionController::class, 'edit'])->name('home-sections.edit');
        Route::put('/uygulamalar/{app}/ana-sayfa/{section}', [HomeSectionController::class, 'update'])->name('home-sections.update');
        Route::delete('/uygulamalar/{app}/ana-sayfa/{section}', [HomeSectionController::class, 'destroy'])->name('home-sections.destroy');
        Route::post('/uygulamalar/{app}/ana-sayfa/{section}/tasi', [HomeSectionController::class, 'move'])->name('home-sections.move');
        Route::post('/uygulamalar/{app}/ana-sayfa/{section}/diziler', [HomeSectionController::class, 'addItem'])->name('home-sections.items.store');
        Route::delete('/uygulamalar/{app}/ana-sayfa/{section}/diziler/{item}', [HomeSectionController::class, 'removeItem'])->name('home-sections.items.destroy');
        Route::post('/uygulamalar/{app}/ana-sayfa/{section}/diziler/{item}/tasi', [HomeSectionController::class, 'moveItem'])->name('home-sections.items.move');

        Route::get('/uygulamalar/{app}/slider', [SlideController::class, 'index'])->name('slides.index');
        Route::get('/uygulamalar/{app}/slider/ekle', [SlideController::class, 'create'])->name('slides.create');
        Route::post('/uygulamalar/{app}/slider', [SlideController::class, 'store'])->name('slides.store');
        Route::get('/uygulamalar/{app}/slider/{slide}/duzenle', [SlideController::class, 'edit'])->name('slides.edit');
        Route::put('/uygulamalar/{app}/slider/{slide}', [SlideController::class, 'update'])->name('slides.update');
        Route::delete('/uygulamalar/{app}/slider/{slide}', [SlideController::class, 'destroy'])->name('slides.destroy');
        Route::post('/uygulamalar/{app}/slider/{slide}/tasi', [SlideController::class, 'move'])->name('slides.move');

        Route::get('/diziler', [SeriesController::class, 'index'])->name('series.index');
        Route::get('/diziler/ekle', [SeriesController::class, 'create'])->name('series.create');
        Route::post('/diziler', [SeriesController::class, 'store'])->name('series.store');
        Route::get('/diziler/{series}/duzenle', [SeriesController::class, 'edit'])->name('series.edit');
        Route::put('/diziler/{series}', [SeriesController::class, 'update'])->name('series.update');
        Route::delete('/diziler/{series}', [SeriesController::class, 'destroy'])->name('series.destroy');

        Route::get('/diziler/{series}/sezonlar', [SeasonController::class, 'index'])->name('seasons.index');
        Route::get('/diziler/{series}/sezonlar/ekle', [SeasonController::class, 'create'])->name('seasons.create');
        Route::post('/diziler/{series}/sezonlar', [SeasonController::class, 'store'])->name('seasons.store');
        Route::get('/sezonlar/{season}/duzenle', [SeasonController::class, 'edit'])->name('seasons.edit');
        Route::put('/sezonlar/{season}', [SeasonController::class, 'update'])->name('seasons.update');
        Route::delete('/sezonlar/{season}', [SeasonController::class, 'destroy'])->name('seasons.destroy');

        Route::get('/sezonlar/{season}/bolumler', [EpisodeController::class, 'index'])->name('episodes.index');
        Route::get('/sezonlar/{season}/bolumler/ekle', [EpisodeController::class, 'create'])->name('episodes.create');
        Route::post('/sezonlar/{season}/bolumler', [EpisodeController::class, 'store'])->name('episodes.store');
        Route::get('/bolumler/{episode}/duzenle', [EpisodeController::class, 'edit'])->name('episodes.edit');
        Route::put('/bolumler/{episode}', [EpisodeController::class, 'update'])->name('episodes.update');
        Route::delete('/bolumler/{episode}', [EpisodeController::class, 'destroy'])->name('episodes.destroy');
        Route::post('/bolumler/{episode}/yayin', [EpisodeController::class, 'togglePublish'])->name('episodes.publish');
        Route::post('/bolumler/{episode}/premium', [EpisodeController::class, 'togglePremium'])->name('episodes.premium');

        Route::get('/kategoriler', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/kategoriler/ekle', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/kategoriler', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/kategoriler/{category}/duzenle', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/kategoriler/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/kategoriler/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/diller', [LanguageController::class, 'index'])->name('languages.index');
        Route::get('/diller/ekle', [LanguageController::class, 'create'])->name('languages.create');
        Route::post('/diller', [LanguageController::class, 'store'])->name('languages.store');
        Route::get('/diller/{language}/duzenle', [LanguageController::class, 'edit'])->name('languages.edit');
        Route::put('/diller/{language}', [LanguageController::class, 'update'])->name('languages.update');
        Route::post('/diller/{language}/durum', [LanguageController::class, 'toggle'])->name('languages.toggle');
        Route::post('/diller/{language}/varsayilan', [LanguageController::class, 'makeDefault'])->name('languages.default');

        Route::get('/metinler', [UiTranslationController::class, 'index'])->name('ui-translations.index');
        Route::get('/metinler/ekle', [UiTranslationController::class, 'create'])->name('ui-translations.create');
        Route::post('/metinler', [UiTranslationController::class, 'store'])->name('ui-translations.store');
        Route::get('/metinler/{key}/duzenle', [UiTranslationController::class, 'edit'])->name('ui-translations.edit');
        Route::put('/metinler/{key}', [UiTranslationController::class, 'update'])->name('ui-translations.update');
        Route::delete('/metinler/{key}', [UiTranslationController::class, 'destroy'])->name('ui-translations.destroy');

        Route::get('/ayarlar', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/ayarlar', [SettingController::class, 'update'])->name('settings.update');

        Route::get('/super-adminler', [SuperAdminController::class, 'index'])->name('super-admins');
        Route::post('/super-adminler', [SuperAdminController::class, 'store'])->name('super-admins.store');
        Route::delete('/super-adminler/{user}', [SuperAdminController::class, 'destroy'])->name('super-admins.destroy');
    });
