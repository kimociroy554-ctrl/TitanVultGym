<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    // Tambahkan ini biar Laravel mau simpan data dari form
    protected $fillable = ['name', 'no_hp', 'membership_type', 'join_date'];
}