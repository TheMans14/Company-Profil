<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ServicePageController;
use App\Http\Controllers\Public\ProjectPageController;
use App\Http\Controllers\Public\PortfolioPageController;
use App\Http\Controllers\Public\PlantPageController;
use App\Http\Controllers\Public\AboutPageController;
use App\Http\Controllers\Public\ContactPageController;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Admin Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolioController;
use App\Http\Controllers\Admin\PlantController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\ContactAdminController;

/*
|--------------------------------------------------------------------------
| FRONTEND (PUBLIC)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('site.home');

Route::get('/services', [ServicePageController::class, 'index'])->name('site.services');

Route::get('/projects', [ProjectPageController::class, 'index'])->name('site.projects'); // hanya on_progress
Route::get('/projects/{slug}', [ProjectPageController::class, 'show'])->name('site.projects.show');
// Proyek
Route::get('/projects', [ProjectPageController::class, 'index'])->name('site.projects');
Route::get('/projects/category/{slug}', [ProjectPageController::class, 'category'])
    ->name('site.projects.category');


/** PORTFOLIO
 * index: list + filter kategori via ?category=slug
 * show : detail per item via slug
 */
Route::get('/portfolio', [PortfolioPageController::class, 'index'])->name('site.portfolio');
Route::get('/portfolio/{slug}', [PortfolioPageController::class, 'show'])->name('site.portfolio.show');
// Portofolio
Route::get('/portfolio', [PortfolioPageController::class, 'index'])->name('site.portfolio');
Route::get('/portfolio/category/{slug}', [PortfolioPageController::class, 'category'])
    ->name('site.portfolio.category');

Route::get('/plants', [PlantPageController::class, 'index'])->name('site.plants');

Route::get('/about', [AboutPageController::class, 'index'])->name('site.about');


/** Contact */
Route::get('/contact', [ContactPageController::class, 'index'])->name('site.contact');
Route::post('/contact', [ContactPageController::class, 'store'])->name('site.contact.store');

Route::get('/download-profil', function () {
    $path = 'downloads/Rekapan_Pekerjaan_Perusahaan.xlsx';   // ganti sesuai nama file di storage
    abort_unless(Storage::disk('public')->exists($path), 404, 'File tidak ditemukan');

    $ext      = pathinfo($path, PATHINFO_EXTENSION);
    $basename = pathinfo($path, PATHINFO_FILENAME);

    // Nama unduhan unik setiap klik (hindari “(2)” di Windows/Edge)
    $filename = $basename.'_'.now()->format('Ymd_His').'.'.$ext;

    $absolute = storage_path('app/public/'.$path);

    return response()->download($absolute, $filename, [
        'Cache-Control' => 'no-cache, no-store, must-revalidate',
        'Pragma'        => 'no-cache',
        'Expires'       => '0',
    ]);
})->name('site.download.profile');


/*
|--------------------------------------------------------------------------
| BACKEND (ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'isAdmin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        // Dashboard (pakai view sederhana). Aman karena tidak butuh controller.
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
        // Root admin diarahkan ke dashboard biar pasti ada
        Route::redirect('/', '/admin/dashboard');

        // Services
        Route::resource('services', ServiceController::class);

        // Projects
        Route::resource('projects', AdminProjectController::class);

        // Hapus foto project
        Route::delete(
            'projects/{project}/photos/{photo}',
            [AdminProjectController::class, 'destroyPhoto']
        )->name('projects.photos.destroy');

        Route::delete('projects/{project}/photos/{photo}', [\App\Http\Controllers\Admin\ProjectController::class, 'destroyPhoto'])
            ->name('projects.photos.destroy');

        // Pindahkan Project -> Portfolio (form + eksekusi)
        Route::get('projects/{project}/complete', [AdminProjectController::class, 'completeForm'])
            ->name('projects.complete.form');
        Route::post('projects/{project}/complete', [AdminProjectController::class, 'complete'])
            ->name('projects.complete');

        // (Opsional) publish cepat
        Route::post('projects/{project}/publish', [AdminProjectController::class, 'publish'])
            ->name('projects.publish');

        // Portfolios
        Route::resource('portfolios', AdminPortfolioController::class);

        // hapus foto galeri portofolio
        Route::delete(
            'portfolios/{portfolio}/photos/{photo}',
            [App\Http\Controllers\Admin\PortfolioController::class, 'destroyPhoto']
        )->name('portfolios.photos.destroy');

        // Plants & Categories
        Route::resource('plants', PlantController::class);
        Route::resource('categories', CategoryController::class);

        // About
        Route::get('about', [AboutController::class, 'index'])->name('about.index');
        Route::get('about/edit', [AboutController::class, 'edit'])->name('about.edit');
        Route::put('about', [AboutController::class, 'update'])->name('about.update');
        Route::post('about', [AboutController::class, 'update']);

        // Inbox / Contact Admin
        Route::resource('contacts', ContactAdminController::class)->only(['index', 'show', 'destroy']);
    });

require __DIR__ . '/auth.php';
