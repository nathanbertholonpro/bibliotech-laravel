<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Editeur extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'ville', 'site_web'];

    public function livres(): HasMany
    {
        return $this->hasMany(Livre::class);
    }
}
