<?php

namespace Modules\Subscription\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RegistrationFee extends Model
{
    use HasFactory;

    protected $fillable = ['amount'];
}
