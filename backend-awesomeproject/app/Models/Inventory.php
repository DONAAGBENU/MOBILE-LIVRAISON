<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    // Si un plat consomme un produit du stock
public function meals()
{
    return $this->belongsToMany(Meal::class)->withPivot('quantity_used');
}

}
