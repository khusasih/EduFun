<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; //tambahin ini

class Writer extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email'];

    // Satu Writer punya banyak Article
    public function articles()
    {
        return $this->hasMany(Article::class, 'writer_id');
    }
}
