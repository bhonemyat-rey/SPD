<?php

namespace App\Support;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Support\Collection;

class PortfolioRepository
{
    public function __construct(
        private readonly ProjectMediaStorage $media,
        private readonly SiteSettingsService $settings,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function person(): array
    {
        return $this->settings->profile();
    }

    /**
     * @return array<string, mixed>
     */
    public function hero(): array
    {
        return $this->settings->hero();
    }

    /**
     * @return array<string, mixed>
     */
    public function pages(): array
    {
        return $this->settings->pages();
    }

    /**
     * @return array<string, mixed>
     */
    public function contactConfig(): array
    {
        return $this->settings->contact();
    }

    /**
     * @return array<string, mixed>
     */
    public function seo(): array
    {
        return $this->settings->seo();
    }

    /**
     * @return array<int, array{id: int, platform: string, label: string, handle: ?string, url: string, icon: ?string}>
     */
    public function socials(): array
    {
        return $this->settings->activeSocialLinks();
    }

    /**
     * @return array<string, mixed>
     */
    public function about(): array
    {
        return $this->settings->about();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function skills(): array
    {
        return $this->settings->activeSkills();
    }

    /**
     * @return array<int, string>
     */
    public function categories(): array
    {
        return array_values((array) config('portfolio.categories', []));
    }

    /**
     * Return published projects from the database, optionally filtered by category.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function publishedProjects(?string $category = null): Collection
    {
        $query = Project::query()
            ->with('images')
            ->published()
            ->ordered();

        if ($category !== null && $category !== '' && strcasecmp($category, 'all') !== 0) {
            $query->where('category', $category);
        }

        return $query
            ->get()
            ->values()
            ->map(fn (Project $project, int $index): array => $this->formatProjectForView($project, $index + 1));
    }

    /**
     * Return published and featured projects for the homepage.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function featuredProjects(): Collection
    {
        return Project::query()
            ->with('images')
            ->published()
            ->featured()
            ->ordered()
            ->get()
            ->values()
            ->map(fn (Project $project, int $index): array => $this->formatProjectForView($project, $index + 1));
    }

    /**
     * Find a single published project by its slug.
     *
     * @return array<string, mixed>|null
     */
    public function findPublishedBySlug(string $slug): ?array
    {
        $projects = $this->publishedProjects();
        $match = $projects->first(
            fn (array $project): bool => $project['slug'] === $slug
        );

        return is_array($match) ? $match : null;
    }

    /**
     * Get previous and next published projects relative to a given slug.
     *
     * @return array{previous: array<string, mixed>|null, next: array<string, mixed>|null}
     */
    public function adjacentProjects(string $slug): array
    {
        $projects = $this->publishedProjects()->values();
        $index = $projects->search(fn (array $project): bool => $project['slug'] === $slug);

        if ($index === false) {
            return ['previous' => null, 'next' => null];
        }

        return [
            'previous' => $index > 0 ? $projects->get($index - 1) : null,
            'next' => $index < ($projects->count() - 1) ? $projects->get($index + 1) : null,
        ];
    }

    /**
     * Count published projects per configured category.
     *
     * @return array<string, int>
     */
    public function categoryCounts(): array
    {
        $published = Project::query()
            ->published()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $totalPublished = (int) $published->sum();
        $counts = ['All' => $totalPublished];

        foreach ($this->categories() as $category) {
            $counts[$category] = (int) ($published[$category] ?? 0);
        }

        return $counts;
    }

    /**
     * Format an Eloquent Project model into the view array shape expected by public templates.
     *
     * @return array<string, mixed>
     */
    public function formatProjectForView(Project $project, int $number = 1): array
    {
        $project->loadMissing('images');

        $thumbnailPath = is_string($project->thumbnail_path) && trim($project->thumbnail_path) !== ''
            ? $this->media->normalizePath($project->thumbnail_path)
            : null;
        $thumbnailUrl = $this->media->url($thumbnailPath);

        $liveUrl = is_string($project->live_url) ? trim($project->live_url) : null;
        $githubUrl = is_string($project->github_url) ? trim($project->github_url) : null;

        $gallery = $project->images->values()->map(function (ProjectImage $image, int $idx) use ($project): array {
            $path = $this->media->normalizePath($image->image_path);
            $url = $this->media->url($path);

            return [
                'id' => $image->id,
                'path' => $path,
                'url' => $url,
                'exists' => $url !== null,
                'alt' => trim($image->alt_text) !== '' ? $image->alt_text : sprintf('%s screenshot %d', $project->title, $idx + 1),
                'caption' => is_string($image->caption) && trim($image->caption) !== '' ? $image->caption : null,
            ];
        })->all();

        $technologies = array_values(array_filter(
            (array) ($project->technologies ?? []),
            fn (mixed $item): bool => is_string($item) && trim($item) !== ''
        ));

        $features = array_values(array_filter(
            (array) ($project->features ?? []),
            fn (mixed $item): bool => is_string($item) && trim($item) !== ''
        ));

        return [
            'id' => $project->id,
            'display_number' => str_pad((string) $number, 2, '0', STR_PAD_LEFT),
            'title' => $project->title,
            'slug' => $project->slug,
            'category' => $project->category,
            'short_description' => $project->short_description,
            'description' => $project->description,
            'problem' => is_string($project->problem) && trim($project->problem) !== '' ? $project->problem : null,
            'purpose' => is_string($project->purpose) && trim($project->purpose) !== '' ? $project->purpose : null,
            'contribution' => is_string($project->contribution) && trim($project->contribution) !== '' ? $project->contribution : null,
            'year' => is_string($project->year) && trim($project->year) !== '' ? $project->year : null,
            'role' => is_string($project->role) && trim($project->role) !== '' ? $project->role : null,
            'technologies' => $technologies,
            'features' => $features,
            'thumbnail' => $thumbnailPath,
            'thumbnail_url' => $thumbnailUrl,
            'thumbnail_exists' => $thumbnailUrl !== null,
            'gallery' => $gallery,
            'live_url' => $this->isValidExternalUrl($liveUrl) ? $liveUrl : null,
            'github_url' => $this->isValidExternalUrl($githubUrl) ? $githubUrl : null,
            'featured' => (bool) $project->featured,
            'published' => (bool) $project->published,
            'sort_order' => (int) $project->sort_order,
        ];
    }

    public function isValidExternalUrl(?string $url): bool
    {
        return $this->settings->validUrl($url) !== null;
    }

    public function isContactMailConfigured(): bool
    {
        return (bool) $this->settings->smtpStatus()['operational'];
    }

    public function contactRecipientEmail(): ?string
    {
        $recipient = $this->settings->contact()['recipient_email'] ?? null;

        return is_string($recipient) && trim($recipient) !== '' ? $recipient : null;
    }
}
