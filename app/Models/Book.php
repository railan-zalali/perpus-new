<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'category_id', 'title', 'author', 'isbn', 'published_year', 'stock', 'cover_image', 'description'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowTransactions()
    {
        return $this->hasMany(BorrowTransaction::class);
    }
}
