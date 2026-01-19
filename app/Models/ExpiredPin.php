<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpiredPin extends Model
{
    use HasFactory;

    protected $table = 'expired_pins';
    protected $primaryKey = 'id';
}
