<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\User;
use Illuminate\Support\Str;

class CertificateService
{
    public function ensureLatest(User $user, ?string $latestBadge): Certificate
    {
        $completedCount = $user->missionSubmissions()
            ->where('status', 'approved')
            ->count();

        return Certificate::query()->updateOrCreate(
            ['certificate_code' => 'LVL-SUMMARY-'.$user->id],
            [
                'user_id' => $user->id,
                'mission_id' => null,
                'mission_submission_id' => null,
                'title' => 'Sertifikat Kontribusi LevelUp - '.($latestBadge ?: 'Contributor'),
                'issued_at' => now(),
            ]
        );
    }

    public function pdfContent(User $user, Certificate $certificate, int $completedCount, string $badgeName): string
    {
        $lines = [
            'LevelUp Certificate',
            'Nama: '.$user->name,
            'Jumlah kontribusi: '.$completedCount,
            'Badge terakhir: '.$badgeName,
            'Tanggal: '.now()->format('d M Y'),
            'Kode: '.$certificate->certificate_code,
        ];

        $content = implode("\n", $lines);
        $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $content);

        return "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n"
            ."2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n"
            ."3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 842 595] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n"
            ."4 0 obj << /Length ".(strlen($escaped) + 80)." >> stream\nBT /F1 24 Tf 72 500 Td ({$escaped}) Tj ET\nendstream endobj\n"
            ."5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\nxref\n0 6\n0000000000 65535 f \n"
            ."trailer << /Root 1 0 R /Size 6 >>\nstartxref\n0\n%%EOF";
    }
}
