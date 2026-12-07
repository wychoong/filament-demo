import { Icon, useComponentMethod, useNodeProps } from '@filament/react'
import { useEffect, useMemo, useRef, useState, type ReactNode } from 'react'
import {
    applyTheme,
    debounce,
    isDarkMode,
    matchingPreset,
    randomSettings,
    setDarkMode,
    type CustomizerProps,
    type Settings,
} from './token-customizer/theme.ts'

/**
 * The theme playground's side panel (`App\Filament\Playground\Components\TokenCustomizer`) for React panels. A pick
 * previews at once (CSS variables written in the page) and is saved to the session shortly after, so the server
 * renders it on the next full load. The Vue version is `token-customizer.vue`; both share `token-customizer/theme.ts`.
 */
export default function TokenCustomizer() {
    const props = useNodeProps<CustomizerProps>()
    const callMethod = useComponentMethod()
    const { options, icons } = props

    const [settings, setSettings] = useState<Settings>(props.settings)
    const [code, setCode] = useState(props.code)
    const [status, setStatus] = useState<'saved' | 'saving'>('saved')
    const [isDark, setIsDark] = useState(false)
    const [isCopied, setIsCopied] = useState(false)
    const isFirstRender = useRef(true)

    // The latest caller, so the debounced save below is created once and still calls through the current page.
    const callMethodRef = useRef(callMethod)
    callMethodRef.current = callMethod

    const save = useMemo(
        () =>
            debounce(async (next: Settings) => {
                const response = await callMethodRef.current<{ settings: Settings; code: string }>('save', { settings: next })

                if (response.result) {
                    setCode(response.result.code)
                }

                setStatus('saved')
            }, 400),
        [],
    )

    useEffect(() => setIsDark(isDarkMode()), [])

    useEffect(() => {
        applyTheme(settings, options)

        if (isFirstRender.current) {
            isFirstRender.current = false

            return
        }

        setStatus('saving')
        save(settings)
    }, [settings])

    const update = (changes: Partial<Settings>) => setSettings((current) => ({ ...current, ...changes }))
    const preset = matchingPreset(settings, options)

    const toggleDarkMode = () => {
        setDarkMode(!isDark)
        setIsDark(!isDark)
    }

    const copyCode = async () => {
        await navigator.clipboard.writeText(code)
        setIsCopied(true)
        setTimeout(() => setIsCopied(false), 1500)
    }

    return (
        <aside className="w-full overflow-hidden rounded-xl bg-(--card) shadow-sm ring-1 ring-gray-950/5 lg:sticky lg:top-6 lg:w-80 dark:ring-white/10">
            <div className="flex items-center gap-2 border-b border-gray-950/5 px-4 py-3 dark:border-white/10">
                <div className="min-w-0 flex-1">
                    <h2 className="text-sm font-semibold text-gray-950 dark:text-white">Customize</h2>
                    <p className="text-xs text-gray-500 dark:text-gray-400">
                        {status === 'saving' ? 'Saving…' : 'Saved to your session'}
                    </p>
                </div>

                <IconButton label={isDark ? 'Light mode' : 'Dark mode'} onClick={toggleDarkMode}>
                    <Icon icon={isDark ? icons.light : icons.dark} size={null} className="h-4 w-4" />
                </IconButton>
                <IconButton label="Shuffle" onClick={() => setSettings(randomSettings(options))}>
                    <Icon icon={icons.shuffle} size={null} className="h-4 w-4" />
                </IconButton>
                <IconButton label="Reset" onClick={() => setSettings(props.defaults)}>
                    <Icon icon={icons.reset} size={null} className="h-4 w-4" />
                </IconButton>
            </div>

            <div className="space-y-5 p-4 lg:max-h-[calc(100vh-10rem)] lg:overflow-y-auto">
                <Group label="Preset">
                    <div className="grid grid-cols-2 gap-2">
                        {options.presets.map((option) => (
                            <button
                                key={option.key}
                                type="button"
                                onClick={() => setSettings(option.settings)}
                                className={`flex items-center gap-2 rounded-lg px-2.5 py-2 text-start text-xs font-medium ring-1 transition ${
                                    preset === option.key
                                        ? 'bg-primary-50 text-primary-700 ring-primary-500 dark:bg-primary-500/10 dark:text-primary-300'
                                        : 'text-gray-700 ring-gray-950/10 hover:bg-gray-50 dark:text-gray-200 dark:ring-white/10 dark:hover:bg-white/5'
                                }`}
                            >
                                <span className="flex -space-x-1">
                                    {option.swatches.map((swatch, index) => (
                                        <span
                                            key={index}
                                            className="h-3.5 w-3.5 rounded-full ring-2 ring-(--card)"
                                            style={{ background: swatch }}
                                        />
                                    ))}
                                </span>
                                {option.label}
                            </button>
                        ))}
                    </div>
                </Group>

                <Group label="Accent" value={label(options.primary, settings.primary)}>
                    <div className="grid grid-cols-8 gap-2">
                        {options.primary.map((option) => (
                            <Swatch
                                key={option.key}
                                label={option.label}
                                color={option.palette['500']}
                                isActive={settings.primary === option.key}
                                onClick={() => update({ primary: option.key })}
                            />
                        ))}
                    </div>
                </Group>

                <Group label="Base" value={label(options.gray, settings.gray)}>
                    <div className="grid grid-cols-8 gap-2">
                        {options.gray.map((option) => (
                            <Swatch
                                key={option.key}
                                label={option.label}
                                color={option.palette['500']}
                                isActive={settings.gray === option.key}
                                onClick={() => update({ gray: option.key })}
                            />
                        ))}
                    </div>
                </Group>

                <Group label="Surface" value={label(options.surfaces, settings.surface)}>
                    <div className="grid grid-cols-5 gap-2">
                        {options.surfaces.map((option) => (
                            <button
                                key={option.key}
                                type="button"
                                title={option.label}
                                aria-label={option.label}
                                aria-pressed={settings.surface === option.key}
                                onClick={() => update({ surface: option.key })}
                                className={`flex h-9 overflow-hidden rounded-md ring-1 transition ${
                                    settings.surface === option.key
                                        ? 'ring-2 ring-primary-500'
                                        : 'ring-gray-950/10 hover:ring-gray-950/30 dark:ring-white/10 dark:hover:ring-white/30'
                                }`}
                            >
                                <span
                                    className="flex flex-1 items-center justify-center"
                                    style={{ background: (isDark ? option.dark : option.light)?.background ?? 'var(--gray-50)' }}
                                >
                                    <span
                                        className="h-4 w-4 rounded-sm shadow-sm"
                                        style={{ background: (isDark ? option.dark : option.light)?.card ?? 'var(--color-white)' }}
                                    />
                                </span>
                            </button>
                        ))}
                    </div>
                </Group>

                <Group label="Font">
                    <div className="grid grid-cols-2 gap-2">
                        {options.fonts.map((option) => (
                            <Choice
                                key={option.key}
                                isActive={settings.font === option.key}
                                onClick={() => update({ font: option.key })}
                            >
                                <span style={{ fontFamily: `'${option.family}', var(--font-sans)` }}>{option.label}</span>
                            </Choice>
                        ))}
                    </div>
                </Group>

                <Group label="Radius">
                    <div className="grid grid-cols-6 gap-1.5">
                        {options.radii.map((option) => (
                            <Choice
                                key={option.key}
                                isActive={settings.radius === option.key}
                                onClick={() => update({ radius: option.key })}
                                title={option.label}
                            >
                                <span
                                    className="mx-auto block h-4 w-4 border-s-2 border-t-2 border-current"
                                    style={{ borderTopLeftRadius: `min(${option.value}, 0.75rem)` }}
                                />
                            </Choice>
                        ))}
                    </div>
                </Group>

                <Group label="Density">
                    <div className="grid grid-cols-3 gap-1.5">
                        {options.densities.map((option) => (
                            <Choice
                                key={option.key}
                                isActive={settings.density === option.key}
                                onClick={() => update({ density: option.key })}
                            >
                                {option.label}
                            </Choice>
                        ))}
                    </div>
                </Group>

                <Group label="Panel code">
                    <div className="relative">
                        <pre className="overflow-x-auto rounded-lg bg-gray-950 p-3 pe-10 font-mono text-[11px] leading-relaxed text-gray-100 dark:bg-black/40">
                            {code}
                        </pre>
                        <button
                            type="button"
                            onClick={copyCode}
                            title={isCopied ? 'Copied' : 'Copy'}
                            aria-label={isCopied ? 'Copied' : 'Copy'}
                            className="absolute end-2 top-2 rounded-md p-1 text-gray-400 hover:bg-white/10 hover:text-white"
                        >
                            <Icon icon={isCopied ? icons.copied : icons.copy} size={null} className="h-4 w-4" />
                        </button>
                    </div>
                </Group>
            </div>
        </aside>
    )
}

