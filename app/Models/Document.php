<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'user_id',
        'content',
        'embedding',
    ];

    protected $casts = [
//         Optional — if you want embedding as array when reading
         'embedding' => 'array',
    ];

    public static function formatEmbedding(array $embedding): string
    {
        return '[' . implode(',', $embedding) . ']';
    }
}
