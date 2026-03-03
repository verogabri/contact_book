<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\softDeletes;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Task extends Model
{
    //

    use softDeletes;

    protected $fillable = [
        'title',
        'description'
    ];


    public function taskable(): MorphTo
    {
        return $this->morphTo();
    }

    public function markAsCompleted()
    {
        $this->status = 'completed';
        $this->save();
        return true;
    }
}
