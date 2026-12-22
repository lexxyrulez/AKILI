<?php

namespace App\Models;

use App\Support\Akili;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['name', 'username', 'organisation', 'phone', 'school', 'curriculum', 'level', 'avatar', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_admin' => 'boolean', 'suspended_at' => 'datetime'];
    }

    public static function normalisePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if (str_starts_with($digits, '255') && strlen($digits) === 12) {
            return '0'.substr($digits, 3);
        }

        return strlen($digits) === 9 ? '0'.$digits : $digits;
    }

    public static function internationalPhone(?string $phone): string
    {
        $local = self::normalisePhone($phone);

        return str_starts_with($local, '0') ? '255'.substr($local, 1) : $local;
    }

    public static function whatsappLink(?string $phone, string $text = ''): string
    {
        return 'https://wa.me/'.(filled($phone) ? self::internationalPhone($phone) : '').'?text='.rawurlencode($text);
    }

    public function getRouteKeyName(): string
    {
        return 'username';
    }

    public function band(): string
    {
        return Akili::band($this->level);
    }

    public function levelLabel(): string
    {
        return __(Akili::levelLabels()[$this->level] ?? $this->level);
    }

    /** @return BelongsToMany<User, $this> */
    public function following(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'followed_id')->withTimestamps();
    }

    /** @return BelongsToMany<User, $this> */
    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'followed_id', 'follower_id')->withTimestamps();
    }

    public function xp(): int
    {
        return (int) $this->attempts()->whereNotNull('finished_at')->sum('score');
    }

    /** @return HasMany<Attempt, $this> */
    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class);
    }
}
