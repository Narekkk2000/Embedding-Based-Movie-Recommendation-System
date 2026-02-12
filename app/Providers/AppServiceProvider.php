<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\IDocumentRepository;
use App\Ai\Repositories\DocumentRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(IDocumentRepository::class, DocumentRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
