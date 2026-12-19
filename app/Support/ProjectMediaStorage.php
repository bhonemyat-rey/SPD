<?php

namespace App\Support;

use App\Models\Media;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\SiteSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ProjectMediaStorage
{
    public function diskName(): string
    {
        $disk = (string) config('portfolio.media.disk', 'public');

        return array_key_exists($disk, (array) config('filesystems.disks', [])) ? $disk : 'public';
    }

    public function serveMode(): string
    {
        return strtolower((string) config('portfolio.media.serve_mode', 'proxy'));
    }

    public function storeThumbnail(UploadedFile $file, string $slug, ?string $altText = null): string
    {
        $path = $this->storeImage($file, 'projects/'.(Str::slug($slug) ?: 'project'), 'thumbnail');
        $this->registerMediaRecord($file, $path, $altText ?? 'Project thumbnail');

        return $path;
    }

    public function storeGalleryImage(UploadedFile $file, string $slug, ?string $altText = null): string
    {
        $path = $this->storeImage($file, 'projects/'.(Str::slug($slug) ?: 'project'), 'gallery');
        $this->registerMediaRecord($file, $path, $altText ?? 'Project screenshot');

        return $path;
    }

    public function storeLibraryMedia(UploadedFile $file, string $folder = 'library', ?string $altText = null): Media
    {
        $safeFolder = Str::slug($folder) ?: 'library';
        $path = $this->storeUploadedAsset($file, 'media/'.$safeFolder, 'asset');

        return $this->registerMediaRecord($file, $path, $altText);
    }

    public function replaceLibraryMedia(Media $media, UploadedFile $file): Media
    {
        $oldPath = $media->path;
        $directory = dirname($oldPath);
        if ($directory === '.' || $directory === '') {
            $directory = 'media/library';
        }

        $newPath = $this->storeUploadedAsset($file, $directory, 'asset');
        [$width, $height] = $this->detectDimensions($file);

        $media->update([
            'filename' => $file->getClientOriginalName() ?: basename($newPath),
            'disk' => $this->diskName(),
            'path' => $newPath,
            'mime_type' => (string) ($file->getMimeType() ?: $file->getClientMimeType() ?: 'application/octet-stream'),
            'size' => (int) ($file->getSize() ?: 0),
            'width' => $width,
            'height' => $height,
        ]);

        // Cascade path update across site settings and project records referencing old path
        $this->cascadePathReplacement($oldPath, $newPath);
        $this->deletePhysicalFileIfUnused($oldPath, ignoreMediaId: $media->id);

        return $media->fresh();
    }

    /**
     * Find all places where a Media record's path is currently referenced.
     *
     * @return array<int, string>
     */
    public function findMediaUsage(Media $media): array
    {
        $path = $this->normalizePath($media->path);
        $usages = [];

        $projectsUsingThumb = Project::query()
            ->where('thumbnail_path', $path)
            ->get(['title', 'published']);

        foreach ($projectsUsingThumb as $project) {
            $status = $project->published ? 'Published' : 'Draft';
            $usages[] = sprintf('Project thumbnail: %s (%s)', $project->title, $status);
        }

        $galleryItems = ProjectImage::query()
            ->with('project:id,title,published')
            ->where('image_path', $path)
            ->get();

        foreach ($galleryItems as $item) {
            $title = $item->project?->title ?? 'Project';
            $status = $item->project?->published ? 'Published' : 'Draft';
            $usages[] = sprintf('Project gallery: %s (%s)', $title, $status);
        }

        $settings = SiteSetting::query()->get();
        foreach ($settings as $setting) {
            if ($setting->decodedValue() === $path) {
                $usages[] = sprintf('Site setting: %s.%s', $setting->group, $setting->key);
            }
        }

        return array_values(array_unique($usages));
    }

    /**
     * Delete a Media record and its underlying file safely.
     */
    public function deleteLibraryMedia(Media $media, bool $forceReferenced = false): bool
    {
        $usages = $this->findMediaUsage($media);

        if ($usages !== [] && ! $forceReferenced) {
            return false;
        }

        $path = $this->normalizePath($media->path);

        if ($forceReferenced) {
            Project::query()->where('thumbnail_path', $path)->update(['thumbnail_path' => null]);
            ProjectImage::query()->where('image_path', $path)->delete();

            $settings = SiteSetting::query()->get();
            foreach ($settings as $setting) {
                if ($setting->decodedValue() === $path) {
                    $setting->delete();
                }
            }
        }

        $mediaId = $media->id;
        $media->delete();
        $this->deletePhysicalFileIfUnused($path, ignoreMediaId: $mediaId);

        return true;
    }

    public function exists(?string $path): bool
    {
        if ($path === null || trim($path) === '') {
            return false;
        }

        $clean = $this->normalizePath($path);

        if ($this->isLegacyPublicAsset($clean)) {
            return is_file(public_path($clean));
        }

        try {
            return Storage::disk($this->diskName())->exists($clean);
        } catch (Throwable) {
            return false;
        }
    }

    public function url(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        $clean = $this->normalizePath($path);

        if ($this->isLegacyPublicAsset($clean)) {
            return is_file(public_path($clean)) ? asset($clean) : null;
        }

        $diskName = $this->diskName();

        if (! $this->exists($clean)) {
            return null;
        }

        if ($diskName === 'public') {
            return Storage::disk('public')->url($clean);
        }

        $mode = $this->serveMode();

        if ($mode === 'signed') {
            try {
                $ttl = max(1, (int) config('portfolio.media.signed_url_ttl_minutes', 60));

                return Storage::disk($diskName)->temporaryUrl($clean, now()->addMinutes($ttl));
            } catch (Throwable) {
                return route('media.show', ['path' => $clean]);
            }
        }

        if ($mode === 'public') {
            return Storage::disk($diskName)->url($clean);
        }

        return route('media.show', ['path' => $clean]);
    }

    /**
     * Delete a stored file only when no other project, gallery, or site setting references it.
     */
    public function deleteIfUnused(?string $path, ?int $ignoreProjectId = null, ?int $ignoreImageId = null): bool
    {
        if ($path === null || trim($path) === '') {
            return false;
        }

        $clean = $this->normalizePath($path);

        if ($this->isLegacyPublicAsset($clean)) {
            return false;
        }

        if ($this->isPathReferenced($clean, $ignoreProjectId, $ignoreImageId)) {
            return false;
        }

        Media::query()->where('path', $clean)->delete();

        return $this->deletePhysicalFile($clean);
    }

    /**
     * Clean up all stored files associated with a project being deleted.
     */
    public function deleteProjectMedia(Project $project): void
    {
        $project->loadMissing('images');

        $paths = collect([$project->thumbnail_path])
            ->merge($project->images->pluck('image_path'))
            ->filter(fn (mixed $path): bool => is_string($path) && trim($path) !== '')
            ->unique()
            ->values();

        foreach ($paths as $path) {
            $this->deleteIfUnused($path, ignoreProjectId: $project->id);
        }
    }

    public function normalizePath(string $path): string
    {
        $clean = str_replace('\\', '/', trim($path));
        $clean = ltrim($clean, '/');

        return preg_replace('#/+#', '/', $clean) ?? $clean;
    }

    public function isLegacyPublicAsset(string $normalizedPath): bool
    {
        return str_starts_with($normalizedPath, 'images/');
    }

    private function isPathReferenced(string $clean, ?int $ignoreProjectId = null, ?int $ignoreImageId = null): bool
    {
        $referencedAsThumbnail = Project::query()
            ->where('thumbnail_path', $clean)
            ->when($ignoreProjectId !== null, fn ($query) => $query->where('id', '!=', $ignoreProjectId))
            ->exists();

        if ($referencedAsThumbnail) {
            return true;
        }

        $referencedAsGallery = ProjectImage::query()
            ->where('image_path', $clean)
            ->when($ignoreProjectId !== null, fn ($query) => $query->where('project_id', '!=', $ignoreProjectId))
            ->when($ignoreImageId !== null, fn ($query) => $query->where('id', '!=', $ignoreImageId))
            ->exists();

        if ($referencedAsGallery) {
            return true;
        }

        foreach (SiteSetting::query()->get() as $setting) {
            if ($setting->decodedValue() === $clean) {
                return true;
            }
        }

        return false;
    }

    private function deletePhysicalFileIfUnused(string $clean, ?int $ignoreMediaId = null): bool
    {
        if ($this->isLegacyPublicAsset($clean)) {
            return false;
        }

        if ($this->isPathReferenced($clean)) {
            return false;
        }

        $otherMedia = Media::query()
            ->where('path', $clean)
            ->when($ignoreMediaId !== null, fn ($query) => $query->where('id', '!=', $ignoreMediaId))
            ->exists();

        if ($otherMedia) {
            return false;
        }

        return $this->deletePhysicalFile($clean);
    }

    private function deletePhysicalFile(string $clean): bool
    {
        try {
            $disk = Storage::disk($this->diskName());

            if ($disk->exists($clean)) {
                return $disk->delete($clean);
            }
        } catch (Throwable) {
            return false;
        }

        return false;
    }

    private function cascadePathReplacement(string $oldPath, string $newPath): void
    {
        Project::query()->where('thumbnail_path', $oldPath)->update(['thumbnail_path' => $newPath]);
        ProjectImage::query()->where('image_path', $oldPath)->update(['image_path' => $newPath]);

        foreach (SiteSetting::query()->get() as $setting) {
            if ($setting->decodedValue() === $oldPath) {
                $setting->update(['value' => json_encode($newPath)]);
            }
        }
    }

    private function registerMediaRecord(UploadedFile $file, string $path, ?string $altText = null): Media
    {
        [$width, $height] = $this->detectDimensions($file);

        return Media::query()->updateOrCreate(
            ['path' => $path],
            [
                'filename' => $file->getClientOriginalName() ?: basename($path),
                'disk' => $this->diskName(),
                'mime_type' => (string) ($file->getMimeType() ?: $file->getClientMimeType() ?: 'application/octet-stream'),
                'size' => (int) ($file->getSize() ?: 0),
                'width' => $width,
                'height' => $height,
                'alt_text' => $altText,
            ]
        );
    }

    /**
     * @return array{0: ?int, 1: ?int}
     */
    private function detectDimensions(UploadedFile $file): array
    {
        try {
            $realPath = $file->getRealPath();
            if ($realPath === false || ! is_file($realPath)) {
                return [null, null];
            }

            $info = @getimagesize($realPath);
            if (is_array($info) && isset($info[0], $info[1])) {
                return [(int) $info[0], (int) $info[1]];
            }
        } catch (Throwable) {
            return [null, null];
        }

        return [null, null];
    }

    private function storeImage(UploadedFile $file, string $directory, string $prefix): string
    {
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'webp');
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

        if (! in_array($extension, $allowedExtensions, true)) {
            $extension = 'webp';
        }

        $filename = sprintf('%s-%s.%s', $prefix, Str::uuid()->toString(), $extension);

        $stored = Storage::disk($this->diskName())->putFileAs($directory, $file, $filename);

        if (! is_string($stored) || $stored === '') {
            throw new \RuntimeException('Unable to store uploaded project image.');
        }

        return $this->normalizePath($stored);
    }

    private function storeUploadedAsset(UploadedFile $file, string $directory, string $prefix): string
    {
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'svg', 'ico', 'pdf'];

        if (! in_array($extension, $allowedExtensions, true)) {
            $extension = 'webp';
        }

        $filename = sprintf('%s-%s.%s', $prefix, Str::uuid()->toString(), $extension);
        $stored = Storage::disk($this->diskName())->putFileAs($directory, $file, $filename);

        if (! is_string($stored) || $stored === '') {
            throw new \RuntimeException('Unable to store uploaded file.');
        }

        return $this->normalizePath($stored);
    }
}
