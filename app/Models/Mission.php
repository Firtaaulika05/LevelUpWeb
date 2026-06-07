<?php

namespace App\Models;

use Database\Factories\MissionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mission extends Model
{
    /** @use HasFactory<MissionFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id',
        'creator_id',
        'title',
        'slug',
        'description',
        'umkm_name',
        'points',
        'difficulty',
        'complexity_level',
        'status',
        'rejection_reason',
        'approved_at',
        'starts_at',
        'ends_at',
    ];

    public const DIFFICULTY_POINTS = [
        'mudah' => 50,
        'sedang' => 75,
        'sulit' => 100,
    ];

    public static function pointsForDifficulty(string $difficulty): int
    {
        return self::DIFFICULTY_POINTS[$difficulty] ?? self::DIFFICULTY_POINTS['mudah'];
    }

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(MissionSubmission::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }
}
