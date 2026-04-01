<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
        use HasFactory, HasUlids, SoftDeletes;
 
    protected $fillable = [
        'code',
        'name',
        'description',
        'is_active',
    ];
 
    protected $casts = [
        'is_active' => 'boolean',
    ];
}
