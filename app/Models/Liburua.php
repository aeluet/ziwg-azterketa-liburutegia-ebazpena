<?php

namespace App\Models;

use Database\Factories\LiburuaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Liburua extends Model
{
    /** @use HasFactory<LiburuaFactory> */
    use HasFactory;

    protected $table = 'liburuak';

    protected $fillable = [
        'izenburua',
        'isbn',
        'orrialdeak',
        'prezioa',
        'eskuragarri',
        'azala',
        'generoa_id',
        'egilea_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'prezioa' => 'decimal:2',
            'eskuragarri' => 'boolean',
        ];
    }

    /**
     * Liburuaren generoa.
     *
     * @return BelongsTo<Generoa, $this>
     */
    public function generoa(): BelongsTo
    {
        return $this->belongsTo(Generoa::class);
    }

    /**
     * Liburuaren egilea.
     *
     * @return BelongsTo<Egilea, $this>
     */
    public function egilea(): BelongsTo
    {
        return $this->belongsTo(Egilea::class);
    }
}
