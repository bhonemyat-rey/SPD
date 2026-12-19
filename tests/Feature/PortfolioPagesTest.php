<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Support\SiteSettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_with_editorial_structure_and_db_backed_content(): void
    {
        $category = SkillCategory::factory()->create(['name' => 'Backend', 'is_active' => true]);
        Skill::factory()->create(['skill_category_id' => $category->id, 'name' => 'Laravel', 'is_active' => true]);

        app(SiteSettingsService::class)->setMany('about', [
            'is_visible' => true,
            'preview_heading' => 'A LITTLE ABOUT WHAT I DO.',
            'preview_copy' => 'Building practical web applications.',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('I BUILD', false);
        $response->assertSee('EXPERIENCES', false);
        $response->assertSee('Full-stack Web Developer');
        $response->assertSee('A LITTLE ABOUT WHAT I DO.');
        $response->assertSee("HAVE AN IDEA? LET'S BUILD SOMETHING.");
        $response->assertSee('Laravel');
    }

    public function test_about_page_renders_database_sections(): void
    {
        app(SiteSettingsService::class)->setMany('about', [
            'is_visible' => true,
            'heading' => 'Building purposeful web apps.',
            'introduction_paragraphs' => ['Database-backed intro paragraph.'],
            'what_i_do' => [['index' => '01', 'title' => 'Web Apps', 'summary' => 'Laravel builds.']],
            'approach' => [['label' => 'Clarity First', 'description' => 'Simple architecture.']],
            'goals' => ['Deliver practical software.'],
        ]);

        $response = $this->get(route('about'));

        $response->assertOk();
        $response->assertSee('01 / INTRODUCTION');
        $response->assertSee('Building purposeful web apps.');
        $response->assertSee('What I Do');
        $response->assertSee('Development Approach');
        $response->assertSee('Personal Goals');
    }

    public function test_projects_page_renders_categories_and_graceful_empty_state_by_default(): void
    {
        $response = $this->get(route('projects.index'));

        $response->assertOk();
        $response->assertSee('Full-stack Applications');
        $response->assertSee('Business Websites');
        $response->assertSee('Management Systems');
        $response->assertSee('Personal Projects');
        $response->assertSee('Other Web Projects');
        $response->assertSee('Published projects will appear here.');
    }

    public function test_contact_page_renders_form_fields_and_honeypot(): void
    {
        $response = $this->get(route('contact.create'));

        $response->assertOk();
        $response->assertSee('name="name"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="subject"', false);
        $response->assertSee('name="message"', false);
        $response->assertSee('name="website"', false);
    }

    public function test_sitemap_xml_includes_only_published_projects(): void
    {
        $published = Project::factory()->published()->create(['slug' => 'public-case-study']);
        $draft = Project::factory()->draft()->create(['slug' => 'hidden-draft-case-study']);

        $response = $this->get(route('sitemap'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<urlset', false);
        $response->assertSee(route('home'), false);
        $response->assertSee(route('about'), false);
        $response->assertSee(route('projects.index'), false);
        $response->assertSee(route('contact.create'), false);
        $response->assertSee(route('projects.show', ['slug' => $published->slug]), false);
        $response->assertDontSee(route('projects.show', ['slug' => $draft->slug]), false);
    }
}
