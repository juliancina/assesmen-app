<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $guarded = []; // Izinkan semua kolom diisi (mass assignment)
    
    // Relasi kebalikan (Opsional, tapi bagus untuk ada)
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}