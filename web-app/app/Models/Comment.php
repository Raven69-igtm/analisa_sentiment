<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    // Izin untuk mass assignment
    protected $fillable = [
        'project_id', 'author', 'text_original', 'text_clean', 
        'sentiment_label', 'sentiment_score'
    ];
}