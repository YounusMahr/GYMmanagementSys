<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiConfiguration extends Model
{
    use HasFactory;

    protected $fillable = [
        'model',
        'custom_model_name',
        'api_key',
        'prompt',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];
}
