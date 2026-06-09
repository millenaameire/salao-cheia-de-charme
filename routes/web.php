<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServicoController;
use App\Models\Servico;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $servicos = Servico::all();
    return view('welcome', compact('servicos'));
});

Route::get('/dashboard', function () {
    if (auth()->user()->is_admin != 1) {
        return redirect('/')->with('error', 'Acesso permitido apenas para administradores.');
    }

    return redirect()->route('servicos.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('servicos', ServicoController::class)->except(['show']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';