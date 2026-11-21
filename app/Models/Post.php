<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Post extends Model
{
    public const DRAFT = 'draft';
    public const PENDING = 'pending';
    public const PUBLISHED = 'published';
    public const REJECTED = 'rejected';

    public const STATUS_LABELS = [
        self::DRAFT => 'Bản nháp',
        self::PENDING => 'Chờ duyệt',
        self::PUBLISHED => 'Đã đăng',
        self::REJECTED => 'Bị từ chối',
    ];

    /** Danh sách thẻ bài viết mặc định do Admin quy định */
    public const DEFAULT_TAGS = [
        'laravel' => 'Laravel',
        'php' => 'PHP',
        'clean-architecture' => 'Clean Architecture',
        'microservices' => 'Microservices',
        'docker' => 'Docker',
        'devops' => 'DevOps',
        'mysql' => 'MySQL',
        'eloquent' => 'Eloquent',
        'tailwindcss' => 'Tailwind CSS',
        'frontend' => 'Frontend',
        'backend' => 'Backend',
        'api' => 'REST API',
        'testing' => 'Testing',
        'git' => 'Git',
        'bao-mat' => 'Bảo mật',
        'hoc-tap' => 'Học tập',
        'lo-trinh' => 'Lộ trình',
        'phuong-phap-hoc' => 'Phương pháp học',
        'doi-song' => 'Đời sống',
        'nang-suat' => 'Năng suất',
        'remote' => 'Remote Work',
        'su-nghiep' => 'Sự nghiệp',
    ];

    public static function availableTags(): array
    {
        return self::DEFAULT_TAGS;
    }

    /** Chuẩn hóa danh sách thẻ theo đúng các thẻ mặc định do Admin quy định */
    public static function normalizeTags(?string $raw): ?string
    {
        $allowed = array_keys(self::availableTags());
        $list = collect(explode(',', (string) $raw))
            ->map(fn ($t) => Str::slug(trim(ltrim($t, '#'))))
            ->filter(fn ($t) => $t !== '' && in_array($t, $allowed, true))
            ->unique()
            ->take(8)
            ->values();

        return $list->isEmpty() ? null : $list->implode(',');
    }

    /** Kiểm tra tệp ảnh tải lên (hỗ trợ JPG, JFIF, PNG, WEBP, AVIF, GIF, BMP, SVG...) */
    public static function isAcceptableImage(mixed $file): bool
    {
        if (! $file instanceof \Illuminate\Http\UploadedFile || ! $file->isValid()) {
            return false;
        }
        $allowedExt = ['jpg', 'jpeg', 'jfif', 'pjpeg', 'pjp', 'png', 'gif', 'webp', 'avif', 'bmp', 'svg', 'heic', 'heif', 'tif', 'tiff', 'ico'];
        $clientExt = strtolower((string) $file->getClientOriginalExtension());
        $guessedExt = strtolower((string) $file->guessExtension());
        $mime = strtolower((string) $file->getMimeType());
        $clientMime = strtolower((string) $file->getClientMimeType());

        return in_array($clientExt, $allowedExt, true)
            || in_array($guessedExt, $allowedExt, true)
            || str_starts_with($mime, 'image/')
            || str_starts_with($clientMime, 'image/');
    }

    /** Lưu ảnh bìa với tên file theo slug tiêu đề bài viết */
    public static function storeCoverFile(\Illuminate\Http\UploadedFile $file, string $title = 'bai-viet'): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        if (! in_array($ext, ['jpg', 'jpeg', 'jfif', 'png', 'gif', 'webp', 'avif', 'bmp', 'svg'], true)) {
            $ext = 'jpg';
        }
        $base = Str::limit(Str::slug($title) ?: 'bai-viet', 80, '');
        $filename = $base.'-'.substr(md5((string) microtime(true)), 0, 6).'.'.$ext;

        return $file->storeAs('covers', $filename, 'public');
    }

    /** Xóa ảnh bìa cũ trong storage (bỏ qua ảnh mẫu trong public/images) */
    public static function deleteStoredCover(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }

    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'excerpt', 'content', 'cover_image',
        'tags', 'status', 'reject_reason', 'views', 'published_at',
    ];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    /* ---------- Relations ---------- */

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'post_likes')->withTimestamps();
    }

    public function bookmarks(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'bookmarks')->withTimestamps();
    }

    /* ---------- Scopes ---------- */

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', self::PUBLISHED)->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeStatus(Builder $q, ?string $status): Builder
    {
        return $status ? $q->where('status', $status) : $q;
    }

    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        if (! $term) {
            return $q;
        }
        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';

        return $q->where(function (Builder $w) use ($like) {
            $w->where('title', 'like', $like)
                ->orWhere('excerpt', 'like', $like)
                ->orWhere('tags', 'like', $like)
                ->orWhere('content', 'like', $like);
        });
    }

    /* ---------- Helpers / accessors ---------- */

    /** Sinh slug duy nhất từ tiêu đề */
    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'bai-viet';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getUrlAttribute(): string
    {
        return route('posts.show', $this->slug);
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (! $this->cover_image) {
            return null;
        }

        return Str::startsWith($this->cover_image, 'images/') ? asset($this->cover_image) : Storage::url($this->cover_image);
    }

    public function getTagListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->tags))));
    }

    public function getReadingTimeAttribute(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->content)) / 200));
    }

    public function getExcerptTextAttribute(): string
    {
        return $this->excerpt ?: Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $this->content))), 180);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getDisplayDateAttribute()
    {
        return $this->published_at ?? $this->created_at;
    }
}
