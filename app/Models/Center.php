<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'description', 'address', 'city', 'country', 'contact_number', 'status','latitude','longitude'])]
class Center extends Model
{
    use HasFactory;
    public function spaces()
    {
        return $this->hasMany(Space::class);
    }
}
