<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    public function User(){
        return $this->belongsTo(User::class);
    }
}
