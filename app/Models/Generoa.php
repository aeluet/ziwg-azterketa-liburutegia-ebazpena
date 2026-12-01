<?php

namespace App\Models;

use Database\Factories\GeneroaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Generoa extends Model
{
    /** @use HasFactory<GeneroaFactory> */
    use HasFactory;

    protected $table = 'generoak';

    protected $fillable = ['izena'];

    /**
     * Genero honetako liburuak.
     *
     * @return HasMany<Liburua, $this>
     */
    public function liburuak(): HasMany
    {
        return $this->hasMany(Liburua::class);
    }
}
