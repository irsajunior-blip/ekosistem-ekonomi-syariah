<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ZakatCalculation extends Model
{
    protected $fillable = ['user_id', 'jenis', 'harga_emas', 'dasar', 'nisab', 'wajib', 'zakat'];

    protected function casts(): array
    {
        return ['wajib' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
