<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentView extends Model
{
    protected $fillable = [
        'document_id',
        'user_id',
        'ip',
        'user_agent',
    ];
}
