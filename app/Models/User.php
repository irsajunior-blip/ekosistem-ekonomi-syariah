<?php
namespace App\Models;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;
    protected $fillable = ['name', 'email', 'password', 'bio', 'city'];
    protected $hidden = ['password', 'remember_token', 'avatar_data'];
    public function zakatCalculations(): HasMany
    {
        return $this->hasMany(ZakatCalculation::class);
    }
    public function readinessScores(): HasMany
    {
        return $this->hasMany(ReadinessScore::class);
    }
    public function haulReminder(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(HaulReminder::class);
    }
    public function passwordChanges(): HasMany
    {
        return $this->hasMany(PasswordChange::class);
    }

    /** Label ID anggota unik, angka polos: "ID Anggota 1". */
    public function memberIdLabel(): ?string
    {
        return !empty($this->member_no) ? 'ID Anggota ' . (int) $this->member_no : null;
    }

    /** Foto profil (data URI terkompresi) bila sudah diunggah. */
    public function avatarUrl(): ?string
    {
        $data = $this->avatar_data ?? null;
        if (is_string($data) && preg_match('#^data:image/(jpeg|png|webp);base64,#', $data)) {
            return $data;
        }
        return null;
    }

    /**
     * Kelengkapan profil: nama, foto, bio, kota, email terverifikasi.
     * @return array{persen:int, terisi:int, total:int, kurang:array<int,string>}
     */
    public function profileCompleteness(): array
    {
        $items = [
            'Nama' => trim((string) $this->name) !== '',
            'Foto profil' => $this->avatarUrl() !== null,
            'Bio singkat' => trim((string) ($this->bio ?? '')) !== '',
            'Kota' => trim((string) ($this->city ?? '')) !== '',
            'Email terverifikasi' => $this->hasVerifiedEmail(),
        ];
        $terisi = count(array_filter($items));
        $total = count($items);
        return [
            'persen' => (int) round($terisi / $total * 100),
            'terisi' => $terisi,
            'total' => $total,
            'kurang' => array_keys(array_filter($items, fn ($v) => !$v)),
        ];
    }

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'member_no' => 'integer'];
    }
}
