<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    
    protected $fillable = ['title', 'url', 'status'];

    // TAMBAHKAN INI: Hubungan ke tabel comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}