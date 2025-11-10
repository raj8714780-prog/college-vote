<?php

use Illuminate\Support\Facades\Route;
use App\Models\Election;
use App\Http\Controllers\VoteController;

Route::get('/', function () {
    $e = Election::where('status','open')->orderBy('starts_at')->first();
    return $e ? redirect()->route('vote.show', $e) : 'No open election.';
});

Route::middleware('ensure.election.open')->group(function () {
    Route::get('/vote/{election}', [VoteController::class, 'show'])->name('vote.show');
    Route::post('/vote/{election}', [VoteController::class, 'store'])->name('vote.store');
    Route::get('/thanks/{election}', [VoteController::class, 'thanks'])->name('vote.thanks');
});
