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
    protected $fillable = ['name', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];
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

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }
}
