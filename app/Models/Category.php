<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model

{
    protected $fillable = ['name', 'location_id'];

    public function location() {
        return $this->belongsTo(Location::class);
    }

    public function items() {
        return $this->belongsToMany(Item::class);
    }
}