<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Livewire\Store\ShowStore;

// Apply 'isStudent' middleware to protect frontend routes from admin access
Route::middleware(['auth', 'isStudent'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/my-rewards', [ProfileController::class, 'myRewards'])->name('my.rewards');
    Route::get('/store', ShowStore::class)->name('store.index');
});

// Wrap home route in the same check if we want to force them out of '/' too, 
// ensuring only students access the landing page if that's the intention
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->middleware('isStudent')->name('home');


require __DIR__.'/auth.php';

use Illuminate\Support\Facades\Auth;

Route::match(['get', 'post'], '/application/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/');
})->name('application.logout');

// Catch-all redirect for admin login
Route::any('/admin/login', function() {
    return redirect('/');
});

// Diagnostic route for storage
Route::get('/fix-storage', function () {
    $storagePath = storage_path('app/public/products');
    $publicPath = public_path('storage/products');
    
    if (!file_exists($storagePath)) {
        mkdir($storagePath, 0755, true);
    }
    
    $info = [
        'storage_path' => $storagePath,
        'storage_exists' => file_exists($storagePath),
        'public_path' => $publicPath,
        'public_exists' => file_exists($publicPath),
        'symlink_target' => is_link($publicPath) ? readlink($publicPath) : 'not a symlink',
        'files_in_storage' => file_exists($storagePath) ? scandir($storagePath) : [],
    ];
    
    return response()->json($info);
});

// Cleanup route for orphaned images
Route::get('/clean-images', function () {
    $files = \Illuminate\Support\Facades\Storage::disk('public')->files('products');
    $dbImages = \App\Models\Product::pluck('image_url')->toArray();
    
    $deletedCount = 0;
    $deletedFiles = [];
    
    foreach ($files as $file) {
        if (!in_array($file, $dbImages)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($file);
            $deletedFiles[] = $file;
            $deletedCount++;
        }
    }
    
    return response()->json([
        'message' => "Done! Deleted $deletedCount orphaned images.",
        'deleted_files' => $deletedFiles,
        'remaining_files' => count($files) - $deletedCount,
    ]);
});
