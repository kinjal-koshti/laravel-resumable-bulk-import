<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    public function image()
    {
        return $this->hasOne(Image::class);
    }

}
