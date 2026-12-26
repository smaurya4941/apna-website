<?php

use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;

// For crawlers: no session or cookies.
Route::withoutMiddleware('web')->group(function () {
    Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
    Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
});

Route::middleware('lead.origin')->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');

    Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/category/{slug}', [BlogController::class, 'category'])->name('blog.category');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

    Route::permanentRedirect('/services/erp-development', '/services/seo-services');
    Route::permanentRedirect('/services/saas-development', '/services');
    Route::get('/services', [PageController::class, 'services'])->name('services.index');
    Route::get('/services/{service}', [PageController::class, 'service'])->name('services.show');

    Route::get('/about', [PageController::class, 'about'])->name('about');
    Route::get('/team', [PageController::class, 'team'])->name('team');
    Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
    Route::get('/portfolio/{project}', [PageController::class, 'portfolioDetails'])->name('portfolio.details');
    Route::get('/contact', [PageController::class, 'contact'])->name('contact');
    Route::get('/project-estimator', [PageController::class, 'estimator'])->name('estimator');
    Route::get('/testimonials', [PageController::class, 'testimonials'])->name('testimonials.index');
});

Route::post('/contact/submit', [LeadController::class, 'store'])->name('contact.submit');

Route::middleware(['auth', 'auth.session', 'active', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')->name('admin.')->group(function () {
        // Website content: admins and editors
        $content = [
            'team' => [TeamMemberController::class, 'member'],
            'services' => [ServiceController::class, 'service'],
            'projects' => [ProjectController::class, 'project'],
            'faqs' => [FaqController::class, 'faq'],
        ];

        foreach ($content as $name => [$controller, $parameter]) {
            Route::patch("{$name}/reorder", [$controller, 'reorder'])->name("{$name}.reorder");
            Route::patch("{$name}/{{$parameter}}/publish", [$controller, 'publish'])->name("{$name}.publish");
            Route::resource($name, $controller)->parameters([$name => $parameter])->except('show');
        }

        Route::resource('testimonials', TestimonialController::class)->except('show');
        Route::patch('testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggle'])->name('testimonials.toggle');

        Route::prefix('blog')->name('blog.')->group(function () {
            Route::resource('categories', BlogCategoryController::class)->except('show');
            Route::resource('posts', BlogPostController::class)->except('show');
        });

        // Customer data, settings and logins: admins only
        Route::middleware('can:admin-only')->group(function () {
            Route::get('leads', [LeadController::class, 'index'])->name('leads.index');
            Route::get('leads/pipeline', [LeadController::class, 'pipeline'])->name('leads.pipeline');
            Route::get('leads/{lead}', [LeadController::class, 'show'])->name('leads.show');
            Route::patch('leads/{lead}/status', [LeadController::class, 'updateStatus'])->name('leads.update-status');
            Route::post('leads/{lead}/notes', [LeadController::class, 'storeNote'])->name('leads.notes.store');

            Route::get('files', [FileController::class, 'index'])->name('files.index');
            Route::get('files/{file}/download', [FileController::class, 'download'])->name('files.download');
            Route::patch('files/{file}/category', [FileController::class, 'updateCategory'])->name('files.update-category');

            Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

            Route::resource('users', UserController::class)->except('show');
        });
    });
});

require __DIR__.'/auth.php';
