<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Superheroes extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'real_name',
        'gender',
        'universe_id'
    ];
}
