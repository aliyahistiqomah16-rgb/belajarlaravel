<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category; 
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $table = 'articles';

    protected $fillable = [
        'title',
        'slug',
        'content',
        'author',
        'category_id',

    ]; 
    
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}
