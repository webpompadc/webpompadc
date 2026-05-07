<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\DataSensor;

// halaman utama
Route::get('/', function () {
    return "INI HALAMAN UTAMA";
});

// test kirim data
Route::get('/kirim', function () {
    DataSensor::create([
        'debit' => rand(5, 15),
        'arus' => rand(1, 3),
        'setpoint' => 12
    ]);

    return response()->json([
        'status' => 'success'
    ]);
});
// kirim data dari ESP32
Route::get('/sensor', function (Request $request) {
    DataSensor::create([
        'debit' => $request->debit,
        'arus' => $request->arus,
        'setpoint' => $request->setpoint,
        'nonpi' => $request->nonpi
    ]);
    //simpan max 200 data
    $max = DataSensor::max('id');
    DataSensor::where('id', '<', $max - 200)->delete();

    return "Data masuk dari ESP32";
});
// halaman  data
Route::get('/data', function () {
    $data = DataSensor::latest()->get();
    return view('data', compact('data'));
});
// setpoint dari form
Route::post('/setpoint', function (Request $request) {
    DataSensor::create([
        'debit' => 0,
        'arus' => 0,
        'setpoint' => $request->setpoint
    ]);

    return back();
});
// data json untuk grafik
Route::get('/data-json', function () {
    return DataSensor::orderBy('created_at', 'desc')->take(20)->get();
});
Route::get('/setpoint-terbaru', function () {
    return DataSensor::latest()->first();
});
