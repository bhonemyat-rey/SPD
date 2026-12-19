<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TestSmtpMail;
use App\Models\Media;
use App\Support\ProjectMediaStorage;
use App\Support\SiteSettingsService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SettingsController extends Controller
{
    public function __construct(
        private readonly SiteSettingsService $settings,
        private readonly ProjectMediaStorage $media,
    ) {}

    public function index(): RedirectResponse
    {
        return redirect()->route('admin.settings.profile');
    }

    public function profile(): View
    {
        return view('admin.settings.profile', [
            'profile' => $this->settings->profile(),
            'libraryImages' => $this->recentLibraryImages(),
            'media' => $this->media,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $maxKb = (int) config('portfolio.media.max_upload_kb', 5120);

        $validated = $request->validate([
            'full_name' => ['nullable', 'string', 'max:120'],
            'wordmark' => ['nullable', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:140'],
            'availability' => ['nullable', 'string', 'max:180'],
            'public_email' => ['nullable', 'string', 'email:rfc', 'max:190'],
            'short_intro' => ['nullable', 'string', 'max:600'],
            'resume_url' => ['nullable', 'string', 'max:500', 'url:http,https'],
            'profile_image_file' => ['nullable', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:'.$maxKb],
            'profile_image_select' => ['nullable', 'string', 'max:500'],
            'remove_profile_image' => ['nullable', 'boolean'],
            'resume_pdf_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'remove_resume_file' => ['nullable', 'boolean'],
        ]);

        $current = $this->settings->profile();
        $profileImagePath = $this->resolveImageField(
            $request,
            fileField: 'profile_image_file',
            selectField: 'profile_image_select',
            removeField: 'remove_profile_image',
            currentPath: $current['profile_image_path'],
            folder: 'profile',
            altText: ($validated['full_name'] ?? 'Developer').' profile image'
        );

        $resumeFilePath = $current['resume_file_path'];
        if ($request->hasFile('resume_pdf_file')) {
            $uploaded = $this->media->storeLibraryMedia($request->file('resume_pdf_file'), 'resume', 'Resume PDF');
            $resumeFilePath = $uploaded->path;
        } elseif ($request->boolean('remove_resume_file')) {
            $resumeFilePath = null;
        }

        $this->settings->setMany('profile', [
            'full_name' => $validated['full_name'] ?? null,
            'wordmark' => $validated['wordmark'] ?? null,
            'title' => $validated['title'],
            'location' => $validated['location'] ?? null,
            'availability' => $validated['availability'] ?? null,
            'public_email' => $validated['public_email'] ?? null,
            'short_intro' => $validated['short_intro'] ?? null,
            'profile_image_path' => $profileImagePath,
            'resume_url' => $validated['resume_url'] ?? null,
            'resume_file_path' => $resumeFilePath,
        ]);

        // Keep public email synchronized with contact.public_email when provided
        if (array_key_exists('public_email', $validated)) {
            $this->settings->set('contact', 'public_email', $validated['public_email'] ?? null);
        }

        return redirect()
            ->route('admin.settings.profile')
            ->with('status', 'Personal profile settings updated.');
    }

    public function content(): View
    {
        return view('admin.settings.content', [
            'hero' => $this->settings->hero(),
            'about' => $this->settings->about(),
            'pages' => $this->settings->pages(),
            'libraryImages' => $this->recentLibraryImages(),
            'media' => $this->media,
        ]);
    }

    public function updateContent(Request $request): RedirectResponse
    {
        $maxKb = (int) config('portfolio.media.max_upload_kb', 5120);

        $validated = $request->validate([
            // Hero
            'hero_main_heading' => ['required', 'string', 'max:180'],
            'hero_secondary_heading' => ['nullable', 'string', 'max:320'],
            'hero_description' => ['nullable', 'string', 'max:600'],
            'hero_primary_button_text' => ['nullable', 'string', 'max:80'],
            'hero_primary_button_link' => ['nullable', 'string', 'max:300'],
            'hero_secondary_button_text' => ['nullable', 'string', 'max:80'],
            'hero_secondary_button_link' => ['nullable', 'string', 'max:300'],
            'hero_bg_file' => ['nullable', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:'.$maxKb],
            'hero_bg_select' => ['nullable', 'string', 'max:500'],
            'remove_hero_bg' => ['nullable', 'boolean'],
            'hero_visual_file' => ['nullable', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:'.$maxKb],
            'hero_visual_select' => ['nullable', 'string', 'max:500'],
            'remove_hero_visual' => ['nullable', 'boolean'],

            // About
            'about_is_visible' => ['nullable', 'boolean'],
            'about_heading' => ['nullable', 'string', 'max:220'],
            'about_preview_heading' => ['nullable', 'string', 'max:180'],
            'about_preview_copy' => ['nullable', 'string', 'max:1200'],
            'about_intro_paragraphs' => ['nullable', 'string', 'max:8000'],
            'about_what_i_do' => ['nullable', 'array', 'max:12'],
            'about_what_i_do.*.title' => ['nullable', 'string', 'max:140'],
            'about_what_i_do.*.summary' => ['nullable', 'string', 'max:600'],
            'about_approach' => ['nullable', 'array', 'max:12'],
            'about_approach.*.label' => ['nullable', 'string', 'max:120'],
            'about_approach.*.description' => ['nullable', 'string', 'max:600'],
            'about_goals' => ['nullable', 'string', 'max:4000'],
            'about_image_file' => ['nullable', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:'.$maxKb],
            'about_image_select' => ['nullable', 'string', 'max:500'],
            'remove_about_image' => ['nullable', 'boolean'],

            // Other Public Page Sections
            'projects_section_title' => ['nullable', 'string', 'max:180'],
            'projects_section_description' => ['nullable', 'string', 'max:600'],
            'skills_section_title' => ['nullable', 'string', 'max:180'],
            'skills_section_description' => ['nullable', 'string', 'max:600'],
            'contact_cta_heading' => ['nullable', 'string', 'max:200'],
            'contact_cta_description' => ['nullable', 'string', 'max:600'],
            'contact_cta_button_text' => ['nullable', 'string', 'max:80'],
        ]);

        $currentHero = $this->settings->hero();
        $heroBgPath = $this->resolveImageField(
            $request,
            'hero_bg_file',
            'hero_bg_select',
            'remove_hero_bg',
            $currentHero['background_image_path'],
            'hero',
            'Hero background image'
        );
        $heroVisualPath = $this->resolveImageField(
            $request,
            'hero_visual_file',
            'hero_visual_select',
            'remove_hero_visual',
            $currentHero['visual_image_path'],
            'hero',
            'Hero editorial visual'
        );

        $this->settings->setMany('hero', [
            'main_heading' => $validated['hero_main_heading'],
            'secondary_heading' => $validated['hero_secondary_heading'] ?? null,
            'description' => $validated['hero_description'] ?? null,
            'primary_button_text' => $validated['hero_primary_button_text'] ?? null,
            'primary_button_link' => $validated['hero_primary_button_link'] ?? null,
            'secondary_button_text' => $validated['hero_secondary_button_text'] ?? null,
            'secondary_button_link' => $validated['hero_secondary_button_link'] ?? null,
            'background_image_path' => $heroBgPath,
            'visual_image_path' => $heroVisualPath,
        ]);

        $currentAbout = $this->settings->about();
        $aboutImagePath = $this->resolveImageField(
            $request,
            'about_image_file',
            'about_image_select',
            'remove_about_image',
            $currentAbout['image_path'],
            'about',
            'About section image'
        );

        $introParagraphs = $this->splitParagraphs((string) ($validated['about_intro_paragraphs'] ?? ''));
        $goals = $this->splitLines((string) ($validated['about_goals'] ?? ''));

        $whatIDo = [];
        foreach ((array) ($validated['about_what_i_do'] ?? []) as $item) {
            $title = trim((string) ($item['title'] ?? ''));
            $summary = trim((string) ($item['summary'] ?? ''));
            if ($title !== '') {
                $whatIDo[] = [
                    'index' => str_pad((string) (count($whatIDo) + 1), 2, '0', STR_PAD_LEFT),
                    'title' => $title,
                    'summary' => $summary,
                ];
            }
        }

        $approach = [];
        foreach ((array) ($validated['about_approach'] ?? []) as $item) {
            $label = trim((string) ($item['label'] ?? ''));
            $description = trim((string) ($item['description'] ?? ''));
            if ($label !== '') {
                $approach[] = [
                    'label' => $label,
                    'description' => $description,
                ];
            }
        }

        $this->settings->setMany('about', [
            'is_visible' => $request->boolean('about_is_visible'),
            'heading' => $validated['about_heading'] ?? null,
            'preview_heading' => $validated['about_preview_heading'] ?? null,
            'preview_copy' => $validated['about_preview_copy'] ?? null,
            'introduction_paragraphs' => $introParagraphs,
            'what_i_do' => $whatIDo,
            'approach' => $approach,
            'goals' => $goals,
            'image_path' => $aboutImagePath,
        ]);

        $this->settings->setMany('pages', [
            'projects_section_title' => $validated['projects_section_title'] ?? null,
            'projects_section_description' => $validated['projects_section_description'] ?? null,
            'skills_section_title' => $validated['skills_section_title'] ?? null,
            'skills_section_description' => $validated['skills_section_description'] ?? null,
            'contact_cta_heading' => $validated['contact_cta_heading'] ?? null,
            'contact_cta_description' => $validated['contact_cta_description'] ?? null,
            'contact_cta_button_text' => $validated['contact_cta_button_text'] ?? null,
        ]);

        if (! empty($validated['contact_cta_heading'])) {
            $this->settings->set('contact', 'cta_heading', $validated['contact_cta_heading']);
        }

        return redirect()
            ->route('admin.settings.content')
            ->with('status', 'Page content settings saved.');
    }

    public function general(): View
    {
        return view('admin.settings.general', [
            'pages' => $this->settings->pages(),
        ]);
    }

    public function updateGeneral(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'footer_text' => ['nullable', 'string', 'max:400'],
            'nav_home_label' => ['required', 'string', 'max:40'],
            'nav_about_label' => ['required', 'string', 'max:40'],
            'nav_work_label' => ['required', 'string', 'max:40'],
            'nav_contact_label' => ['required', 'string', 'max:40'],
        ]);

        $this->settings->setMany('pages', $validated);

        return redirect()
            ->route('admin.settings.general')
            ->with('status', 'General site & navigation settings updated.');
    }

    public function contact(): View
    {
        return view('admin.settings.contact', [
            'contact' => $this->settings->contact(),
            'smtpStatus' => $this->settings->smtpStatus(),
            'libraryImages' => $this->recentLibraryImages(),
            'media' => $this->media,
        ]);
    }

    public function updateContact(Request $request): RedirectResponse
    {
        $maxKb = (int) config('portfolio.media.max_upload_kb', 5120);

        $validated = $request->validate([
            'public_email' => ['nullable', 'string', 'email:rfc', 'max:190'],
            'recipient_email' => ['nullable', 'string', 'email:rfc', 'max:190'],
            'form_enabled' => ['nullable', 'boolean'],
            'cta_heading' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:800'],
            'success_message' => ['nullable', 'string', 'max:400'],
            'availability' => ['nullable', 'string', 'max:180'],
            'contact_image_file' => ['nullable', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:'.$maxKb],
            'contact_image_select' => ['nullable', 'string', 'max:500'],
            'remove_contact_image' => ['nullable', 'boolean'],
        ]);

        $current = $this->settings->contact();
        $imagePath = $this->resolveImageField(
            $request,
            'contact_image_file',
            'contact_image_select',
            'remove_contact_image',
            $current['image_path'],
            'contact',
            'Contact section image'
        );

        $this->settings->setMany('contact', [
            'public_email' => $validated['public_email'] ?? null,
            'recipient_email' => $validated['recipient_email'] ?? null,
            'form_enabled' => $request->boolean('form_enabled'),
            'cta_heading' => $validated['cta_heading'] ?? null,
            'description' => $validated['description'] ?? null,
            'success_message' => $validated['success_message'] ?? null,
            'availability' => $validated['availability'] ?? null,
            'image_path' => $imagePath,
        ]);

        if (array_key_exists('public_email', $validated)) {
            $this->settings->set('profile', 'public_email', $validated['public_email'] ?? null);
        }

        return redirect()
            ->route('admin.settings.contact')
            ->with('status', 'Contact and email settings updated.');
    }

    public function sendTestEmail(Request $request): RedirectResponse
    {
        $smtpStatus = $this->settings->smtpStatus();

        if (! $smtpStatus['operational']) {
            return redirect()
                ->route('admin.settings.contact')
                ->withErrors(['smtp' => $smtpStatus['message']]);
        }

        try {
            Mail::to((string) $smtpStatus['recipient_email'])
                ->send(new TestSmtpMail((string) ($request->user()?->email ?? 'Admin')));
        } catch (Throwable $exception) {
            Log::error('Admin SMTP test email failed.', ['error' => $exception->getMessage()]);

            return redirect()
                ->route('admin.settings.contact')
                ->withErrors(['smtp' => 'Test email failed to send. Verify SMTP host, port, scheme, and credentials in your environment variables.']);
        }

        return redirect()
            ->route('admin.settings.contact')
            ->with('status', sprintf('Test email sent to %s.', $smtpStatus['recipient_email']));
    }

    public function seo(): View
    {
        return view('admin.settings.seo', [
            'seo' => $this->settings->seo(),
            'libraryImages' => $this->recentLibraryImages(),
            'media' => $this->media,
        ]);
    }

    public function updateSeo(Request $request): RedirectResponse
    {
        $maxKb = (int) config('portfolio.media.max_upload_kb', 5120);

        $validated = $request->validate([
            'default_title' => ['nullable', 'string', 'max:180'],
            'default_description' => ['nullable', 'string', 'max:320'],
            'default_keywords' => ['nullable', 'string', 'max:400'],
            'og_title' => ['nullable', 'string', 'max:180'],
            'og_description' => ['nullable', 'string', 'max:320'],
            'og_image_file' => ['nullable', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:'.$maxKb],
            'og_image_select' => ['nullable', 'string', 'max:500'],
            'remove_og_image' => ['nullable', 'boolean'],
            'favicon_file' => ['nullable', 'file', 'mimes:png,ico,svg,webp', 'max:1024'],
            'favicon_select' => ['nullable', 'string', 'max:500'],
            'remove_favicon' => ['nullable', 'boolean'],
            'page_seo' => ['nullable', 'array'],
            'page_seo.*.title' => ['nullable', 'string', 'max:160'],
            'page_seo.*.description' => ['nullable', 'string', 'max:320'],
        ]);

        $current = $this->settings->seo();

        $ogImagePath = $this->resolveImageField(
            $request,
            'og_image_file',
            'og_image_select',
            'remove_og_image',
            $current['og_image_path'],
            'seo',
            'Open Graph preview image'
        );

        $faviconPath = $this->resolveImageField(
            $request,
            'favicon_file',
            'favicon_select',
            'remove_favicon',
            $current['favicon_path'],
            'seo',
            'Site favicon'
        );

        $pageSeo = [];
        foreach (['home', 'about', 'projects', 'contact'] as $pageKey) {
            $entry = (array) ($validated['page_seo'][$pageKey] ?? []);
            $title = trim((string) ($entry['title'] ?? ''));
            $description = trim((string) ($entry['description'] ?? ''));

            if ($title !== '' || $description !== '') {
                $pageSeo[$pageKey] = [
                    'title' => $title !== '' ? $title : null,
                    'description' => $description !== '' ? $description : null,
                ];
            }
        }

        $this->settings->setMany('seo', [
            'default_title' => $validated['default_title'] ?? null,
            'default_description' => $validated['default_description'] ?? null,
            'default_keywords' => $validated['default_keywords'] ?? null,
            'og_title' => $validated['og_title'] ?? null,
            'og_description' => $validated['og_description'] ?? null,
            'og_image_path' => $ogImagePath,
            'favicon_path' => $faviconPath,
            'page_seo' => $pageSeo,
        ]);

        return redirect()
            ->route('admin.settings.seo')
            ->with('status', 'SEO settings updated.');
    }

    public function toggleSetupStep(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'step' => ['required', 'string', 'max:60'],
        ]);

        $this->settings->toggleSkippedSetupStep($validated['step']);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Setup checklist updated.');
    }

    private function resolveImageField(
        Request $request,
        string $fileField,
        string $selectField,
        string $removeField,
        ?string $currentPath,
        string $folder,
        string $altText,
    ): ?string {
        if ($request->hasFile($fileField)) {
            $uploaded = $this->media->storeLibraryMedia($request->file($fileField), $folder, $altText);

            return $uploaded->path;
        }

        if ($request->boolean($removeField)) {
            return null;
        }

        $selected = trim((string) $request->input($selectField, ''));
        if ($selected !== '') {
            $existsInLibrary = Media::query()->where('path', $selected)->exists();
            if ($existsInLibrary) {
                return $selected;
            }
        }

        return $currentPath;
    }

    /**
     * @return Collection<int, Media>
     */
    private function recentLibraryImages()
    {
        return Media::query()
            ->where('mime_type', 'like', 'image/%')
            ->latest()
            ->limit(40)
            ->get();
    }

    /**
     * @return array<int, string>
     */
    private function splitParagraphs(string $raw): array
    {
        $blocks = preg_split('/\R{2,}/', trim($raw)) ?: [];

        return array_values(array_filter(
            array_map('trim', $blocks),
            fn (string $p): bool => $p !== ''
        ));
    }

    /**
     * @return array<int, string>
     */
    private function splitLines(string $raw): array
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($raw)) ?: [];

        return array_values(array_filter(
            array_map('trim', $lines),
            fn (string $line): bool => $line !== ''
        ));
    }
}
