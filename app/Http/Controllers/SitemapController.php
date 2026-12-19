<?php

namespace App\Http\Controllers;

use App\Support\PortfolioRepository;
use App\Support\SiteSettingsService;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __construct(
        private readonly PortfolioRepository $portfolio,
        private readonly SiteSettingsService $settings,
    ) {}

    public function index(): Response
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'monthly'],
        ];

        if ($this->settings->about()['is_visible']) {
            $urls[] = ['loc' => route('about'), 'priority' => '0.8', 'changefreq' => 'monthly'];
        }

        $urls[] = ['loc' => route('projects.index'), 'priority' => '0.9', 'changefreq' => 'weekly'];
        $urls[] = ['loc' => route('contact.create'), 'priority' => '0.7', 'changefreq' => 'monthly'];

        foreach ($this->portfolio->publishedProjects() as $project) {
            $urls[] = [
                'loc' => route('projects.show', ['slug' => $project['slug']]),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ];
        }

        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
