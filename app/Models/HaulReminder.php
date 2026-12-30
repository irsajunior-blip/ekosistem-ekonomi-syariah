<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class HaulReminder extends Model
{
    protected $fillable = ['user_id', 'tanggal_mulai', 'jatuh_tempo', 'mulai_hijriah', 'jatuh_tempo_hijriah', 'harta', 'nisab', 'zakat', 'wajib'];
    protected function casts(): array { return ['tanggal_mulai' => 'date', 'jatuh_tempo' => 'date', 'wajib' => 'boolean']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
