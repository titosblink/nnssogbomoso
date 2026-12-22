<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassDocument extends Model
{
    protected $table = 'class_documents';

    protected $fillable = [
        'class_name', 'type', 'title', 'filename',
        'original_name', 'session', 'term', 'uploaded_by',
    ];
}
