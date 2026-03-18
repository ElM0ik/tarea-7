<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class subject extends Model
{
    protected $fillable = ['name', 'teacher'];

    public function activities()
    {
        return $this->hasMany(Grade::class);
    }
}
