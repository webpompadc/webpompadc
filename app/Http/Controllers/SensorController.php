<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataSensor;

class SensorController extends Controller
{
    public function store(Request $request)
    {
        DataSensor::create([
            'debit' => $request->debit,
            'arus' => $request->arus,
            'setpoint' => $request->setpoint
        ]);

        return response()->json(['message' => 'data masuk']);
    }
}
