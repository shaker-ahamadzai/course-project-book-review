<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Expr\Cast\String_;

class Author extends Model
{
    public function profile()
    {
        $this->hasOne(Profile::class);
    }
}
