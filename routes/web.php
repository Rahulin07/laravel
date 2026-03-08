<?php

use Illuminate\Support\Facades\Route;
use App\Models\Doctor;
use App\Models\SickLetter;
use App\Models\SuratSakit;
use Barryvdh\DomPDF\Facade\Pdf;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/doctors/export-pdf', function () {
    $pdf = Pdf::loadView('pdf.doctors', [
        'data' => Doctor::all()
    ]);

    return $pdf->download('doctors.pdf');
})->name('doctors.export-pdf');

Route::get('/sick-letter/{record}/print', function (SuratSakit $record) {
    $pdf = Pdf::loadView('pdf.sick-letter', [
        'data' => $record
    ]);

    return $pdf->stream('Surat-Sakit.pdf');
})->name('sick-letter.print');
