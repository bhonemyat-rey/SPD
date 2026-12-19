<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProjectRequest;
use App\Http\Requests\Admin\UpdateProjectRequest;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Support\PortfolioRepository;
use App\Support\ProjectMediaStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function __construct(
        private readonly PortfolioRepository $portfolio,
        private readonly ProjectMediaStorage $media,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', 'all'));

        $query = Project::query()
            ->withCount('images')
            ->ordered();

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $like = '%'.$search.'%';
                $builder
                    ->where('title', 'like', $like)
                    ->orWhere('slug', 'like', $like)
                    ->orWhere('short_description', 'like', $like)
                    ->orWhere('category', 'like', $like);
            });
        }

        if ($category !== '' && strcasecmp($category, 'all') !== 0) {
            $query->where('category', $category);
        }

        match ($status) {
            'published' => $query->where('published', true),
            'draft' => $query->where('published', false),
            'featured' => $query->where('featured', true),
            default => null,
        };

        $projects = $query->paginate(10)->withQueryString();

        return view('admin.projects.index', [
            'projects' => $projects,
            'categories' => $this->portfolio->categories(),
            'filters' => [
                'search' => $search,
                'category' => $category,
                'status' => $status,
            ],
            'media' => $this->media,
        ]);
    }

    public function create(): View
    {
        $nextOrder = ((int) Project::query()->max('sort_order')) + 1;

        return view('admin.projects.create', [
            'categories' => $this->portfolio->categories(),
            'nextOrder' => $nextOrder,
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $project = DB::transaction(function () use ($request, $validated): Project {
            $thumbnailPath = null;

            if ($request->hasFile('thumbnail')) {
                $thumbnailPath = $this->media->storeThumbnail(
                    $request->file('thumbnail'),
                    $validated['slug']
                );
            }

            $project = Project::query()->create([
                'title' => $validated['title'],
                'slug' => $validated['slug'],
                'category' => $validated['category'],
                'short_description' => $validated['short_description'],
                'description' => $validated['description'],
                'problem' => $validated['problem'] ?? null,
                'purpose' => $validated['purpose'] ?? null,
                'contribution' => $validated['contribution'] ?? null,
                'year' => $validated['year'] ?? null,
                'role' => $validated['role'] ?? null,
                'technologies' => $request->parsedTechnologies(),
                'features' => $request->parsedFeatures(),
                'thumbnail_path' => $thumbnailPath,
                'live_url' => $validated['live_url'] ?? null,
                'github_url' => $validated['github_url'] ?? null,
                'featured' => (bool) ($validated['featured'] ?? false),
                'published' => (bool) ($validated['published'] ?? false),
                'sort_order' => (int) ($validated['sort_order'] ?? 0),
            ]);

            $this->storeUploadedGalleryImages($request, $project);

            return $project;
        });

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('status', sprintf('Project "%s" was created successfully.', $project->title));
    }

    public function edit(Project $project): View
    {
        $project->load('images');

        return view('admin.projects.edit', [
            'project' => $project,
            'categories' => $this->portfolio->categories(),
            'thumbnailUrl' => $this->media->url($project->thumbnail_path),
            'media' => $this->media,
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $validated = $request->validated();
        $staleFiles = [];

        DB::transaction(function () use ($request, $validated, $project, &$staleFiles): void {
            $thumbnailPath = $project->thumbnail_path;

            if ($request->hasFile('thumbnail')) {
                if (is_string($thumbnailPath) && $thumbnailPath !== '') {
                    $staleFiles[] = $thumbnailPath;
                }

                $thumbnailPath = $this->media->storeThumbnail(
                    $request->file('thumbnail'),
                    $validated['slug']
                );
            } elseif ($request->boolean('remove_thumbnail') && is_string($thumbnailPath) && $thumbnailPath !== '') {
                $staleFiles[] = $thumbnailPath;
                $thumbnailPath = null;
            }

            $project->update([
                'title' => $validated['title'],
                'slug' => $validated['slug'],
                'category' => $validated['category'],
                'short_description' => $validated['short_description'],
                'description' => $validated['description'],
                'problem' => $validated['problem'] ?? null,
                'purpose' => $validated['purpose'] ?? null,
                'contribution' => $validated['contribution'] ?? null,
                'year' => $validated['year'] ?? null,
                'role' => $validated['role'] ?? null,
                'technologies' => $request->parsedTechnologies(),
                'features' => $request->parsedFeatures(),
                'thumbnail_path' => $thumbnailPath,
                'live_url' => $validated['live_url'] ?? null,
                'github_url' => $validated['github_url'] ?? null,
                'featured' => (bool) ($validated['featured'] ?? false),
                'published' => (bool) ($validated['published'] ?? false),
                'sort_order' => (int) ($validated['sort_order'] ?? 0),
            ]);

            $existingPayload = (array) $request->input('existing_images', []);

            /** @var ProjectImage $image */
            foreach ($project->images()->get() as $image) {
                $item = $existingPayload[$image->id] ?? null;

                if (! is_array($item)) {
                    continue;
                }

                if (! empty($item['delete'])) {
                    $staleFiles[] = $image->image_path;
                    $image->delete();

                    continue;
                }

                $altText = trim((string) ($item['alt_text'] ?? ''));
                $caption = trim((string) ($item['caption'] ?? ''));

                $image->update([
                    'alt_text' => $altText !== '' ? $altText : $image->alt_text,
                    'caption' => $caption !== '' ? $caption : null,
                    'sort_order' => isset($item['sort_order']) ? max(0, (int) $item['sort_order']) : $image->sort_order,
                ]);
            }

            $this->storeUploadedGalleryImages($request, $project);
        });

        foreach (array_unique($staleFiles) as $stalePath) {
            $this->media->deleteIfUnused($stalePath);
        }

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('status', sprintf('Project "%s" was updated successfully.', $project->title));
    }

    public function destroy(Project $project): RedirectResponse
    {
        $title = $project->title;
        $project->loadMissing('images');

        $paths = collect([$project->thumbnail_path])
            ->merge($project->images->pluck('image_path'))
            ->filter(fn (mixed $path): bool => is_string($path) && trim($path) !== '')
            ->unique()
            ->values();

        $project->delete();

        foreach ($paths as $path) {
            $this->media->deleteIfUnused($path);
        }

        return redirect()
            ->route('admin.projects.index')
            ->with('status', sprintf('Project "%s" and its unused screenshots were deleted.', $title));
    }

    public function preview(Project $project): View
    {
        $project->load('images');

        return view('pages.project-detail', [
            'person' => $this->portfolio->person(),
            'project' => $this->portfolio->formatProjectForView($project),
            'previousProject' => null,
            'nextProject' => null,
            'isAdminPreview' => true,
            'previewProjectModel' => $project,
        ]);
    }

    public function togglePublished(Project $project): RedirectResponse
    {
        $project->update([
            'published' => ! $project->published,
        ]);

        return back()->with(
            'status',
            sprintf('"%s" is now %s.', $project->title, $project->published ? 'Published' : 'Draft')
        );
    }

    public function toggleFeatured(Project $project): RedirectResponse
    {
        $project->update([
            'featured' => ! $project->featured,
        ]);

        return back()->with(
            'status',
            sprintf('"%s" %s homepage featured projects.', $project->title, $project->featured ? 'added to' : 'removed from')
        );
    }

    public function updateOrder(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate([
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $project->update([
            'sort_order' => (int) $data['sort_order'],
        ]);

        return back()->with('status', sprintf('Display order updated for "%s".', $project->title));
    }

    private function storeUploadedGalleryImages(StoreProjectRequest $request, Project $project): void
    {
        if (! $request->hasFile('gallery_images')) {
            return;
        }

        $files = $request->file('gallery_images');

        if (! is_array($files)) {
            $files = [$files];
        }

        $altTexts = (array) $request->input('gallery_alt_texts', []);
        $captions = (array) $request->input('gallery_captions', []);
        $startingOrder = ((int) $project->images()->max('sort_order')) + 1;

        foreach (array_values($files) as $idx => $file) {
            if ($file === null) {
                continue;
            }

            $storedPath = $this->media->storeGalleryImage($file, $project->slug);
            $alt = trim((string) ($altTexts[$idx] ?? ''));
            $caption = trim((string) ($captions[$idx] ?? ''));

            $project->images()->create([
                'image_path' => $storedPath,
                'alt_text' => $alt !== '' ? $alt : sprintf('%s screenshot %d', $project->title, $startingOrder + $idx),
                'caption' => $caption !== '' ? $caption : null,
                'sort_order' => $startingOrder + $idx,
            ]);
        }
    }
}
