<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use App\Support\SiteSettingsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SocialLinkController extends Controller
{
    public function __construct(
        private readonly SiteSettingsService $settings,
    ) {}

    public function index(): View
    {
        return view('admin.social-links.index', [
            'links' => SocialLink::query()->ordered()->get(),
            'platforms' => $this->platformPresets(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'platform' => ['required', 'string', 'max:60'],
            'label' => ['required', 'string', 'max:100'],
            'handle' => ['nullable', 'string', 'max:120'],
            'url' => ['required', 'string', 'max:500', 'url:http,https'],
            'icon' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'url.url' => 'Profile URL must be a valid HTTP or HTTPS URL.',
        ]);

        SocialLink::query()->create([
            'platform' => strtolower(trim($validated['platform'])),
            'label' => trim($validated['label']),
            'handle' => isset($validated['handle']) && trim($validated['handle']) !== '' ? trim($validated['handle']) : null,
            'url' => trim($validated['url']),
            'icon' => isset($validated['icon']) && trim($validated['icon']) !== '' ? strtolower(trim($validated['icon'])) : strtolower(trim($validated['platform'])),
            'sort_order' => (int) ($validated['sort_order'] ?? (((int) SocialLink::query()->max('sort_order')) + 1)),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->settings->flushCache();

        return redirect()
            ->route('admin.social-links.index')
            ->with('status', 'Social link added.');
    }

    public function update(Request $request, SocialLink $socialLink): RedirectResponse
    {
        $validated = $request->validate([
            'platform' => ['required', 'string', 'max:60'],
            'label' => ['required', 'string', 'max:100'],
            'handle' => ['nullable', 'string', 'max:120'],
            'url' => ['required', 'string', 'max:500', 'url:http,https'],
            'icon' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'url.url' => 'Profile URL must be a valid HTTP or HTTPS URL.',
        ]);

        $socialLink->update([
            'platform' => strtolower(trim($validated['platform'])),
            'label' => trim($validated['label']),
            'handle' => isset($validated['handle']) && trim($validated['handle']) !== '' ? trim($validated['handle']) : null,
            'url' => trim($validated['url']),
            'icon' => isset($validated['icon']) && trim($validated['icon']) !== '' ? strtolower(trim($validated['icon'])) : strtolower(trim($validated['platform'])),
            'sort_order' => (int) ($validated['sort_order'] ?? $socialLink->sort_order),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->settings->flushCache();

        return redirect()
            ->route('admin.social-links.index')
            ->with('status', sprintf('Updated %s link.', $socialLink->label));
    }

    public function toggle(SocialLink $socialLink): RedirectResponse
    {
        $socialLink->update(['is_active' => ! $socialLink->is_active]);
        $this->settings->flushCache();

        return back()->with('status', sprintf('%s is now %s.', $socialLink->label, $socialLink->is_active ? 'enabled' : 'disabled'));
    }

    public function destroy(SocialLink $socialLink): RedirectResponse
    {
        $label = $socialLink->label;
        $socialLink->delete();
        $this->settings->flushCache();

        return redirect()
            ->route('admin.social-links.index')
            ->with('status', sprintf('Deleted %s link.', $label));
    }

    /**
     * @return array<string, string>
     */
    private function platformPresets(): array
    {
        return [
            'github' => 'GitHub',
            'linkedin' => 'LinkedIn',
            'facebook' => 'Facebook',
            'instagram' => 'Instagram',
            'youtube' => 'YouTube',
            'codepen' => 'CodePen',
            'x' => 'X / Twitter',
            'other' => 'Other Custom Link',
        ];
    }
}
