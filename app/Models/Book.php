<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model Book dengan relasi ke Member.

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'is_available',
        'member_id',
        'file_path',
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    /**
     * Relasi: satu Book dimiliki oleh satu Member (belongsTo)
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
