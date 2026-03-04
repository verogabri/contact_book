<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCategory extends Model
{
    //
    public function businesses()
    {
        return $this->belongsToMany(Business::class, 'business_category_business');
    }
}
