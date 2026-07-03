<?php

namespace SilentRider\AvatarPlaceholder;

use SilentRider\AvatarPlaceholder\View\Components\AvatarPlaceholder;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AvatarPlaceholderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/avatar-placeholder.php', 'avatar-placeholder');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views/components', 'avatar-placeholder');
        Blade::component('avatar-placeholder', AvatarPlaceholder::class);

        $this->publishes([
            __DIR__ . '/../config/avatar-placeholder.php' => config_path('avatar-placeholder.php'),
        ], 'avatar-placeholder.config');
    }
}
