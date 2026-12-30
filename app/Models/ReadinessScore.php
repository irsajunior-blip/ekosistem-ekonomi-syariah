<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class ReadinessScore extends Model
{
    protected $fillable = ['user_id', 'skor', 'kategori', 'jawaban'];
    protected function casts(): array { return ['jawaban' => 'array', 'skor' => 'integer']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
