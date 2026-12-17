<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('beranda');

Route::get('/materi', function () {
    $materi = collect(config('materi'))
        ->reject(fn ($item) => $item['slug'] === 'saklar-crowpi')
        ->values()
        ->all();

    return view('materi', compact('materi'));
})->name('materi');

Route::get('/materi/{slug}', function (string $slug) {
    $semua = collect(config('materi'));
    $materi = $semua->firstWhere('slug', $slug);
    abort_if(!$materi, 404);

    $daftar = $semua->reject(fn ($m) => $m['slug'] === 'saklar-crowpi')->values();
    $i = $daftar->search(fn ($m) => $m['slug'] === $slug);
    $sebelumnya = $i !== false && $i > 0 ? $daftar[$i - 1] : null;
    $berikutnya = $i !== false ? ($daftar[$i + 1] ?? null) : null;
    $levelNumber = $i !== false ? $i + 1 : 1;
    $totalLevels = $daftar->count();

    return view('materi-detail', compact('materi', 'sebelumnya', 'berikutnya', 'levelNumber', 'totalLevels'));
})->name('materi.show');

Route::get('/praktik', function () {
    $misi = config('misi');
    return view('praktik', compact('misi'));
})->name('praktik');

Route::get('/praktik/{id}', function (int $id) {
    $semua = collect(config('misi'));
    $misi  = $semua->firstWhere('id', $id);
    abort_if(!$misi, 404);

    $sebelumnya = $semua->firstWhere('id', $id - 1);
    $berikutnya = $semua->firstWhere('id', $id + 1);

    return view('praktik-detail', compact('misi', 'sebelumnya', 'berikutnya'));
})->whereNumber('id')->name('praktik.show');