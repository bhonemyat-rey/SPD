<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Support\ProjectMediaStorage;
use App\Support\SiteSettingsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function __construct(
        private readonly ProjectMediaStorage $storage,
        private readonly SiteSettingsService $settings,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $items = Media::query()
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where('filename', 'like', $like)
                    ->orWhere('alt_text', 'like', $like)
                    ->orWhere('path', 'like', $like);
            })
            ->latest()
            ->paginate(18)
            ->withQueryString();

        $usages = [];
        foreach ($items as $item) {
            $usages[$item->id] = $this->storage->findMediaUsage($item);
        }

        return view('admin.media.index', [
            'items' => $items,
            'usages' => $usages,
            'search' => $search,
            'storage' => $this->storage,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $maxKb = (int) config('portfolio.media.max_upload_kb', 5120);

        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:jpeg,jpg,png,webp,svg,ico,pdf', 'max:'.$maxKb],
            'folder' => ['nullable', 'string', 'max:40'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ], [
            'file.mimes' => 'Allowed formats: JPEG, PNG, WebP, SVG, ICO, or PDF.',
            'file.max' => 'File may not exceed 5 MB.',
        ]);

        $media = $this->storage->storeLibraryMedia(
            $request->file('file'),
            folder: (string) ($validated['folder'] ?? 'library'),
            altText: isset($validated['alt_text']) && trim($validated['alt_text']) !== '' ? trim($validated['alt_text']) : null
        );

        return redirect()
            ->route('admin.media.index')
            ->with('status', sprintf('Uploaded "%s" to Media Library.', $media->filename));
    }

    public function update(Request $request, Media $media): RedirectResponse
    {
        $maxKb = (int) config('portfolio.media.max_upload_kb', 5120);

        $validated = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:255'],
            'replace_file' => ['nullable', 'file', 'mimes:jpeg,jpg,png,webp,svg,ico,pdf', 'max:'.$maxKb],
        ]);

        $media->update([
            'alt_text' => isset($validated['alt_text']) && trim($validated['alt_text']) !== '' ? trim($validated['alt_text']) : null,
        ]);

        if ($request->hasFile('replace_file')) {
            $this->storage->replaceLibraryMedia($media, $request->file('replace_file'));
            $this->settings->flushCache();
        }

        return redirect()
            ->route('admin.media.index')
            ->with('status', sprintf('Updated media item "%s".', $media->filename));
    }

    public function destroy(Request $request, Media $media): RedirectResponse
    {
        $usages = $this->storage->findMediaUsage($media);
        $confirmed = $request->boolean('confirm_referenced');

        if ($usages !== [] && ! $confirmed) {
            return redirect()
                ->route('admin.media.index')
                ->withErrors([
                    'media' => sprintf(
                        '"%s" is currently referenced by: %s. Confirm deletion below to detach and remove it.',
                        $media->filename,
                        implode('; ', $usages)
                    ),
                ]);
        }

        $filename = $media->filename;
        $this->storage->deleteLibraryMedia($media, forceReferenced: $confirmed);
        $this->settings->flushCache();

        return redirect()
            ->route('admin.media.index')
            ->with('status', sprintf('Deleted "%s" from Media Library.', $filename));
    }
}
