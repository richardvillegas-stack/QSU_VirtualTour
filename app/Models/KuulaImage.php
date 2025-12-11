<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KuulaImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'kuula_link',
        'description', // if you use it
    ];
}
