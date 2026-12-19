<?php

namespace App\Http\Controllers;

use App\Support\PortfolioRepository;
use App\Support\SiteSettingsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct(
        private readonly PortfolioRepository $portfolio,
        private readonly SiteSettingsService $settings,
    ) {}

    public function index(Request $request): View
    {
        $categories = $this->portfolio->categories();
        $requestedCategory = trim((string) $request->query('category', 'All'));

        $activeCategory = 'All';
        foreach ($categories as $category) {
            if (strcasecmp($category, $requestedCategory) === 0) {
                $activeCategory = $category;
                break;
            }
        }

        return view('pages.projects', [
            'profile' => $this->settings->profile(),
            'pages' => $this->settings->pages(),
            'pageSeo' => $this->settings->pageSeo('projects'),
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'categoryCounts' => $this->portfolio->categoryCounts(),
            'projects' => $this->portfolio->publishedProjects(),
            'filteredProjects' => $this->portfolio->publishedProjects($activeCategory === 'All' ? null : $activeCategory),
        ]);
    }

    public function show(string $slug): View
    {
        $project = $this->portfolio->findPublishedBySlug($slug);

        if ($project === null) {
            abort(404);
        }

        $adjacent = $this->portfolio->adjacentProjects($slug);

        return view('pages.project-detail', [
            'profile' => $this->settings->profile(),
            'project' => $project,
            'previousProject' => $adjacent['previous'],
            'nextProject' => $adjacent['next'],
        ]);
    }
}
