<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'date',
        'writer_id',
        'category_id',
    ];

    // Artikel dimiliki oleh satu penulis
    public function writer()
    {
        return $this->belongsTo(Writer::class, 'writer_id');
    }

    // Artikel termasuk dalam satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
