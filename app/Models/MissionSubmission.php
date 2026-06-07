<?php

namespace App\Models;

use Database\Factories\MissionSubmissionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MissionSubmission extends Model
{
    /** @use HasFactory<MissionSubmissionFactory> */
    use HasFactory;

    protected $fillable = [
        'mission_id',
        'user_id',
        'content',
        'attachment_url',
        'attachment_name',
        'project_url',
        'notes',
        'progress_percent',
        'progress_note',
        'progress_updated_at',
        'status',
        'submitted_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'completed_at' => 'datetime',
            'progress_updated_at' => 'datetime',
        ];
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }
}
