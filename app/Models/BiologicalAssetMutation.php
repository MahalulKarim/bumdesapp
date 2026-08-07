<?php

namespace App\Models;

use App\Models\BiologicalAsset;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BiologicalAssetMutation extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'biological_asset_mutations';

    protected $fillable = [
        'biological_asset_id',
        'type',
        'quantity',
        'loss_value',
        'mutation_date',
        'note',
    ];

    protected $casts = [
        'quantity' => 'float',
        'mutation_date' => 'date',
    ];

    /**
     * Relasi: Mutasi ini merujuk kembali ke tabel induknya (BiologicalAsset).
     */
    public function biologicalAsset(): BelongsTo
    {
        return $this->belongsTo(BiologicalAsset::class, 'biological_asset_id');
    }
}
