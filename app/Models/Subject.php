<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $guarded = [];

    // Relasi: Satu Mapel punya banyak Soal
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}