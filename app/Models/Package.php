<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    // Diizinkan untuk mass-assignment sesuai database masbro
    protected $fillable = ['name', 'price', 'duration_days'];
}