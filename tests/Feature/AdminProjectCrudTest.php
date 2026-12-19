<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProjectCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_can_create_project_with_thumbnail_and_multiple_gallery_images(): void
    {
        Storage::fake('public');
        config(['portfolio.media.disk' => 'public']);

        $thumbnail = UploadedFile::fake()->image('thumb.webp', 1200, 800);
        $screenOne = UploadedFile::fake()->image('screen1.png', 1400, 900);
        $screenTwo = UploadedFile::fake()->image('screen2.jpg', 1400, 900);

        $response = $this->actingAs($this->admin)->post(route('admin.projects.store'), [
            'title' => 'Hosted Booking Platform',
            'slug' => '',
            'category' => 'Full-stack Applications',
            'short_description' => 'End-to-end reservation workflow for local clinics.',
            'description' => 'Complete overview of the hosted booking platform built with Laravel.',
            'problem' => 'Phone bookings led to double scheduling.',
            'purpose' => 'Allow instant online scheduling.',
            'contribution' => 'Built database schema, backend, and responsive UI.',
            'year' => '2026',
            'role' => 'Full-stack Web Development',
            'technologies_input' => 'Laravel, PHP, MySQL, Tailwind CSS',
            'features_input' => "Real-time slot booking\nAutomated confirmation emails",
            'live_url' => 'https://booking.example.org',
            'github_url' => 'https://github.com/example/booking-platform',
            'thumbnail' => $thumbnail,
            'gallery_images' => [$screenOne, $screenTwo],
            'gallery_alt_texts' => ['Calendar booking view', 'Admin schedule screen'],
            'gallery_captions' => ['Public booking calendar', 'Staff management view'],
            'featured' => '1',
            'published' => '1',
            'sort_order' => 1,
        ]);

        $project = Project::query()->where('slug', 'hosted-booking-platform')->first();

        $this->assertNotNull($project);
        $response->assertRedirect(route('admin.projects.edit', $project));
        $this->assertSame(['Laravel', 'PHP', 'MySQL', 'Tailwind CSS'], $project->technologies);
        $this->assertSame(['Real-time slot booking', 'Automated confirmation emails'], $project->features);
        $this->assertTrue($project->published);
        $this->assertTrue($project->featured);
        $this->assertNotNull($project->thumbnail_path);
        Storage::disk('public')->assertExists($project->thumbnail_path);

        $this->assertCount(2, $project->images);
        foreach ($project->images as $image) {
            Storage::disk('public')->assertExists($image->image_path);
        }
    }

    public function test_admin_can_create_project_without_screenshots(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.projects.store'), [
            'title' => 'Text Only Project',
            'category' => 'Personal Projects',
            'short_description' => 'Minimal project saved before screenshots exist.',
            'description' => 'Detailed description of a project without uploaded screenshots.',
            'live_url' => 'https://text-only.example.org',
            'published' => '0',
        ]);

        $project = Project::query()->where('slug', 'text-only-project')->first();
        $this->assertNotNull($project);
        $response->assertRedirect(route('admin.projects.edit', $project));
        $this->assertNull($project->thumbnail_path);
        $this->assertCount(0, $project->images);
    }

    public function test_duplicate_slugs_and_invalid_urls_are_rejected(): void
    {
        Project::factory()->create(['slug' => 'existing-project']);

        $response = $this->actingAs($this->admin)
            ->from(route('admin.projects.create'))
            ->post(route('admin.projects.store'), [
                'title' => 'Duplicate Slug Attempt',
                'slug' => 'existing-project',
                'category' => 'Business Websites',
                'short_description' => 'Short summary.',
                'description' => 'Full description.',
                'live_url' => 'javascript:alert(1)',
                'github_url' => 'ftp://invalid.example.org/repo',
            ]);

        $response->assertRedirect(route('admin.projects.create'));
        $response->assertSessionHasErrors(['slug', 'live_url', 'github_url']);
    }

    public function test_invalid_file_types_and_oversized_thumbnails_are_rejected(): void
    {
        Storage::fake('public');

        $invalidFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');
        $oversizedImage = UploadedFile::fake()->image('huge.png')->size(6000);

        $this->actingAs($this->admin)
            ->from(route('admin.projects.create'))
            ->post(route('admin.projects.store'), [
                'title' => 'Bad File Project',
                'category' => 'Other Web Projects',
                'short_description' => 'Short summary.',
                'description' => 'Full description.',
                'thumbnail' => $invalidFile,
            ])
            ->assertSessionHasErrors(['thumbnail']);

        $this->actingAs($this->admin)
            ->from(route('admin.projects.create'))
            ->post(route('admin.projects.store'), [
                'title' => 'Oversized File Project',
                'category' => 'Other Web Projects',
                'short_description' => 'Short summary.',
                'description' => 'Full description.',
                'thumbnail' => $oversizedImage,
            ])
            ->assertSessionHasErrors(['thumbnail']);
    }

    public function test_admin_can_update_project_and_cleanup_replaced_images_safely(): void
    {
        Storage::fake('public');
        config(['portfolio.media.disk' => 'public']);

        $oldThumb = UploadedFile::fake()->image('old.png')->store('projects/demo', 'public');
        $sharedThumb = UploadedFile::fake()->image('shared.png')->store('projects/demo', 'public');
        $oldGallery = UploadedFile::fake()->image('shot.png')->store('projects/demo', 'public');

        $project = Project::factory()->create([
            'title' => 'Original Title',
            'slug' => 'original-title',
            'thumbnail_path' => $oldThumb,
        ]);

        // Second project referencing shared image to prove safe reference checking
        Project::factory()->create([
            'slug' => 'other-project',
            'thumbnail_path' => $sharedThumb,
        ]);

        $galleryRecord = ProjectImage::factory()->create([
            'project_id' => $project->id,
            'image_path' => $oldGallery,
            'alt_text' => 'Old screenshot',
        ]);

        $newThumb = UploadedFile::fake()->image('new-thumb.webp', 1000, 600);

        $response = $this->actingAs($this->admin)->put(route('admin.projects.update', $project), [
            'title' => 'Updated Title',
            'slug' => 'updated-title',
            'category' => 'Management Systems',
            'short_description' => 'Updated summary.',
            'description' => 'Updated description.',
            'live_url' => 'https://updated.example.org',
            'thumbnail' => $newThumb,
            'existing_images' => [
                $galleryRecord->id => [
                    'alt_text' => 'Old screenshot',
                    'delete' => '1',
                ],
            ],
            'published' => '1',
            'featured' => '1',
            'sort_order' => 2,
        ]);

        $response->assertRedirect(route('admin.projects.edit', $project));

        $project->refresh();
        $this->assertSame('Updated Title', $project->title);
        $this->assertSame('updated-title', $project->slug);
        $this->assertNotSame($oldThumb, $project->thumbnail_path);

        Storage::disk('public')->assertMissing($oldThumb);
        Storage::disk('public')->assertMissing($oldGallery);
        Storage::disk('public')->assertExists($project->thumbnail_path);
        Storage::disk('public')->assertExists($sharedThumb);
        $this->assertDatabaseMissing('project_images', ['id' => $galleryRecord->id]);
    }

    public function test_admin_can_delete_project_and_its_unused_media(): void
    {
        Storage::fake('public');
        config(['portfolio.media.disk' => 'public']);

        $thumb = UploadedFile::fake()->image('thumb.webp')->store('projects/remove-me', 'public');
        $shot = UploadedFile::fake()->image('shot.webp')->store('projects/remove-me', 'public');

        $project = Project::factory()->create([
            'slug' => 'remove-me',
            'thumbnail_path' => $thumb,
        ]);

        ProjectImage::factory()->create([
            'project_id' => $project->id,
            'image_path' => $shot,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        $this->assertDatabaseMissing('project_images', ['project_id' => $project->id]);
        Storage::disk('public')->assertMissing($thumb);
        Storage::disk('public')->assertMissing($shot);
    }

    public function test_admin_quick_toggles_search_filter_and_draft_preview(): void
    {
        $draft = Project::factory()->draft()->create([
            'title' => 'Alpha Internal Tool',
            'category' => 'Management Systems',
            'sort_order' => 5,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.projects.index', ['search' => 'Alpha', 'status' => 'draft']))
            ->assertOk()
            ->assertSee('Alpha Internal Tool');

        $this->actingAs($this->admin)
            ->get(route('admin.projects.preview', $draft))
            ->assertOk()
            ->assertSee('ADMIN PREVIEW MODE')
            ->assertSee('Alpha Internal Tool');

        $this->actingAs($this->admin)
            ->patch(route('admin.projects.toggle-published', $draft))
            ->assertRedirect();
        $this->assertTrue($draft->fresh()->published);

        $this->actingAs($this->admin)
            ->patch(route('admin.projects.toggle-featured', $draft))
            ->assertRedirect();
        $this->assertTrue($draft->fresh()->featured);

        $this->actingAs($this->admin)
            ->patch(route('admin.projects.order', $draft), ['sort_order' => 1])
            ->assertRedirect();
        $this->assertSame(1, $draft->fresh()->sort_order);
    }

    public function test_private_media_endpoint_protects_draft_images_and_serves_published_s3_images(): void
    {
        Storage::fake('s3');
        config([
            'portfolio.media.disk' => 's3',
            'portfolio.media.serve_mode' => 'proxy',
        ]);

        $publishedPath = UploadedFile::fake()->image('pub.png')->store('projects/live-app', 's3');
        $draftPath = UploadedFile::fake()->image('draft.png')->store('projects/secret-app', 's3');

        Project::factory()->published()->create(['thumbnail_path' => $publishedPath]);
        Project::factory()->draft()->create(['thumbnail_path' => $draftPath]);

        $this->get(route('media.show', ['path' => $publishedPath]))->assertOk();
        $this->get(route('media.show', ['path' => $draftPath]))->assertNotFound();
        $this->actingAs($this->admin)->get(route('media.show', ['path' => $draftPath]))->assertOk();
    }

    public function test_config_import_command_skips_placeholders_and_is_idempotent(): void
    {
        config([
            'portfolio.projects' => [
                [
                    'title' => 'Example Full-stack Application',
                    'slug' => 'example-full-stack-application',
                    'category' => 'Full-stack Applications',
                    'short_description' => 'Template entry — do not publish.',
                    'description' => 'Template.',
                    'published' => true,
                ],
                [
                    'title' => 'Real Migrated Project',
                    'slug' => 'real-migrated-project',
                    'category' => 'Business Websites',
                    'short_description' => 'Actual hosted website.',
                    'description' => 'Detailed description.',
                    'live_url' => 'https://real-migrated.example.org',
                    'published' => true,
                    'featured' => true,
                ],
            ],
        ]);

        $this->artisan('portfolio:projects:import')->assertSuccessful();
        $this->artisan('portfolio:projects:import')->assertSuccessful();

        $this->assertDatabaseCount('projects', 1);
        $this->assertDatabaseHas('projects', ['slug' => 'real-migrated-project', 'published' => true]);
        $this->assertDatabaseMissing('projects', ['slug' => 'example-full-stack-application']);
    }
}
