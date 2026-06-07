<?php

namespace App\Http\Controllers;

use App\Services\BadgeService;
use App\Services\CertificateService;
use Illuminate\Http\Response;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function download(Request $request, BadgeService $badges, CertificateService $certificates): Response
    {
        $user = $request->user()->load('badges');
        $latestBadge = $user->badges->sortByDesc('awarded_at')->first()?->name ?? 'Contributor';
        $certificate = $certificates->ensureLatest($user, $latestBadge);
        $completedCount = $user->missionSubmissions()->where('status', 'approved')->count();

        return response($certificates->pdfContent($user, $certificate, $completedCount, $latestBadge), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="levelup-certificate.pdf"',
        ]);
    }
}
