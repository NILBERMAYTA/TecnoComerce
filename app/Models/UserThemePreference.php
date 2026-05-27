<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'user_id',
    'theme_name',
    'theme_mode',
    'light_theme_name',
    'dark_theme_name',
    'custom_enabled',
    'light_custom_enabled',
    'dark_custom_enabled',
    'custom_theme',
    'light_custom_theme',
    'dark_custom_theme',
    'logo_path',
    'logo_disk',
    'logo_original_name',
    'logo_mime_type',
    'logo_size_bytes',
    'font_family',
    'light_font_family',
    'dark_font_family',
    'radius_selector',
    'light_radius_selector',
    'dark_radius_selector',
    'radius_field',
    'light_radius_field',
    'dark_radius_field',
    'radius_box',
    'light_radius_box',
    'dark_radius_box',
])]
class UserThemePreference extends Model
{
    public const DEFAULT_THEME = 'tecnova';

    public const BUILT_IN_THEMES = [
        'tecnova' => 'TecnoComerce',
        'light' => 'Light',
        'dark' => 'Dark',
        'cupcake' => 'Cupcake',
        'bumblebee' => 'Bumblebee',
        'emerald' => 'Emerald',
        'corporate' => 'Corporate',
        'synthwave' => 'Synthwave',
        'retro' => 'Retro',
        'cyberpunk' => 'Cyberpunk',
        'valentine' => 'Valentine',
        'halloween' => 'Halloween',
        'garden' => 'Garden',
        'forest' => 'Forest',
        'aqua' => 'Aqua',
        'lofi' => 'Lofi',
        'pastel' => 'Pastel',
        'fantasy' => 'Fantasy',
        'wireframe' => 'Wireframe',
        'black' => 'Black',
        'luxury' => 'Luxury',
        'dracula' => 'Dracula',
        'cmyk' => 'CMYK',
        'autumn' => 'Autumn',
        'business' => 'Business',
        'acid' => 'Acid',
        'lemonade' => 'Lemonade',
        'night' => 'Night',
        'coffee' => 'Coffee',
        'winter' => 'Winter',
        'dim' => 'Dim',
        'nord' => 'Nord',
        'sunset' => 'Sunset',
        'caramellatte' => 'Caramellatte',
        'abyss' => 'Abyss',
        'silk' => 'Silk',
    ];

    public const COLOR_FIELDS = [
        '--color-base-100' => 'Fondo principal',
        '--color-base-200' => 'Fondo secundario',
        '--color-base-300' => 'Bordes y fondos suaves',
        '--color-base-content' => 'Texto base',
        '--color-primary' => 'Primario',
        '--color-primary-content' => 'Texto primario',
        '--color-secondary' => 'Secundario',
        '--color-secondary-content' => 'Texto secundario',
        '--color-accent' => 'Acento',
        '--color-accent-content' => 'Texto acento',
        '--color-neutral' => 'Neutral',
        '--color-neutral-content' => 'Texto neutral',
        '--color-info' => 'Info',
        '--color-success' => 'Exito',
        '--color-warning' => 'Advertencia',
        '--color-error' => 'Error',
    ];

    public const FONT_OPTIONS = [
        '' => 'Sistema',
        'Inter, ui-sans-serif, system-ui, sans-serif' => 'Inter / Sans',
        'Arial, ui-sans-serif, system-ui, sans-serif' => 'Arial',
        'Verdana, ui-sans-serif, system-ui, sans-serif' => 'Verdana',
        'Georgia, ui-serif, serif' => 'Georgia',
        'ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace' => 'Monospace',
    ];

    public const RADIUS_OPTIONS = [
        '0rem' => 'Recto',
        '0.25rem' => 'Sutil',
        '0.5rem' => 'Medio',
        '1rem' => 'Redondeado',
        '2rem' => 'Muy redondeado',
    ];

    protected function casts(): array
    {
        return [
            'custom_enabled' => 'boolean',
            'light_custom_enabled' => 'boolean',
            'dark_custom_enabled' => 'boolean',
            'custom_theme' => 'array',
            'light_custom_theme' => 'array',
            'dark_custom_theme' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function logoUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): string => ($this->logo_disk && $this->logo_path)
                ? Storage::disk($this->logo_disk)->url($this->logo_path)
                : asset('logo.png'),
        );
    }

    protected function themeName(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => array_key_exists($value ?? '', self::BUILT_IN_THEMES)
                ? $value
                : self::DEFAULT_THEME,
        );
    }

    public function themeNameForMode(?string $mode = null): string
    {
        $mode = $this->normalizeMode($mode ?? $this->theme_mode);
        $themeName = $this->{$mode . '_theme_name'} ?: ($mode === 'dark' ? 'business' : self::DEFAULT_THEME);

        return array_key_exists($themeName, self::BUILT_IN_THEMES) ? $themeName : self::DEFAULT_THEME;
    }

    public function normalizeMode(?string $mode): string
    {
        return $mode === 'dark' ? 'dark' : 'light';
    }

    public function styleVariables(): array
    {
        return $this->styleVariablesForMode($this->theme_mode);
    }

    public function styleVariablesForMode(?string $mode = null): array
    {
        $mode = $this->normalizeMode($mode ?? $this->theme_mode);
        $variables = [];

        if ($this->{$mode . '_custom_enabled'}) {
            foreach (($this->{$mode . '_custom_theme'} ?? []) as $name => $value) {
                if (array_key_exists($name, self::COLOR_FIELDS) && is_string($value) && $value !== '') {
                    $variables[$name] = $value;
                }
            }
        }

        $fontFamily = $this->{$mode . '_font_family'};

        if ($fontFamily && array_key_exists($fontFamily, self::FONT_OPTIONS)) {
            $variables['--tecnova-font-family'] = $fontFamily;
        }

        foreach (['radius_selector', 'radius_field', 'radius_box'] as $field) {
            $modeField = $mode . '_' . $field;

            if ($this->{$modeField} && array_key_exists($this->{$modeField}, self::RADIUS_OPTIONS)) {
                $variables['--' . str_replace('_', '-', $field)] = $this->{$modeField};
            }
        }

        return $variables;
    }

    public function styleAttributeForMode(?string $mode = null): string
    {
        return collect($this->styleVariablesForMode($mode))
            ->map(fn ($value, $name) => $name . ': ' . e($value))
            ->implode('; ');
    }
}
