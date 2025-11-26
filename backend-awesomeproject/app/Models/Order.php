<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public function client()
{
    return $this->belongsTo(Client::class);
}

public function meals()
{
    return $this->belongsToMany(Meal::class)->withPivot('quantity');
}

public function delivery()
{
    return $this->hasOne(Delivery::class);
}

}
