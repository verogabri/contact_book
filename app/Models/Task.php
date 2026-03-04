<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\softDeletes;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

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
        $this->completed_at = now();
        $this->save();
        return true;
    }

    // public function scopeOpen($query)
    public function scopeNotCompleted($query)
    {

        // return $query->where('status', 'pending');
        return $query->where('status', '!=', 'completed');
    }

}
