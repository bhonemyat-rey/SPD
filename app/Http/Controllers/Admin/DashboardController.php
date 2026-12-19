<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Support\ProjectMediaStorage;
use App\Support\SiteSettingsService;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ProjectMediaStorage $media,
        private readonly SiteSettingsService $settings,
    ) {}

    public function index(): View
    {
        $stats = [
            'total' => Project::query()->count(),
            'published' => Project::query()->where('published', true)->count(),
            'draft' => Project::query()->where('published', false)->count(),
            'featured' => Project::query()->where('published', true)->where('featured', true)->count(),
            'skills' => Skill::query()->active()->count(),
            'socials' => SocialLink::query()->active()->count(),
            'media' => Media::query()->count(),
        ];

        $recentProjects = Project::query()
            ->withCount('images')
            ->latest('updated_at')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentProjects' => $recentProjects,
            'setupChecklist' => $this->settings->setupChecklist(),
            'smtpStatus' => $this->settings->smtpStatus(),
            'mediaDisk' => $this->media->diskName(),
            'mediaServeMode' => $this->media->serveMode(),
        ]);
    }
}
