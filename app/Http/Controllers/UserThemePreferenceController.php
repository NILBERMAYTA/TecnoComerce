<?php

namespace App\Http\Controllers;

use App\Models\UserThemePreference;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserThemePreferenceController extends Controller
{
    public function __construct(private readonly MediaStorageService $mediaStorage)
    {
    }

    public function edit(Request $request): View
    {
        $preference = $request->user()->themePreference()->firstOrCreate([
            'user_id' => $request->user()->id,
        ], [
            'theme_name' => UserThemePreference::DEFAULT_THEME,
        ]);

        $mode = $preference->normalizeMode($request->query('mode', $preference->theme_mode));

        return view('system.configuracion-usuario', [
            'preference' => $preference,
            'mode' => $mode,
            'themes' => UserThemePreference::BUILT_IN_THEMES,
            'colorFields' => UserThemePreference::COLOR_FIELDS,
            'fontOptions' => UserThemePreference::FONT_OPTIONS,
            'radiusOptions' => UserThemePreference::RADIUS_OPTIONS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'theme_name' => ['required', 'string', Rule::in(array_keys(UserThemePreference::BUILT_IN_THEMES))],
            'theme_mode' => ['required', 'string', Rule::in(['light', 'dark'])],
            'custom_enabled' => ['nullable', 'boolean'],
            'custom_theme' => ['nullable', 'array'],
            'custom_theme.*' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'font_family' => ['nullable', 'string', Rule::in(array_keys(UserThemePreference::FONT_OPTIONS))],
            'radius_selector' => ['nullable', 'string', Rule::in(array_keys(UserThemePreference::RADIUS_OPTIONS))],
            'radius_field' => ['nullable', 'string', Rule::in(array_keys(UserThemePreference::RADIUS_OPTIONS))],
            'radius_box' => ['nullable', 'string', Rule::in(array_keys(UserThemePreference::RADIUS_OPTIONS))],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:' . config('media.max_uploads.logo_kb')],
            'delete_logo' => ['nullable', 'boolean'],
        ], [
            'custom_theme.*.regex' => 'Los colores personalizados deben estar en formato hexadecimal, por ejemplo #2563eb.',
        ]);

        $mode = $validated['theme_mode'];
        $customTheme = collect($validated['custom_theme'] ?? [])
            ->only(array_keys(UserThemePreference::COLOR_FIELDS))
            ->filter(fn ($value) => is_string($value) && $value !== '')
            ->all();

        $preference = $request->user()->themePreference()->updateOrCreate([
            'user_id' => $request->user()->id,
        ], [
            'theme_mode' => $mode,
            'theme_name' => $validated['theme_name'],
            $mode . '_theme_name' => $validated['theme_name'],
            $mode . '_custom_enabled' => (bool) ($validated['custom_enabled'] ?? false),
            $mode . '_custom_theme' => $customTheme,
            $mode . '_font_family' => $validated['font_family'] ?? null,
            $mode . '_radius_selector' => $validated['radius_selector'] ?? null,
            $mode . '_radius_field' => $validated['radius_field'] ?? null,
            $mode . '_radius_box' => $validated['radius_box'] ?? null,
        ]);

        if ($request->boolean('delete_logo')) {
            $this->mediaStorage->deleteThemeLogo($preference);
        }

        if ($request->hasFile('logo')) {
            $this->mediaStorage->storeThemeLogo($preference, $request->file('logo'));
        }

        return redirect()
            ->route('usuario.configuracion', ['mode' => $mode])
            ->with('success', 'Configuracion visual guardada correctamente.');
    }
}
