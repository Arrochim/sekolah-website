<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Models\Post;

Route::get('/', [HomeController::class, 'index'])->name('home');


// ================= ABOUT =================
Route::prefix('about')->name('about.')->group(function () {

    Route::get('/profil', fn () => view('pages.about.profil'))->name('profil');

    Route::get('/pimpinan', fn () => view('pages.about.pimpinan'))->name('pimpinan');

    Route::get('/struktur', fn () => view('pages.about.struktur'))->name('struktur');

    Route::get('/kurikulum', fn () => view('pages.about.kurikulum'))->name('unit');

}); // ✅ INI WAJIB ADA (nutup group about)


// ================= GALERI =================
Route::get('/galeri', fn () => view('pages.galeri'))->name('galeri');


// ================= PPDB =================
Route::prefix('ppdb')->name('ppdb.')->group(function () {

    Route::get('/pendaftaran', fn () => view('pages.ppdb.pendaftaran'))->name('pendaftaran');

    Route::get('/biaya', fn () => view('pages.ppdb.biaya'))->name('biaya');

}); // ✅ nutup group ppdb


// ================= BERITA INDEX (DB) =================
Route::get('/berita', function () {
    $berita = Post::where('type', 'berita')
        ->where('is_published', true)
        ->latest()
        ->get()
        ->map(fn ($p) => $p->only(['type','title','slug','img','excerpt','content','date']))
        ->toArray();

    $artikel = Post::where('type', 'artikel')
        ->where('is_published', true)
        ->latest()
        ->get()
        ->map(fn ($p) => $p->only(['type','title','slug','img','excerpt','content','date']))
        ->toArray();

    return view('pages.berita.index', compact('berita', 'artikel'));
})->name('berita.index');


// ================= DETAIL BERITA (DB) =================
Route::get('/berita/{slug}', function ($slug) {
    $berita = Post::where('type', 'berita')
        ->where('slug', $slug)
        ->where('is_published', true)
        ->firstOrFail()
        ->only(['type','title','slug','img','excerpt','content','date']);

    return view('pages.berita.detail-berita', compact('berita'));
})->name('berita.detail');


// ================= DETAIL ARTIKEL (DB) =================
Route::get('/artikel/{slug}', function ($slug) {
    $artikel = Post::where('type', 'artikel')
        ->where('slug', $slug)
        ->where('is_published', true)
        ->firstOrFail()
        ->only(['type','title','slug','img','excerpt','content','date']);

    return view('pages.berita.detail-artikel', compact('artikel'));
})->name('artikel.detail');