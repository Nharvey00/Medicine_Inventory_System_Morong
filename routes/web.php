<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MedicineController;
use App\Models\Medicine;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('medicines', MedicineController::class);

});

Route::get('/export-medicines', function () {
    $medicines = Medicine::all();
    $filename = "medicines.csv";
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename=$filename",
    ];
    $callback = function () use ($medicines) {
        $file = fopen('php://output', 'w');
        // Header row
        fputcsv($file, ['medicine_name', 'generic_name']);
        // Data rows
        foreach ($medicines as $medicine) {
            fputcsv($file, [
                $medicine->medicine_name,
                $medicine->generic_name,
            ]);
        }
        fclose($file);
    };
    return response()->stream($callback, 200, $headers);
});


require __DIR__.'/auth.php';