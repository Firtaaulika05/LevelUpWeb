<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MissionSubmission;
use App\Services\BadgeService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(Request $request, BadgeService $badges): View
    {
        $filters = $request->validate([
            'category' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $items = MissionSubmission::query()
            ->with(['mission.category', 'reviews'])
            ->where('user_id', $request->user()->id)
            ->where('status', 'approved')
            ->when($filters['category'] ?? null, fn ($query, int $category) => $query->whereHas('mission', fn ($query) => $query->where('category_id', $category)))
            ->latest('completed_at')
            ->paginate(9)
            ->withQueryString();

        return view('portfolio.index', [
            'title' => 'Portfolio Saya',
            'items' => $items,
            'categories' => Category::query()->orderBy('name')->get(),
            'filters' => $filters,
            'badgeProgress' => $badges->progress($request->user()),
        ]);
    }
}
