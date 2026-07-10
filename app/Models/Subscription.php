<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    // Menentukan kolom yang boleh diisi (Mass Assignment)
    // Ini wajib supaya method create() di controller tidak error
    protected $fillable = [
        'user_id',
        'package_id',
        'trainer_id',
        'start_date',
        'end_date',
        'status',
    ];

    /**
     * Relasi: Subscription ini milik satu User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Subscription ini memilih satu Package
     */
    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * Relasi: Subscription ini memilih satu Trainer (Optional)
     */
    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }
}