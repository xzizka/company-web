<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());

        Model::handleLazyLoadingViolationUsing(function (Model $model, string $relation) {
            $class = class_basename($model);
            \Log::warning("Lazy loading detected: {$class}.{$relation}", [
                'model' => get_class($model),
                'relation' => $relation,
            ]);
        });
    }
}
