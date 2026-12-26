<?php

use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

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
    Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
    Route::get('/portfolio/{project}', [PageController::class, 'portfolioDetails'])->name('portfolio.details');
    Route::get('/contact', [PageController::class, 'contact'])->name('contact');
    Route::get('/project-estimator', [PageController::class, 'estimator'])->name('estimator');
    Route::get('/testimonials', [PageController::class, 'testimonials'])->name('testimonials.index');
});

Route::post('/contact/submit', [LeadController::class, 'store'])->name('contact.submit');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Leads Management
    Route::get('/admin/leads', [LeadController::class, 'index'])->name('admin.leads.index');
    Route::get('/admin/leads/pipeline', [LeadController::class, 'pipeline'])->name('admin.leads.pipeline');
    Route::get('/admin/leads/{lead}', [LeadController::class, 'show'])->name('admin.leads.show');
    Route::patch('/admin/leads/{lead}/status', [LeadController::class, 'updateStatus'])->name('admin.leads.update-status');
    Route::post('/admin/leads/{lead}/notes', [LeadController::class, 'storeNote'])->name('admin.leads.notes.store');

    // Testimonials
    Route::resource('/admin/testimonials', TestimonialController::class, ['as' => 'admin']);
    Route::patch('/admin/testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggle'])->name('admin.testimonials.toggle');

    // Blog Management
    Route::resource('admin/blog/categories', BlogCategoryController::class)->names([
        'index' => 'admin.blog.categories.index',
        'create' => 'admin.blog.categories.create',
        'store' => 'admin.blog.categories.store',
        'edit' => 'admin.blog.categories.edit',
        'update' => 'admin.blog.categories.update',
        'destroy' => 'admin.blog.categories.destroy',
    ])->except(['show']);

    Route::resource('admin/blog/posts', BlogPostController::class)->names([
        'index' => 'admin.blog.posts.index',
        'create' => 'admin.blog.posts.create',
        'store' => 'admin.blog.posts.store',
        'edit' => 'admin.blog.posts.edit',
        'update' => 'admin.blog.posts.update',
        'destroy' => 'admin.blog.posts.destroy',
    ]);

    // File Management
    Route::get('/admin/files', [FileController::class, 'index'])->name('admin.files.index');
    Route::get('/admin/files/{file}/download', [FileController::class, 'download'])->name('admin.files.download');
    Route::patch('/admin/files/{file}/category', [FileController::class, 'updateCategory'])->name('admin.files.update-category');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
