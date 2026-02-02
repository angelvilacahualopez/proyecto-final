<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'nombre',
        'version',
        'categoria',
        'precio',
        'descripcion',
        'pdf_path',
        'activo',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'activo' => 'boolean',
    ];

            public function views()
        {
            return $this->hasMany(\App\Models\DocumentView::class, 'document_id');
        }
    public function accesses()
{
    return $this->hasMany(\App\Models\DocumentAccess::class, 'document_id');
}

public function payments()
{
    return $this->hasMany(\App\Models\Payment::class, 'document_id');
}

}
