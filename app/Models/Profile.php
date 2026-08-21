<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    public function author()
    {
        $this->belongsTo(Author::class);
    }
}
