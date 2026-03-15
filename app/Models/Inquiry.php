<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'category_id',
        'message',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
