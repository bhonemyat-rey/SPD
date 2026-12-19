<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Support\ProjectMediaStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function __construct(
        private readonly ProjectMediaStorage $media,
    ) {}

    public function show(Request $request, string $path): StreamedResponse
    {
        $clean = $this->media->normalizePath($path);

        $isProjectPath = str_starts_with($clean, 'projects/');
        $isLibraryPath = str_starts_with($clean, 'media/');

        if ($clean === '' || str_contains($clean, '..') || (! $isProjectPath && ! $isLibraryPath)) {
            abort(404);
        }

        $isAdmin = $request->user()?->isAdmin() === true;

        if ($isProjectPath && ! $isAdmin) {
            $isPublishedThumbnail = Project::query()
                ->published()
                ->where('thumbnail_path', $clean)
                ->exists();

            $isPublishedGallery = $isPublishedThumbnail || ProjectImage::query()
                ->where('image_path', $clean)
                ->whereHas('project', fn ($query) => $query->where('published', true))
                ->exists();

            if (! $isPublishedGallery) {
                abort(404);
            }
        }

        $disk = Storage::disk($this->media->diskName());

        if (! $disk->exists($clean)) {
            abort(404);
        }

        $mimeType = $disk->mimeType($clean) ?: 'application/octet-stream';

        return $disk->response($clean, basename($clean), [
            'Content-Type' => $mimeType,
            'Cache-Control' => $isAdmin ? 'private, max-age=300' : 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
