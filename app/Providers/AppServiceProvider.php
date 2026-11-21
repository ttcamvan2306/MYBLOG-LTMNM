<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('pagination.myblog');
        Paginator::defaultSimpleView('pagination.myblog');

        // Dữ liệu dùng chung cho mọi layout
        View::composer('layouts.*', function ($view) {
            if (! Schema::hasTable('categories')) {
                return;
            }
            $view->with('navCategories', Category::orderBy('id')->get());
            if ($view->name() === 'layouts.admin') {
                $view->with('pendingCount', Post::where('status', Post::PENDING)->count());
                $view->with('reportedCommentsCount', Schema::hasColumn('comments', 'report_status') ? Comment::pendingReport()->count() : 0);
            }
        });
    }
}
