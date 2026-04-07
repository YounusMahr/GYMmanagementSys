<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\GlobalSetting\app\Models\WhatsappTemplate;

class WhatsappMessage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'user_selection_type',
        'selected_user_ids',
        'whatsapp_template_id',
        'message',
        'number_of_messages',
        'days_before_expiry',
        'status',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'selected_user_ids' => 'array',
    ];

    /**
     * Get the WhatsApp template associated with this message.
     */
    public function whatsappTemplate()
    {
        return $this->belongsTo(WhatsappTemplate::class, 'whatsapp_template_id');
    }

    /**
     * Get the admin who created this message.
     */
    public function creator()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'created_by');
    }

    /**
     * Get the admin who last updated this message.
     */
    public function updater()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'updated_by');
    }
}

