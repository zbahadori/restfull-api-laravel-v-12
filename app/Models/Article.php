<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    use HasFactory;

    // protected $with = ['user'];
    
    public function user(): BelongsTo
    {
        // return $this->belongsTo(User::class)->select('id', 'first_name');
        return $this->belongsTo(User::class);
    }
}
