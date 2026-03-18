<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class grade extends Model
{
    protected $fillable = ['subject_id', 'type', 'grade', 'activity_date', 'notes'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
