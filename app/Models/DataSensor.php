<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DataSensor extends Model
{
    use HasFactory;

    protected $table = 'data_sensors';
    protected $fillable = ['debit', 'arus', 'setpoint', 'nonpi'];
}
