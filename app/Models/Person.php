<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Person extends Model
{
    /** @use HasFactory<\Database\Factories\PersonFactory> */
    use HasFactory, softDeletes;

    // Eager loading per ottimizzare le query, cosi non devo fare query aggiuntive per ogni persona per recuperare il business
    protected $with = ['business'];

    /**
     * business
     * relazione many to one: Person has a (belongs to) Business
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function business() : BelongsTo
    {
        // return $this->belongsTo(Business::class);
        return $this->belongsTo(Business::class)->withTrashed(); // se voglio includere anche i business soft deleted
    }
    

}
