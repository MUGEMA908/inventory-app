<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentRequest extends Model
{
    protected $table = 'requests';
    protected $fillable = ['name', 'qty'];
    public $timestamps = false;
}
