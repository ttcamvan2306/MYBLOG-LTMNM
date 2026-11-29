<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_USER = 'user';
    public const ROLE_ADMIN = 'admin';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_LOCKED = 'locked';

    protected $fillable = ['name', 'email', 'password', 'role', 'status', 'bio', 'avatar'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /* ---------- Relations ---------- */

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'followed_id', 'follower_id')->withTimestamps();
    }

    public function following(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'followed_id')->withTimestamps();
    }

    public function likedPosts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'post_likes')->withTimestamps();
    }

    public function bookmarkedPosts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'bookmarks')->withTimestamps();
    }

    /* ---------- Helpers ---------- */

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isLocked(): bool
    {
        return $this->status === self::STATUS_LOCKED;
    }

    public function isFollowing(User $other): bool
    {
        return $this->following()->where('users.id', $other->id)->exists();
    }

    /** URL ảnh đại diện (null nếu chưa có) */
    public function getAvatarUrlAttribute(): ?string
    {
        if (! $this->avatar) {
            return null;
        }

        $rel = ltrim($this->avatar, '/');
        if (Str::startsWith($rel, 'images/')) {
            return asset($rel);
        }

        if (Str::endsWith($rel, '.avif')) {
            $jpgRel = Str::replaceLast('.avif', '.jpg', $rel);
            if (is_file(public_path('storage/'.$jpgRel)) || is_file(storage_path('app/public/'.$jpgRel))) {
                $rel = $jpgRel;
            }
        }

        return asset('storage/'.$rel);
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));

        return Str::upper(Str::substr(end($parts), 0, 1));
    }

    public function getProfileUrlAttribute(): string
    {
        return route('authors.show', $this->id);
    }

    public function getRoleLabelAttribute(): string
    {
        return $this->isAdmin() ? 'Admin' : 'Thành viên';
    }
}
