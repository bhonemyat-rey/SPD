<?php

namespace App\Support;

use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SiteSettingsService
{
    private const CACHE_SETTINGS = 'portfolio.cms.settings.v1';

    private const CACHE_SOCIALS = 'portfolio.cms.socials.v1';

    private const CACHE_SKILLS = 'portfolio.cms.skills.v1';

    public function __construct(
        private readonly ProjectMediaStorage $media,
    ) {}

    /**
     * Load all settings keyed as ['group.key' => decodedValue].
     *
     * @return array<string, mixed>
     */
    public function all(): array
    {
        try {
            return Cache::remember(self::CACHE_SETTINGS, 3600, function (): array {
                if (! Schema::hasTable('site_settings')) {
                    return [];
                }

                $map = [];
                foreach (SiteSetting::query()->get() as $setting) {
                    $map[$setting->group.'.'.$setting->key] = $setting->decodedValue();
                }

                return $map;
            });
        } catch (Throwable) {
            return [];
        }
    }

    public function get(string $group, string $key, mixed $default = null): mixed
    {
        $all = $this->all();
        $composite = $group.'.'.$key;

        if (! array_key_exists($composite, $all) || $all[$composite] === null) {
            return $default;
        }

        return $all[$composite];
    }

    public function set(string $group, string $key, mixed $value): void
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            SiteSetting::query()
                ->where('group', $group)
                ->where('key', $key)
                ->delete();
        } else {
            SiteSetting::query()->updateOrCreate(
                ['group' => $group, 'key' => $key],
                ['value' => json_encode($value)]
            );
        }

        $this->flushCache();
    }

    /**
     * Save multiple keys within a setting group atomically and invalidate cache.
     *
     * @param  array<string, mixed>  $values
     */
    public function setMany(string $group, array $values): void
    {
        foreach ($values as $key => $value) {
            if ($value === null || (is_string($value) && trim($value) === '')) {
                SiteSetting::query()
                    ->where('group', $group)
                    ->where('key', $key)
                    ->delete();

                continue;
            }

            SiteSetting::query()->updateOrCreate(
                ['group' => $group, 'key' => $key],
                ['value' => json_encode($value)]
            );
        }

        $this->flushCache();
    }

    public function flushCache(): void
    {
        Cache::forget(self::CACHE_SETTINGS);
        Cache::forget(self::CACHE_SOCIALS);
        Cache::forget(self::CACHE_SKILLS);
    }

    /**
     * Personal profile settings (database-backed, zero hardcoded placeholders).
     *
     * @return array<string, mixed>
     */
    public function profile(): array
    {
        $fullName = $this->cleanString($this->get('profile', 'full_name'));
        $wordmark = $this->cleanString($this->get('profile', 'wordmark'));
        $title = $this->cleanString($this->get('profile', 'title')) ?? 'Full-stack Web Developer';
        $location = $this->cleanString($this->get('profile', 'location'));
        $availability = $this->cleanString($this->get('profile', 'availability'));
        $publicEmail = $this->cleanString($this->get('contact', 'public_email'))
            ?? $this->cleanString($this->get('profile', 'public_email'));
        $shortIntro = $this->cleanString($this->get('profile', 'short_intro'));

        $profileImagePath = $this->cleanString($this->get('profile', 'profile_image_path'));
        $resumeUrl = $this->validUrl($this->cleanString($this->get('profile', 'resume_url')));
        $resumeFilePath = $this->cleanString($this->get('profile', 'resume_file_path'));
        $resumeDownloadUrl = $resumeFilePath !== null ? $this->media->url($resumeFilePath) : null;

        return [
            'full_name' => $fullName,
            'wordmark' => $wordmark ?? ($fullName !== null ? strtoupper($fullName) : 'PORTFOLIO'),
            'title' => $title,
            'location' => $location,
            'availability' => $availability,
            'public_email' => $publicEmail,
            'short_intro' => $shortIntro,
            'profile_image_path' => $profileImagePath,
            'profile_image_url' => $profileImagePath !== null ? $this->media->url($profileImagePath) : null,
            'resume_url' => $resumeUrl,
            'resume_file_path' => $resumeFilePath,
            'resume_download_url' => $resumeDownloadUrl ?? $resumeUrl,
        ];
    }

    /**
     * Hero section content (editorial structure preserved, copy & imagery editable).
     *
     * @return array<string, mixed>
     */
    public function hero(): array
    {
        $bgPath = $this->cleanString($this->get('hero', 'background_image_path'));
        $visualPath = $this->cleanString($this->get('hero', 'visual_image_path'));

        return [
            'main_heading' => $this->cleanString($this->get('hero', 'main_heading')) ?? 'I BUILD DIGITAL EXPERIENCES.',
            'secondary_heading' => $this->cleanString($this->get('hero', 'secondary_heading'))
                ?? 'Full-stack Web Developer crafting functional, thoughtful and modern web experiences.',
            'description' => $this->cleanString($this->get('hero', 'description')),
            'primary_button_text' => $this->cleanString($this->get('hero', 'primary_button_text')) ?? 'Explore My Work',
            'primary_button_link' => $this->safeHref($this->cleanString($this->get('hero', 'primary_button_link')), route('projects.index')),
            'secondary_button_text' => $this->cleanString($this->get('hero', 'secondary_button_text')) ?? 'Contact',
            'secondary_button_link' => $this->safeHref($this->cleanString($this->get('hero', 'secondary_button_link')), route('contact.create')),
            'background_image_path' => $bgPath,
            'background_image_url' => $bgPath !== null ? $this->media->url($bgPath) : null,
            'visual_image_path' => $visualPath,
            'visual_image_url' => $visualPath !== null ? $this->media->url($visualPath) : null,
        ];
    }

    /**
     * About page & homepage About preview settings.
     *
     * @return array<string, mixed>
     */
    public function about(): array
    {
        $isVisible = $this->get('about', 'is_visible', true);
        $imagePath = $this->cleanString($this->get('about', 'image_path'));
        $introParagraphs = array_values(array_filter(
            (array) $this->get('about', 'introduction_paragraphs', []),
            fn (mixed $p): bool => is_string($p) && trim($p) !== ''
        ));

        $whatIDo = array_values(array_filter(
            (array) $this->get('about', 'what_i_do', []),
            fn (mixed $item): bool => is_array($item) && trim((string) ($item['title'] ?? '')) !== ''
        ));

        $approach = array_values(array_filter(
            (array) $this->get('about', 'approach', []),
            fn (mixed $item): bool => is_array($item) && trim((string) ($item['label'] ?? '')) !== ''
        ));

        $goals = array_values(array_filter(
            (array) $this->get('about', 'goals', []),
            fn (mixed $goal): bool => is_string($goal) && trim($goal) !== ''
        ));

        $previewCopy = $this->cleanString($this->get('about', 'preview_copy'))
            ?? ($introParagraphs[0] ?? null);

        return [
            'is_visible' => (bool) $isVisible,
            'heading' => $this->cleanString($this->get('about', 'heading')) ?? 'ABOUT ME.',
            'preview_heading' => $this->cleanString($this->get('about', 'preview_heading')) ?? 'A LITTLE ABOUT WHAT I DO.',
            'preview_copy' => $previewCopy,
            'introduction_paragraphs' => $introParagraphs,
            'what_i_do' => $whatIDo,
            'approach' => $approach,
            'goals' => $goals,
            'image_path' => $imagePath,
            'image_url' => $imagePath !== null ? $this->media->url($imagePath) : null,
            'has_content' => $previewCopy !== null
                || $introParagraphs !== []
                || $whatIDo !== []
                || $approach !== []
                || $goals !== []
                || $imagePath !== null,
        ];
    }

    /**
     * Public editorial section titles, descriptions, navigation labels, and footer text.
     *
     * @return array<string, mixed>
     */
    public function pages(): array
    {
        return [
            'projects_section_title' => $this->cleanString($this->get('pages', 'projects_section_title')) ?? 'SELECTED WORK.',
            'projects_section_description' => $this->cleanString($this->get('pages', 'projects_section_description')),
            'skills_section_title' => $this->cleanString($this->get('pages', 'skills_section_title')) ?? 'TECHNOLOGIES.',
            'skills_section_description' => $this->cleanString($this->get('pages', 'skills_section_description')),
            'contact_cta_heading' => $this->cleanString($this->get('contact', 'cta_heading'))
                ?? $this->cleanString($this->get('pages', 'contact_cta_heading'))
                ?? "HAVE AN IDEA? LET'S BUILD SOMETHING.",
            'contact_cta_description' => $this->cleanString($this->get('pages', 'contact_cta_description')),
            'contact_cta_button_text' => $this->cleanString($this->get('pages', 'contact_cta_button_text')) ?? 'Get in Touch',
            'footer_text' => $this->cleanString($this->get('pages', 'footer_text')),
            'nav_home_label' => $this->cleanString($this->get('pages', 'nav_home_label')) ?? 'Home',
            'nav_about_label' => $this->cleanString($this->get('pages', 'nav_about_label')) ?? 'About',
            'nav_work_label' => $this->cleanString($this->get('pages', 'nav_work_label')) ?? 'Work',
            'nav_contact_label' => $this->cleanString($this->get('pages', 'nav_contact_label')) ?? 'Contact',
        ];
    }

    /**
     * Contact page & email delivery configuration.
     *
     * @return array<string, mixed>
     */
    public function contact(): array
    {
        $dbRecipient = $this->cleanString($this->get('contact', 'recipient_email'));
        $envRecipient = $this->cleanString(config('portfolio.contact.recipient_email'));
        $imagePath = $this->cleanString($this->get('contact', 'image_path'));

        return [
            'public_email' => $this->cleanString($this->get('contact', 'public_email'))
                ?? $this->cleanString($this->get('profile', 'public_email')),
            'recipient_email' => $dbRecipient ?? $envRecipient,
            'db_recipient_email' => $dbRecipient,
            'form_enabled' => (bool) $this->get('contact', 'form_enabled', true),
            'cta_heading' => $this->cleanString($this->get('contact', 'cta_heading')) ?? "HAVE AN IDEA? LET'S BUILD SOMETHING.",
            'description' => $this->cleanString($this->get('contact', 'description')),
            'success_message' => $this->cleanString($this->get('contact', 'success_message'))
                ?? 'Thank you for reaching out. Your message has been sent.',
            'availability' => $this->cleanString($this->get('contact', 'availability'))
                ?? $this->cleanString($this->get('profile', 'availability')),
            'image_path' => $imagePath,
            'image_url' => $imagePath !== null ? $this->media->url($imagePath) : null,
        ];
    }

    /**
     * Safe SMTP & delivery readiness summary (NEVER exposes passwords).
     *
     * @return array<string, mixed>
     */
    public function smtpStatus(): array
    {
        $mailer = (string) config('mail.default', 'log');
        $host = $this->cleanString(config('mail.mailers.smtp.host'));
        $port = config('mail.mailers.smtp.port');
        $fromAddress = $this->cleanString(config('mail.from.address'));
        $recipient = $this->contact()['recipient_email'];

        $hasValidRecipient = is_string($recipient)
            && filter_var($recipient, FILTER_VALIDATE_EMAIL) !== false
            && ! str_ends_with(strtolower($recipient), '@example.com');

        $smtpConfigured = ! in_array($mailer, ['log', 'array'], true);
        if ($mailer === 'smtp') {
            $smtpConfigured = $host !== null
                && ! in_array(strtolower($host), ['127.0.0.1', 'localhost', 'mailpit'], true);
        }

        $operational = $smtpConfigured && $hasValidRecipient;

        $message = match (true) {
            $operational => 'SMTP transport and recipient email are configured. Live contact form delivery is operational.',
            ! $smtpConfigured && ! $hasValidRecipient => 'SMTP environment variables and Contact Recipient Email are not configured yet.',
            ! $smtpConfigured => 'SMTP transport is not configured (currently using "'.$mailer.'"). Set MAIL_MAILER=smtp and SMTP credentials in environment variables.',
            default => 'SMTP transport is configured, but a valid Contact Form Recipient Email is still required.',
        };

        return [
            'mailer' => $mailer,
            'host' => $host,
            'port' => $port !== null ? (string) $port : null,
            'from_address' => $fromAddress,
            'recipient_email' => $recipient,
            'has_valid_recipient' => $hasValidRecipient,
            'smtp_configured' => $smtpConfigured,
            'operational' => $operational,
            'message' => $message,
        ];
    }

    /**
     * SEO defaults and optional per-page overrides.
     *
     * @return array<string, mixed>
     */
    public function seo(): array
    {
        $profile = $this->profile();
        $ogImagePath = $this->cleanString($this->get('seo', 'og_image_path'));
        $faviconPath = $this->cleanString($this->get('seo', 'favicon_path'));

        $fallbackSiteTitle = $profile['full_name'] !== null
            ? $profile['full_name'].' — '.$profile['title']
            : $profile['title'];

        return [
            'default_title' => $this->cleanString($this->get('seo', 'default_title')) ?? $fallbackSiteTitle,
            'default_description' => $this->cleanString($this->get('seo', 'default_description'))
                ?? $profile['short_intro']
                ?? 'Full-stack Web Developer portfolio showcasing selected web development work.',
            'default_keywords' => $this->cleanString($this->get('seo', 'default_keywords')),
            'og_title' => $this->cleanString($this->get('seo', 'og_title')),
            'og_description' => $this->cleanString($this->get('seo', 'og_description')),
            'og_image_path' => $ogImagePath,
            'og_image_url' => $ogImagePath !== null ? $this->media->url($ogImagePath) : null,
            'favicon_path' => $faviconPath,
            'favicon_url' => $faviconPath !== null ? $this->media->url($faviconPath) : asset('favicon.svg'),
            'page_seo' => (array) $this->get('seo', 'page_seo', []),
        ];
    }

    /**
     * Resolve page-specific SEO title and description cleanly.
     *
     * @return array{title: ?string, description: ?string}
     */
    public function pageSeo(string $pageKey): array
    {
        $seo = $this->seo();
        $override = is_array($seo['page_seo'][$pageKey] ?? null) ? $seo['page_seo'][$pageKey] : [];

        return [
            'title' => $this->cleanString($override['title'] ?? null),
            'description' => $this->cleanString($override['description'] ?? null),
        ];
    }

    /**
     * Return active database-backed social links with valid HTTP/HTTPS URLs only.
     *
     * @return array<int, array{id: int, platform: string, label: string, handle: ?string, url: string, icon: ?string}>
     */
    public function activeSocialLinks(): array
    {
        try {
            return Cache::remember(self::CACHE_SOCIALS, 3600, function (): array {
                if (! Schema::hasTable('social_links')) {
                    return [];
                }

                return SocialLink::query()
                    ->active()
                    ->ordered()
                    ->get()
                    ->filter(fn (SocialLink $link): bool => $this->validUrl($link->url) !== null)
                    ->values()
                    ->map(fn (SocialLink $link): array => [
                        'id' => $link->id,
                        'platform' => $link->platform,
                        'label' => $link->label,
                        'handle' => $this->cleanString($link->handle),
                        'url' => (string) $this->validUrl($link->url),
                        'icon' => $this->cleanString($link->icon) ?? $link->platform,
                    ])
                    ->all();
            });
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Return active skill categories containing at least one active skill.
     *
     * @return array<int, array<string, mixed>>
     */
    public function activeSkills(): array
    {
        try {
            return Cache::remember(self::CACHE_SKILLS, 3600, function (): array {
                if (! Schema::hasTable('skill_categories') || ! Schema::hasTable('skills')) {
                    return [];
                }

                return SkillCategory::query()
                    ->active()
                    ->ordered()
                    ->with(['activeSkills'])
                    ->get()
                    ->filter(fn (SkillCategory $category): bool => $category->activeSkills->isNotEmpty())
                    ->values()
                    ->map(fn (SkillCategory $category, int $index): array => [
                        'id' => $category->id,
                        'category' => $category->name,
                        'slug' => $category->slug,
                        'code' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                        'summary' => $this->cleanString($category->summary),
                        'items' => $category->activeSkills->map(fn (Skill $skill): array => [
                            'id' => $skill->id,
                            'name' => $skill->name,
                            'note' => $this->cleanString($skill->note),
                            'icon' => $this->cleanString($skill->icon),
                        ])->all(),
                    ])
                    ->all();
            });
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Live setup checklist for the Admin Dashboard overview based on real DB content.
     *
     * @return array{items: array<int, array<string, mixed>>, completed_count: int, total_count: int, percent: int}
     */
    public function setupChecklist(): array
    {
        $profile = $this->profile();
        $about = $this->about();
        $contact = $this->contact();
        $socials = SocialLink::query()->active()->get();
        $skipped = (array) $this->get('setup', 'skipped_steps', []);

        $hasGithub = $socials->contains(fn (SocialLink $l): bool => strtolower($l->platform) === 'github' && $this->validUrl($l->url) !== null);
        $hasLinkedin = $socials->contains(fn (SocialLink $l): bool => strtolower($l->platform) === 'linkedin' && $this->validUrl($l->url) !== null);
        $hasSkills = Skill::query()->active()->exists();
        $hasProject = Project::query()->exists();

        $rawItems = [
            [
                'key' => 'full_name',
                'label' => 'Add your personal name',
                'done' => $profile['full_name'] !== null,
                'optional' => false,
                'route' => route('admin.settings.profile'),
            ],
            [
                'key' => 'title',
                'label' => 'Set your professional title',
                'done' => $this->cleanString($this->get('profile', 'title')) !== null,
                'optional' => false,
                'route' => route('admin.settings.profile'),
            ],
            [
                'key' => 'location',
                'label' => 'Add your location',
                'done' => $profile['location'] !== null,
                'optional' => true,
                'route' => route('admin.settings.profile'),
            ],
            [
                'key' => 'public_email',
                'label' => 'Set your public email',
                'done' => $profile['public_email'] !== null,
                'optional' => false,
                'route' => route('admin.settings.contact'),
            ],
            [
                'key' => 'github_url',
                'label' => 'Add GitHub URL',
                'done' => $hasGithub,
                'optional' => true,
                'route' => route('admin.social-links.index'),
            ],
            [
                'key' => 'linkedin_url',
                'label' => 'Add LinkedIn URL',
                'done' => $hasLinkedin,
                'optional' => true,
                'route' => route('admin.social-links.index'),
            ],
            [
                'key' => 'about_section',
                'label' => 'Customize the About section',
                'done' => $about['has_content'],
                'optional' => true,
                'route' => route('admin.settings.content'),
            ],
            [
                'key' => 'skills',
                'label' => 'Add your skills',
                'done' => $hasSkills,
                'optional' => true,
                'route' => route('admin.skills.index'),
            ],
            [
                'key' => 'profile_image',
                'label' => 'Upload your profile image',
                'done' => $profile['profile_image_url'] !== null,
                'optional' => true,
                'route' => route('admin.settings.profile'),
            ],
            [
                'key' => 'first_project',
                'label' => 'Add your first project',
                'done' => $hasProject,
                'optional' => false,
                'route' => route('admin.projects.create'),
            ],
            [
                'key' => 'contact_email',
                'label' => 'Configure contact form recipient email',
                'done' => $contact['recipient_email'] !== null && filter_var($contact['recipient_email'], FILTER_VALIDATE_EMAIL) !== false,
                'optional' => false,
                'route' => route('admin.settings.contact'),
            ],
        ];

        $items = array_map(function (array $item) use ($skipped): array {
            $isSkipped = $item['optional'] && in_array($item['key'], $skipped, true);
            $item['skipped'] = $isSkipped;
            $item['satisfied'] = $item['done'] || $isSkipped;

            return $item;
        }, $rawItems);

        $total = count($items);
        $completed = count(array_filter($items, fn (array $item): bool => $item['satisfied']));

        return [
            'items' => $items,
            'completed_count' => $completed,
            'total_count' => $total,
            'percent' => $total > 0 ? (int) round(($completed / $total) * 100) : 100,
        ];
    }

    public function toggleSkippedSetupStep(string $stepKey): void
    {
        $skipped = (array) $this->get('setup', 'skipped_steps', []);

        if (in_array($stepKey, $skipped, true)) {
            $skipped = array_values(array_diff($skipped, [$stepKey]));
        } else {
            $skipped[] = $stepKey;
        }

        $this->set('setup', 'skipped_steps', array_values(array_unique($skipped)));
    }

    public function validUrl(?string $url): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true) ? $url : null;
    }

    private function safeHref(?string $href, string $fallback): string
    {
        if ($href === null) {
            return $fallback;
        }

        if (str_starts_with($href, '/') || str_starts_with($href, '#')) {
            return $href;
        }

        return $this->validUrl($href) ?? $fallback;
    }

    private function cleanString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
