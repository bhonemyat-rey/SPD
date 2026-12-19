<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryMail;
use App\Mail\TestSmtpMail;
use App\Models\Media;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCmsManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create([
            'password' => Hash::make('CurrentAdminPass123!'),
        ]);
    }

    public function test_guests_and_non_admins_cannot_access_cms_management_routes(): void
    {
        $routes = [
            route('admin.settings.profile'),
            route('admin.settings.content'),
            route('admin.settings.contact'),
            route('admin.settings.seo'),
            route('admin.settings.general'),
            route('admin.social-links.index'),
            route('admin.skills.index'),
            route('admin.media.index'),
            route('admin.account.edit'),
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }

        $regularUser = User::factory()->create(['is_admin' => false]);

        foreach ($routes as $url) {
            $this->actingAs($regularUser)->get($url)->assertForbidden();
        }
    }

    public function test_public_website_exposes_zero_hardcoded_placeholders_on_fresh_database(): void
    {
        $forbiddenStrings = [
            '[Your Name]',
            '[YOUR NAME]',
            'YOUR NAME',
            'your.email@example.com',
            '[Your City, Country]',
            '@your-github-handle',
            'in/your-linkedin-profile',
            'URL Pending',
            'URL Not Set',
            'Awaiting Real Screenshot',
            'Configure in config/portfolio.php',
            'PORTFOLIO_CONTACT_EMAIL',
        ];

        foreach ([route('home'), route('about'), route('projects.index'), route('contact.create')] as $url) {
            $response = $this->get($url);
            $response->assertOk();

            foreach ($forbiddenStrings as $forbidden) {
                $response->assertDontSee($forbidden);
            }
        }
    }

    public function test_admin_can_update_profile_settings_and_changes_appear_publicly(): void
    {
        Storage::fake('public');
        config(['portfolio.media.disk' => 'public']);

        $avatar = UploadedFile::fake()->image('portrait.webp', 800, 1000);
        $resume = UploadedFile::fake()->create('resume.pdf', 250, 'application/pdf');

        $this->actingAs($this->admin)
            ->put(route('admin.settings.profile.update'), [
                'full_name' => 'Rey Morales',
                'wordmark' => 'REY MORALES',
                'title' => 'Full-stack Web Developer',
                'location' => 'Manila, Philippines',
                'availability' => 'Available for Q3 web builds',
                'public_email' => 'hello@reymorales.dev',
                'short_intro' => 'Building clear, reliable Laravel and frontend applications.',
                'profile_image_file' => $avatar,
                'resume_pdf_file' => $resume,
            ])
            ->assertRedirect(route('admin.settings.profile'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Rey Morales')
            ->assertSee('REY MORALES')
            ->assertSee('Manila, Philippines')
            ->assertSee('Available for Q3 web builds')
            ->assertSee('hello@reymorales.dev');

        $this->get(route('contact.create'))
            ->assertOk()
            ->assertSee('hello@reymorales.dev');
    }

    public function test_admin_can_manage_hero_about_and_visibility_toggle(): void
    {
        Storage::fake('public');
        config(['portfolio.media.disk' => 'public']);

        $heroVisual = UploadedFile::fake()->image('hero.webp', 1200, 1400);

        $this->actingAs($this->admin)
            ->put(route('admin.settings.content.update'), [
                'hero_main_heading' => 'CRAFTING MODERN WEB SYSTEMS.',
                'hero_secondary_heading' => 'Independent Full-stack Web Developer.',
                'hero_description' => 'Focused on Laravel architecture and editorial design.',
                'hero_primary_button_text' => 'Inspect Projects',
                'hero_primary_button_link' => '/projects',
                'hero_secondary_button_text' => 'Say Hello',
                'hero_secondary_button_link' => '/contact',
                'hero_visual_file' => $heroVisual,
                'about_is_visible' => '1',
                'about_heading' => 'Practical web engineering with visual craft.',
                'about_preview_heading' => 'HOW I WORK.',
                'about_preview_copy' => 'I build functional web applications end to end.',
                'about_intro_paragraphs' => "First custom paragraph.\n\nSecond custom paragraph.",
                'about_what_i_do' => [
                    ['title' => 'Laravel Systems', 'summary' => 'Clean MVC backends.'],
                ],
                'about_approach' => [
                    ['label' => 'Ship Clean Code', 'description' => 'Maintainable and tested.'],
                ],
                'about_goals' => "Build meaningful products\nRefine frontend craft",
                'projects_section_title' => 'FEATURED ARCHIVE.',
                'skills_section_title' => 'CORE TOOLKIT.',
                'contact_cta_heading' => 'READY TO COLLABORATE?',
                'contact_cta_button_text' => 'Start Inquiry',
            ])
            ->assertRedirect(route('admin.settings.content'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('CRAFTING MODERN')
            ->assertSee('Inspect Projects')
            ->assertSee('HOW I WORK.')
            ->assertSee('FEATURED ARCHIVE.')
            ->assertSee('READY TO COLLABORATE?');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Practical web engineering with visual craft.')
            ->assertSee('First custom paragraph.')
            ->assertSee('Laravel Systems')
            ->assertSee('Ship Clean Code')
            ->assertSee('Build meaningful products');

        // Hide About section and verify /about returns 404 and sitemap omits /about
        $this->actingAs($this->admin)
            ->put(route('admin.settings.content.update'), [
                'hero_main_heading' => 'CRAFTING MODERN WEB SYSTEMS.',
                'about_is_visible' => '0',
            ])
            ->assertRedirect(route('admin.settings.content'));

        $this->get(route('about'))->assertNotFound();
        $this->get(route('sitemap'))->assertDontSee(route('about'));
    }

    public function test_admin_can_crud_social_links_and_only_active_valid_links_display_publicly(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.social-links.store'), [
                'platform' => 'github',
                'label' => 'GitHub',
                'handle' => '@reydev',
                'url' => 'https://github.com/reydev',
                'is_active' => '1',
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.social-links.index'));

        $this->actingAs($this->admin)
            ->post(route('admin.social-links.store'), [
                'platform' => 'linkedin',
                'label' => 'LinkedIn',
                'handle' => 'in/reydev',
                'url' => 'https://linkedin.com/in/reydev',
                'is_active' => '0',
                'sort_order' => 2,
            ])
            ->assertRedirect(route('admin.social-links.index'));

        // Reject invalid URL
        $this->actingAs($this->admin)
            ->post(route('admin.social-links.store'), [
                'platform' => 'other',
                'label' => 'Bad Link',
                'url' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors(['url']);

        $this->get(route('contact.create'))
            ->assertOk()
            ->assertSee('https://github.com/reydev')
            ->assertDontSee('https://linkedin.com/in/reydev');

        $github = SocialLink::query()->where('platform', 'github')->firstOrFail();
        $this->actingAs($this->admin)
            ->delete(route('admin.social-links.destroy', $github))
            ->assertRedirect(route('admin.social-links.index'));

        $this->get(route('contact.create'))->assertDontSee('https://github.com/reydev');
    }

    public function test_admin_can_manage_skill_categories_and_skills_reflected_on_homepage(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.skills.categories.store'), [
                'name' => 'Backend',
                'summary' => 'Server-side architecture',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.skills.index'));

        $category = SkillCategory::query()->where('name', 'Backend')->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('admin.skills.store'), [
                'skill_category_id' => $category->id,
                'name' => 'Laravel',
                'note' => 'MVC & routing',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.skills.index'));

        $this->actingAs($this->admin)
            ->post(route('admin.skills.store'), [
                'skill_category_id' => $category->id,
                'name' => 'DisabledSkill',
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.skills.index'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Backend')
            ->assertSee('Laravel')
            ->assertDontSee('DisabledSkill');

        $skill = Skill::query()->where('name', 'Laravel')->firstOrFail();
        $this->actingAs($this->admin)
            ->patch(route('admin.skills.toggle', $skill))
            ->assertRedirect();

        $this->get(route('home'))->assertDontSee('Laravel');
    }

    public function test_media_library_upload_search_replace_and_referenced_delete_protection(): void
    {
        Storage::fake('public');
        config(['portfolio.media.disk' => 'public']);

        $file = UploadedFile::fake()->image('hero-banner.webp', 1280, 720);

        $this->actingAs($this->admin)
            ->post(route('admin.media.store'), [
                'file' => $file,
                'alt_text' => 'Hero banner',
            ])
            ->assertRedirect(route('admin.media.index'));

        $media = Media::query()->firstOrFail();
        $this->assertSame('hero-banner.webp', $media->filename);
        $this->assertSame(1280, $media->width);
        $this->assertSame(720, $media->height);
        Storage::disk('public')->assertExists($media->path);

        // Search works
        $this->actingAs($this->admin)
            ->get(route('admin.media.index', ['search' => 'hero-banner']))
            ->assertOk()
            ->assertSee('hero-banner.webp');

        // Reference this media in a published project thumbnail
        $project = Project::factory()->published()->create([
            'thumbnail_path' => $media->path,
        ]);

        // Attempting delete without confirmation must be blocked
        $this->actingAs($this->admin)
            ->delete(route('admin.media.destroy', $media))
            ->assertSessionHasErrors(['media']);
        $this->assertDatabaseHas('media', ['id' => $media->id]);

        // Replace file cascades updated path to referencing project
        $oldPath = $media->path;
        $replacement = UploadedFile::fake()->image('hero-v2.png', 1600, 900);
        $this->actingAs($this->admin)
            ->put(route('admin.media.update', $media), [
                'alt_text' => 'Updated alt text',
                'replace_file' => $replacement,
            ])
            ->assertRedirect(route('admin.media.index'));

        $media->refresh();
        $project->refresh();
        $this->assertSame($media->path, $project->thumbnail_path);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($media->path);

        // Confirmed delete detaches and removes the asset
        $finalPath = $media->path;
        $this->actingAs($this->admin)
            ->delete(route('admin.media.destroy', $media), ['confirm_referenced' => '1'])
            ->assertRedirect(route('admin.media.index'));

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        $this->assertNull($project->fresh()->thumbnail_path);
        Storage::disk('public')->assertMissing($finalPath);
    }

    public function test_contact_settings_database_recipient_smtp_privacy_and_test_email(): void
    {
        Mail::fake();
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => 'smtp.mailprovider.test',
            'mail.mailers.smtp.password' => 'SUPER-SECRET-SMTP-PASSWORD',
            'portfolio.contact.recipient_email' => null,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.settings.contact.update'), [
                'public_email' => 'public@mydomain.dev',
                'recipient_email' => 'inbox@mydomain.dev',
                'form_enabled' => '1',
                'cta_heading' => 'WORK WITH ME.',
                'description' => 'Reach out any time.',
                'success_message' => 'Custom thank you message!',
            ])
            ->assertRedirect(route('admin.settings.contact'));

        // Never expose SMTP password in admin HTML
        $this->actingAs($this->admin)
            ->get(route('admin.settings.contact'))
            ->assertOk()
            ->assertSee('Operational')
            ->assertDontSee('SUPER-SECRET-SMTP-PASSWORD');

        // Send test email from Admin
        $this->actingAs($this->admin)
            ->post(route('admin.settings.contact.test-email'))
            ->assertRedirect(route('admin.settings.contact'))
            ->assertSessionHas('status');

        Mail::assertSent(TestSmtpMail::class, fn (TestSmtpMail $mail): bool => $mail->hasTo('inbox@mydomain.dev'));

        // Public contact submission uses DB recipient_email and custom success message
        $this->post(route('contact.store'), [
            'name' => 'Jamie Fox',
            'email' => 'jamie@client.dev',
            'subject' => 'Web App Build',
            'message' => 'Looking to collaborate on a full-stack Laravel web app.',
            'website' => '',
        ])
            ->assertRedirect(route('contact.create'))
            ->assertSessionHas('contact_status', 'sent')
            ->assertSessionHas('contact_message', 'Custom thank you message!');

        Mail::assertSent(ContactInquiryMail::class, fn (ContactInquiryMail $mail): bool => $mail->hasTo('inbox@mydomain.dev'));

        // Disabling contact form hides form and blocks submission
        $this->actingAs($this->admin)
            ->put(route('admin.settings.contact.update'), [
                'public_email' => 'public@mydomain.dev',
                'recipient_email' => 'inbox@mydomain.dev',
                'form_enabled' => '0',
            ])
            ->assertRedirect(route('admin.settings.contact'));

        $this->get(route('contact.create'))->assertSee('The online contact form is currently closed.');
        $this->post(route('contact.store'), [
            'name' => 'Jamie Fox',
            'email' => 'jamie@client.dev',
            'subject' => 'Web App Build',
            'message' => 'Looking to collaborate on a full-stack Laravel web app.',
        ])->assertSessionHasErrors(['form']);
    }

    public function test_seo_settings_and_page_overrides_reflect_on_public_pages(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.settings.seo.update'), [
                'default_title' => 'Rey Custom Portfolio',
                'default_description' => 'Default SEO description from database.',
                'default_keywords' => 'Laravel, Full-stack, Web Developer',
                'page_seo' => [
                    'home' => [
                        'title' => 'Home Custom SEO',
                        'description' => 'Homepage custom SEO description.',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.settings.seo'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Home Custom SEO — Rey Custom Portfolio')
            ->assertSee('Homepage custom SEO description.')
            ->assertSee('Laravel, Full-stack, Web Developer');
    }

    public function test_setup_checklist_and_admin_account_updates(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Portfolio Setup Checklist');

        $this->actingAs($this->admin)
            ->post(route('admin.setup.toggle'), ['step' => 'location'])
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($this->admin)
            ->put(route('admin.account.profile.update'), [
                'name' => 'Updated Admin Name',
                'email' => 'newadmin@portfolio.dev',
            ])
            ->assertRedirect(route('admin.account.edit'));

        $this->assertSame('Updated Admin Name', $this->admin->fresh()->name);

        $this->actingAs($this->admin)
            ->put(route('admin.account.password.update'), [
                'current_password' => 'CurrentAdminPass123!',
                'password' => 'BrandNewSecurePass!2026',
                'password_confirmation' => 'BrandNewSecurePass!2026',
            ])
            ->assertRedirect(route('admin.account.edit'));

        $this->assertTrue(Hash::check('BrandNewSecurePass!2026', $this->admin->fresh()->password));
    }
}
