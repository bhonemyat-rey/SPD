<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectFilteringAndDetailTest extends TestCase
{
    use RefreshDatabase;

    private function seedSampleDatabaseProjects(): void
    {
        $inventory = Project::factory()->featured()->create([
            'title' => 'Inventory Portal',
            'slug' => 'inventory-portal',
            'category' => 'Management Systems',
            'short_description' => 'Warehouse stock tracking system.',
            'description' => 'Detailed overview of the inventory system.',
            'problem' => 'Manual spreadsheet tracking caused stock mismatches.',
            'purpose' => 'Centralize stock counts and purchase orders.',
            'contribution' => 'Built database schema, Laravel backend, and Blade views.',
            'year' => '2026',
            'role' => 'Full-stack Web Development',
            'technologies' => ['Laravel', 'MySQL', 'Tailwind CSS'],
            'features' => ['Role-based access', 'Low-stock alerts'],
            'live_url' => 'https://inventory.example.org',
            'github_url' => 'https://github.com/example/inventory-portal',
            'sort_order' => 1,
        ]);

        ProjectImage::factory()->create([
            'project_id' => $inventory->id,
            'image_path' => 'projects/inventory-portal/screen-1.webp',
            'alt_text' => 'Inventory table screen',
            'caption' => 'Main stock overview',
            'sort_order' => 1,
        ]);

        Project::factory()->published()->create([
            'title' => 'Studio Landing Site',
            'slug' => 'studio-landing-site',
            'category' => 'Business Websites',
            'short_description' => 'Editorial brochure website.',
            'description' => 'Responsive business site built for speed.',
            'year' => '2025',
            'role' => 'Frontend & Backend Development',
            'technologies' => ['HTML', 'Tailwind CSS', 'JavaScript'],
            'features' => ['Responsive typography'],
            'live_url' => null,
            'github_url' => null,
            'featured' => false,
            'sort_order' => 2,
        ]);

        Project::factory()->draft()->create([
            'title' => 'Hidden Draft App',
            'slug' => 'hidden-draft-app',
            'category' => 'Full-stack Applications',
            'short_description' => 'Unpublished draft.',
            'description' => 'Should never be visible.',
            'featured' => true,
            'published' => false,
            'sort_order' => 0,
        ]);
    }

    public function test_homepage_only_displays_published_and_featured_projects_in_sort_order(): void
    {
        $this->seedSampleDatabaseProjects();

        Project::factory()->featured()->create([
            'title' => 'First Ordered Showcase',
            'slug' => 'first-ordered-showcase',
            'sort_order' => 0,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSeeInOrder(['First Ordered Showcase', 'Inventory Portal']);
        $response->assertDontSee('Studio Landing Site');
        $response->assertDontSee('Hidden Draft App');
    }

    public function test_projects_page_supports_category_filtering_and_empty_category_state(): void
    {
        $this->seedSampleDatabaseProjects();

        $allResponse = $this->get(route('projects.index'));
        $allResponse->assertOk();
        $allResponse->assertSeeInOrder(['Inventory Portal', 'Studio Landing Site']);
        $allResponse->assertDontSee('Hidden Draft App');

        $filteredResponse = $this->get(route('projects.index', ['category' => 'Management Systems']));
        $filteredResponse->assertOk();
        $filteredResponse->assertSee('1 Published Project');

        $emptyCategoryResponse = $this->get(route('projects.index', ['category' => 'Personal Projects']));
        $emptyCategoryResponse->assertOk();
        $emptyCategoryResponse->assertSee('No published projects in "Personal Projects" yet.', false);
    }

    public function test_project_detail_renders_published_project_with_conditional_links_and_pagination(): void
    {
        $this->seedSampleDatabaseProjects();

        $response = $this->get(route('projects.show', ['slug' => 'inventory-portal']));
        $response->assertOk();
        $response->assertSee('Inventory Portal');
        $response->assertSee('Manual spreadsheet tracking caused stock mismatches.');
        $response->assertSee('Role-based access');
        $response->assertSee('Visit Live Website');
        $response->assertSee('View Source Code');
        $response->assertSee('Next Project');
        $response->assertSee('Studio Landing Site');

        $secondResponse = $this->get(route('projects.show', ['slug' => 'studio-landing-site']));
        $secondResponse->assertOk();
        $secondResponse->assertSee('Studio Landing Site');
        $secondResponse->assertDontSee('Visit Live Website');
        $secondResponse->assertDontSee('View Source Code');
        $secondResponse->assertSee('Previous Project');
        $secondResponse->assertSee('Inventory Portal');
    }

    public function test_unpublished_or_unknown_project_slug_returns_404(): void
    {
        $this->seedSampleDatabaseProjects();

        $this->get(route('projects.show', ['slug' => 'hidden-draft-app']))->assertNotFound();
        $this->get(route('projects.show', ['slug' => 'does-not-exist']))->assertNotFound();
    }
}
