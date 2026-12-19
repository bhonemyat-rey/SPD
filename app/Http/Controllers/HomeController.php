<?php

namespace App\Http\Controllers;

use App\Support\PortfolioRepository;
use App\Support\SiteSettingsService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly PortfolioRepository $portfolio,
        private readonly SiteSettingsService $settings,
    ) {}

    public function index(): View
    {
        return view('pages.home', [
            'profile' => $this->settings->profile(),
            'hero' => $this->settings->hero(),
            'about' => $this->settings->about(),
            'pages' => $this->settings->pages(),
            'contact' => $this->settings->contact(),
            'socials' => $this->portfolio->socials(),
            'skills' => $this->portfolio->skills(),
            'featuredProjects' => $this->portfolio->featuredProjects(),
            'publishedProjectCount' => $this->portfolio->publishedProjects()->count(),
            'pageSeo' => $this->settings->pageSeo('home'),
        ]);
    }

    public function about(): View
    {
        $about = $this->settings->about();

        if (! $about['is_visible']) {
            abort(404);
        }

        return view('pages.about', [
            'profile' => $this->settings->profile(),
            'about' => $about,
            'skills' => $this->portfolio->skills(),
            'pages' => $this->settings->pages(),
            'pageSeo' => $this->settings->pageSeo('about'),
        ]);
    }
}