function label(list: Array<{ key: string; label: string }>, key: string): string | undefined {
    return list.find((option) => option.key === key)?.label
}

function Group({ label, value, children }: { label: string; value?: string; children: ReactNode }) {
    return (
        <section className="space-y-2">
            <div className="flex items-baseline justify-between">
                <h3 className="text-xs font-semibold tracking-wide text-gray-500 uppercase dark:text-gray-400">{label}</h3>
                {value && <span className="text-xs text-gray-500 dark:text-gray-400">{value}</span>}
            </div>
            {children}
        </section>
    )
}

function IconButton({ label, onClick, children }: { label: string; onClick: () => void; children: ReactNode }) {
    return (
        <button
            type="button"
            title={label}
            aria-label={label}
            onClick={onClick}
            className="rounded-lg p-1.5 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-200"
        >
            {children}
        </button>
    )
}

function Swatch({ label, color, isActive, onClick }: { label: string; color: string; isActive: boolean; onClick: () => void }) {
    return (
        <button
            type="button"
            title={label}
            aria-label={label}
            aria-pressed={isActive}
            onClick={onClick}
            className={`aspect-square w-full rounded-full ring-offset-2 ring-offset-(--card) transition ${
                isActive ? 'ring-2 ring-gray-950 dark:ring-white' : 'hover:scale-110'
            }`}
            style={{ background: color }}
        />
    )
}

function Choice({
    isActive,
    onClick,
    title,
    children,
}: {
    isActive: boolean
    onClick: () => void
    title?: string
    children: ReactNode
}) {
    return (
        <button
            type="button"
            title={title}
            aria-label={title}
            aria-pressed={isActive}
            onClick={onClick}
            className={`rounded-lg px-2 py-1.5 text-xs font-medium ring-1 transition ${
                isActive
                    ? 'bg-primary-50 text-primary-700 ring-primary-500 dark:bg-primary-500/10 dark:text-primary-300'
                    : 'text-gray-700 ring-gray-950/10 hover:bg-gray-50 dark:text-gray-200 dark:ring-white/10 dark:hover:bg-white/5'
            }`}
        >
            {children}
        </button>
    )
}
