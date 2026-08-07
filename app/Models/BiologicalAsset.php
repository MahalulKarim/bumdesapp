<?php

namespace App\Models;

use App\Models\BiologicalAssetMutation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BiologicalAsset extends Model
{
    //
    use HasFactory;
   // Nama tabel di database
    protected $table = 'biological_assets';

    // Kolom yang diizinkan untuk mass assignment
    protected $fillable = [
        'user_id',
        'batch_code',
        'name',
        'initial_quantity',
        'current_quantity',
        'unit',
        'purchase_cost',
        'salvage_value',
        'purchase_date',
        'estimated_life',
        'status',
    ];

    // Cast tipe data kuantitas desimal agar di PHP dibaca sebagai float/string presisi
    protected $casts = [
        'initial_quantity' => 'float',
        'current_quantity' => 'float',
        'purchase_date' => 'date',
    ];

    /**
     * Relasi: Satu aset biologis memiliki banyak mutasi (kematian/panen).
     */
    public function mutations(): HasMany
    {
        return $this->hasMany(BiologicalAssetMutation::class, 'biological_asset_id');
    }

    /**
     * Relasi: Aset ini dimiliki oleh seorang User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper: Hitung Harga Perolehan per Unit Satuan (Desimal)
     * Contoh: Rp70.000.000 / 3.5 Ton = Rp20.000.000 per Ton
     */
    public function getCostPerUnitAttribute(): float
    {
        if ($this->initial_quantity <= 0) return 0;
        return $this->purchase_cost / $this->initial_quantity;
    }

    /**
     * Helper: Hitung Taksiran Nilai Sisa/Afkir per Unit Satuan
     */
    public function getSalvageValuePerUnitAttribute(): float
    {
        if ($this->initial_quantity <= 0) return 0;
        return $this->salvage_value / $this->initial_quantity;
    }

    /**
     * Helper: Nilai Basis Penyusutan untuk Hewan/Aset yang MASIH HIDUP saat ini
     * Rumus: (Harga per Unit - Nilai Sisa per Unit) * Jumlah yang ada sekarang
     */
    public function getDepreciationBasisAttribute(): float
    {
        $basisPerUnit = $this->cost_per_unit - $this->salvage_value_per_unit;
        return $basisPerUnit * $this->current_quantity;
    }
}
