<?php

namespace App\Console\Commands;

use App\Models\Project;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportConfigProjectsCommand extends Command
{
    protected $signature = 'portfolio:projects:import
                            {--include-unpublished : Also import non-example draft entries from config/portfolio.php}';

    protected $description = 'Idempotently import real project records from config/portfolio.php into the database without duplicating or auto-publishing placeholders.';

    public function handle(): int
    {
        $configProjects = (array) config('portfolio.projects', []);

        if ($configProjects === []) {
            $this->info('No legacy project entries found in config/portfolio.php.');

            return self::SUCCESS;
        }

        $imported = 0;
        $skippedExisting = 0;
        $skippedExamples = 0;
        $skippedDrafts = 0;

        foreach ($configProjects as $index => $entry) {
            if (! is_array($entry)) {
                continue;
            }

            $title = trim((string) ($entry['title'] ?? ''));
            $slug = Str::slug((string) ($entry['slug'] ?? $title));

            if ($title === '' || $slug === '') {
                continue;
            }

            if ($this->isPlaceholderEntry($entry, $slug)) {
                $skippedExamples++;

                continue;
            }

            $isPublished = (bool) ($entry['published'] ?? false);

            if (! $isPublished && ! $this->option('include-unpublished')) {
                $skippedDrafts++;

                continue;
            }

            if (Project::query()->where('slug', $slug)->exists()) {
                $skippedExisting++;

                continue;
            }

            $project = Project::query()->create([
                'title' => $title,
                'slug' => $slug,
                'category' => (string) ($entry['category'] ?? 'Other Web Projects'),
                'short_description' => (string) ($entry['short_description'] ?? ''),
                'description' => (string) ($entry['description'] ?? ''),
                'problem' => isset($entry['problem']) && is_string($entry['problem']) ? $entry['problem'] : null,
                'purpose' => isset($entry['purpose']) && is_string($entry['purpose']) ? $entry['purpose'] : null,
                'contribution' => isset($entry['contribution']) && is_string($entry['contribution']) ? $entry['contribution'] : null,
                'year' => isset($entry['year']) ? (string) $entry['year'] : null,
                'role' => isset($entry['role']) && is_string($entry['role']) ? $entry['role'] : null,
                'technologies' => array_values(array_filter((array) ($entry['technologies'] ?? []), 'is_string')),
                'features' => array_values(array_filter((array) ($entry['features'] ?? []), 'is_string')),
                'thumbnail_path' => isset($entry['thumbnail']) && is_string($entry['thumbnail']) ? ltrim($entry['thumbnail'], '/') : null,
                'live_url' => isset($entry['live_url']) && is_string($entry['live_url']) ? trim($entry['live_url']) : null,
                'github_url' => isset($entry['github_url']) && is_string($entry['github_url']) ? trim($entry['github_url']) : null,
                'featured' => (bool) ($entry['featured'] ?? false),
                'published' => $isPublished,
                'sort_order' => (int) ($entry['sort_order'] ?? ($index + 1)),
            ]);

            foreach ((array) ($entry['gallery'] ?? []) as $imgIndex => $shot) {
                $path = is_array($shot) ? ($shot['path'] ?? null) : (is_string($shot) ? $shot : null);

                if (! is_string($path) || trim($path) === '') {
                    continue;
                }

                $project->images()->create([
                    'image_path' => ltrim($path, '/'),
                    'alt_text' => is_array($shot) && isset($shot['alt']) && is_string($shot['alt'])
                        ? $shot['alt']
                        : sprintf('%s screenshot %d', $project->title, $imgIndex + 1),
                    'caption' => is_array($shot) && isset($shot['caption']) && is_string($shot['caption'])
                        ? $shot['caption']
                        : null,
                    'sort_order' => $imgIndex,
                ]);
            }

            $imported++;
        }

        $this->info(sprintf(
            'Import finished: %d imported, %d skipped (already in DB), %d skipped (example/placeholder), %d skipped (unpublished drafts).',
            $imported,
            $skippedExisting,
            $skippedExamples,
            $skippedDrafts
        ));

        return self::SUCCESS;
    }

    /**
     * @param  array<string, mixed>  $entry
     */
    private function isPlaceholderEntry(array $entry, string $slug): bool
    {
        $title = strtolower((string) ($entry['title'] ?? ''));
        $short = strtolower((string) ($entry['short_description'] ?? ''));

        return str_starts_with($slug, 'example-')
            || str_contains($title, 'example ')
            || str_contains($short, 'template entry');
    }
}
