<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentAccess extends Model
{
    protected $fillable = [
        'user_id',
        'document_id',
        'payment_id',
        'status',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function document()
    {
        return $this->belongsTo(\App\Models\Document::class);
    }

    public function payment()
    {
        return $this->belongsTo(\App\Models\Payment::class);
    }
}
