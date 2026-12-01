<?php

namespace App\Models;

use Database\Factories\EgileaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Egilea extends Model
{
    /** @use HasFactory<EgileaFactory> */
    use HasFactory;

    protected $table = 'egileak';

    protected $fillable = ['izena', 'herrialdea'];

    /**
     * Egile honek idatzitako liburuak.
     *
     * @return HasMany<Liburua, $this>
     */
    public function liburuak(): HasMany
    {
        return $this->hasMany(Liburua::class);
    }
}
