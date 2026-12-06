<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title',
        'description',
        'picture',
        'rent_id',
    ];

    public function rent()
    {
        return $this->belongsTo(Rent::class, 'rent_id', 'id');
    }
}
