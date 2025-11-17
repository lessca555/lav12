<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreateNews extends Model
{
    protected $table = 'create_news';

    protected $fillable = [
        'author_name',
        'headline',
        'description',
    ];
}
