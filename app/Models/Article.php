<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'edition_id',
    'title',
    'category',
    'language',
    'content',
    'status',
    'admin_feedback',
    'admin_rating',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function edition()
    {
        return $this->belongsTo(Edition::class);
    }
    public function reviews()
{
    return $this->hasMany(Review::class)->latest();
}
}
