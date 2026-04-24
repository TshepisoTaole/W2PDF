<?php

use App\Livewire\Pages\HomePage;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class)->name('home');

Route::get('/downloads/pdf', function (Request $request) {
    abort_unless($request->hasValidSignature(), 403);

    try {
        $relativePath = Crypt::decryptString((string) $request->query('file'));
    } catch (DecryptException) {
        abort(404);
    }

    abort_unless(Str::startsWith($relativePath, 'conversions/output/'), 404);

    $disk = Storage::disk('local');
    abort_unless($disk->exists($relativePath), 404);
    $absolutePath = $disk->path($relativePath);

    $downloadName = Str::of((string) $request->query('name', 'converted.pdf'))
        ->replaceMatches('/[^A-Za-z0-9._-]/', '_')
        ->trim('_')
        ->value();

    if ($downloadName === '') {
        $downloadName = 'converted.pdf';
    }

    return response()
        ->download($absolutePath, $downloadName)
        ->deleteFileAfterSend(true);
})->name('pdf.download');
