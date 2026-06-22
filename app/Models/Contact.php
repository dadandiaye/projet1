<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $guarded = [];

    public function rentalContracts()
    {
        return $this->hasMany(RentalContract::class);
    }
}
