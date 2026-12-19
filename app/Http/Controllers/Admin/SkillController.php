<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Support\SiteSettingsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SkillController extends Controller
{
    public function __construct(
        private readonly SiteSettingsService $settings,
    ) {}

    public function index(): View
    {
        $categories = SkillCategory::query()
            ->ordered()
            ->with(['skills'])
            ->get();

        return view('admin.skills.index', [
            'categories' => $categories,
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'summary' => ['nullable', 'string', 'max:300'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'category';
        $slug = $baseSlug;
        $suffix = 2;
        while (SkillCategory::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        SkillCategory::query()->create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'summary' => isset($validated['summary']) && trim($validated['summary']) !== '' ? trim($validated['summary']) : null,
            'sort_order' => (int) ($validated['sort_order'] ?? (((int) SkillCategory::query()->max('sort_order')) + 1)),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->settings->flushCache();

        return redirect()
            ->route('admin.skills.index')
            ->with('status', sprintf('Skill category "%s" created.', trim($validated['name'])));
    }

    public function updateCategory(Request $request, SkillCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'summary' => ['nullable', 'string', 'max:300'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug($validated['name']) ?: $category->slug;
        if (SkillCategory::query()->where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
            $slug = $slug.'-'.$category->id;
        }

        $category->update([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'summary' => isset($validated['summary']) && trim($validated['summary']) !== '' ? trim($validated['summary']) : null,
            'sort_order' => (int) ($validated['sort_order'] ?? $category->sort_order),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->settings->flushCache();

        return redirect()
            ->route('admin.skills.index')
            ->with('status', sprintf('Category "%s" updated.', $category->name));
    }

    public function destroyCategory(SkillCategory $category): RedirectResponse
    {
        $name = $category->name;
        $category->delete();
        $this->settings->flushCache();

        return redirect()
            ->route('admin.skills.index')
            ->with('status', sprintf('Category "%s" and its skills were deleted.', $name));
    }

    public function storeSkill(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'skill_category_id' => ['required', 'integer', Rule::exists('skill_categories', 'id')],
            'name' => ['required', 'string', 'min:1', 'max:100'],
            'note' => ['nullable', 'string', 'max:220'],
            'icon' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $nextOrder = ((int) Skill::query()->where('skill_category_id', $validated['skill_category_id'])->max('sort_order')) + 1;

        Skill::query()->create([
            'skill_category_id' => (int) $validated['skill_category_id'],
            'name' => trim($validated['name']),
            'note' => isset($validated['note']) && trim($validated['note']) !== '' ? trim($validated['note']) : null,
            'icon' => isset($validated['icon']) && trim($validated['icon']) !== '' ? trim($validated['icon']) : null,
            'sort_order' => (int) ($validated['sort_order'] ?? $nextOrder),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->settings->flushCache();

        return redirect()
            ->route('admin.skills.index')
            ->with('status', sprintf('Skill "%s" added.', trim($validated['name'])));
    }

    public function updateSkill(Request $request, Skill $skill): RedirectResponse
    {
        $validated = $request->validate([
            'skill_category_id' => ['required', 'integer', Rule::exists('skill_categories', 'id')],
            'name' => ['required', 'string', 'min:1', 'max:100'],
            'note' => ['nullable', 'string', 'max:220'],
            'icon' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $skill->update([
            'skill_category_id' => (int) $validated['skill_category_id'],
            'name' => trim($validated['name']),
            'note' => isset($validated['note']) && trim($validated['note']) !== '' ? trim($validated['note']) : null,
            'icon' => isset($validated['icon']) && trim($validated['icon']) !== '' ? trim($validated['icon']) : null,
            'sort_order' => (int) ($validated['sort_order'] ?? $skill->sort_order),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->settings->flushCache();

        return redirect()
            ->route('admin.skills.index')
            ->with('status', sprintf('Skill "%s" updated.', $skill->name));
    }

    public function toggleSkill(Skill $skill): RedirectResponse
    {
        $skill->update(['is_active' => ! $skill->is_active]);
        $this->settings->flushCache();

        return back()->with('status', sprintf('Skill "%s" is now %s.', $skill->name, $skill->is_active ? 'enabled' : 'disabled'));
    }

    public function destroySkill(Skill $skill): RedirectResponse
    {
        $name = $skill->name;
        $skill->delete();
        $this->settings->flushCache();

        return redirect()
            ->route('admin.skills.index')
            ->with('status', sprintf('Skill "%s" deleted.', $name));
    }
}
