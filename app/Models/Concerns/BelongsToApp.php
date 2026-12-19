<?php

namespace App\Models\Concerns;

use App\Models\App;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToApp
{
    /**
     * Geçerli uygulama (X-App-Slug ile gelen istek) varsa sorguları o uygulamaya
     * filtreler ve yeni kayıtların app_id'sini otomatik doldurur.
     * Geçerli uygulama yoksa (paneller, konsol) hiçbir şey yapmaz.
     */
    protected static function bootBelongsToApp(): void
    {
        static::addGlobalScope('app', function (Builder $builder) {
            if (app()->bound('current_app')) {
                $builder->where(
                    $builder->getModel()->getTable().'.app_id',
                    app('current_app')->id
                );
            }
        });

        static::creating(function ($model) {
            if (empty($model->app_id) && app()->bound('current_app')) {
                $model->app_id = app('current_app')->id;
            }
        });
    }

    /**
     * Kaydın ait olduğu uygulama.
     */
    public function app(): BelongsTo
    {
        return $this->belongsTo(App::class, 'app_id');
    }
}
