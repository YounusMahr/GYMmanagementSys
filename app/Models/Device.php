<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'ip_address',
        'username',
        'password',
        'port',
        'status',
        'isup_domain',
        'isup_port',
        'isup_device_id',
        'isup_encryption_key',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'port' => 'integer',
        'status' => 'boolean',
        'isup_port' => 'integer',
    ];

    /**
     * Encrypt password when setting
     */
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = encrypt($value);
        }
    }

    /**
     * Decrypt password when getting
     */
    public function getPasswordAttribute($value)
    {
        if (empty($value)) {
            return $value;
        }
        
        try {
            return decrypt($value);
        } catch (\Exception $e) {
            // If decryption fails, return as is (might be plain text from old records)
            return $value;
        }
    }
}
