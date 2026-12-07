// The token customizer's logic, shared by its React (`../token-customizer.tsx`) and Vue (`../token-customizer.vue`)
// components: the settings, the CSS variables that preview them, loading the picked font, and dark mode.

export type Settings = {
    primary: string
    gray: string
    surface: string
    font: string
    radius: string
    density: string
}

export type Palette = Record<string, string>

export type PaletteOption = { key: string; label: string; palette: Palette }

export type Surface = { background: string; card: string }

export type Options = {
    presets: Array<{ key: string; label: string; settings: Settings; swatches: string[] }>
    primary: PaletteOption[]
    gray: PaletteOption[]
    surfaces: Array<{ key: string; label: string; light: Surface | null; dark: Surface | null }>
    fonts: Array<{ key: string; label: string; family: string; url: string }>
    radii: Array<{ key: string; label: string; value: string }>
    densities: Array<{ key: string; label: string; value: string }>
}

export type CustomizerProps = {
    settings: Settings
    defaults: Settings
    options: Options
    code: string
    icons: Record<'shuffle' | 'reset' | 'light' | 'dark' | 'copy' | 'copied', string | null>
}

const STYLE_ID = 'theme-playground-tokens'

const SHADES = ['50', '100', '200', '300', '400', '500', '600', '700', '800', '900', '950']

/** Filament's surfaces, for a surface option that keeps them (`packages/support/resources/css/base.css`). */
const DEFAULT_SURFACES: { light: Surface; dark: Surface } = {
    light: { background: 'var(--gray-50)', card: 'var(--color-white)' },
    dark: { background: 'var(--gray-950)', card: 'var(--gray-900)' },
}

/**
 * The CSS that previews the settings: the same variables, under the same selectors, as the panel's root view prints
 * for them (`@filamentStyles` for the palettes, the font variable, and `getThemeTokensHtml()`), with every value given,
 * so it also undoes what the server printed for earlier settings. Appended last in `<head>`, it wins over the
 * server's rules of the same specificity.
 */
export function buildCss(settings: Settings, options: Options): string {
    const palette = (name: string, list: PaletteOption[]): Palette => list.find((option) => option.key === name)?.palette ?? {}
    const primary = palette(settings.primary, options.primary)
    const gray = palette(settings.gray, options.gray)
    const font = options.fonts.find((option) => option.key === settings.font)
    const radius = options.radii.find((option) => option.key === settings.radius)?.value ?? '0.5rem'
    const density = options.densities.find((option) => option.key === settings.density)?.value ?? '0.25rem'
    const surface = options.surfaces.find((option) => option.key === settings.surface)

    const root = [
        ...SHADES.filter((shade) => primary[shade]).map((shade) => `--primary-${shade}: ${primary[shade]};`),
        ...SHADES.filter((shade) => gray[shade]).map((shade) => `--gray-${shade}: ${gray[shade]};`),
        font ? `--font-family: '${font.family}';` : '',
        `--radius-sm: calc(${radius} * 0.5);`,
        `--radius-md: calc(${radius} * 0.75);`,
        `--radius-lg: ${radius};`,
        `--radius-xl: calc(${radius} * 1.5);`,
        `--spacing: ${density};`,
    ]

    const light = surface?.light ?? DEFAULT_SURFACES.light
    const dark = surface?.dark ?? DEFAULT_SURFACES.dark

    return [
        `:root { ${root.filter(Boolean).join(' ')} }`,
        `:root:not(.dark) { --background: ${light.background}; --card: ${light.card}; }`,
        `.dark { --background: ${dark.background}; --card: ${dark.card}; }`,
    ].join('\n')
}

/** Previews the settings on the page: writes the CSS and loads the font's stylesheet once. */
export function applyTheme(settings: Settings, options: Options): void {
    let style = document.getElementById(STYLE_ID)

    if (!style) {
        style = document.createElement('style')
        style.id = STYLE_ID
    }

    // Kept last in `<head>`, after anything added since, so it stays the rule that wins.
    document.head.append(style)
    style.textContent = buildCss(settings, options)

    const font = options.fonts.find((option) => option.key === settings.font)

    if (font && !document.querySelector(`link[data-theme-playground-font="${font.key}"]`)) {
        const link = document.createElement('link')
        link.rel = 'stylesheet'
        link.href = font.url
        link.dataset.themePlaygroundFont = font.key
        document.head.append(link)
    }
}

export function randomSettings(options: Options): Settings {
    const pick = <T extends { key: string }>(list: T[]): string => list[Math.floor(Math.random() * list.length)].key

    return {
        primary: pick(options.primary),
        gray: pick(options.gray),
        surface: pick(options.surfaces),
        font: pick(options.fonts),
        radius: pick(options.radii),
        density: pick(options.densities),
    }
}

/** The preset whose settings these are, if any. */
export function matchingPreset(settings: Settings, options: Options): string | null {
    const keys = Object.keys(settings) as Array<keyof Settings>

    return options.presets.find((preset) => keys.every((key) => preset.settings[key] === settings[key]))?.key ?? null
}

export function isDarkMode(): boolean {
    return document.documentElement.classList.contains('dark')
}

/** Switches light or dark mode, and stores it where Filament's theme switcher does. */
export function setDarkMode(isDark: boolean): void {
    document.documentElement.classList.toggle('dark', isDark)

    try {
        localStorage.setItem('filament:theme:mode', isDark ? 'dark' : 'light')
    } catch {
        // Storage can be unavailable (private mode); the switch still applies to this page.
    }
}

/** Calls `fn` once calls stop for `wait` milliseconds. */
export function debounce<T extends unknown[]>(fn: (...args: T) => void, wait: number): (...args: T) => void {
    let timeout: ReturnType<typeof setTimeout> | undefined

    return (...args: T) => {
        clearTimeout(timeout)
        timeout = setTimeout(() => fn(...args), wait)
    }
}
