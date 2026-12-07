<script setup lang="ts">
/**
 * The theme playground's side panel (`App\Filament\Playground\Components\TokenCustomizer`) for Vue panels. A pick
 * previews at once (CSS variables written in the page) and is saved to the session shortly after, so the server
 * renders it on the next full load. The React version is `token-customizer.tsx`; both share `token-customizer/theme.ts`.
 */
import { Icon, useComponentMethod, useNodeProps } from '@filament/vue'
import { computed, onMounted, ref, watch } from 'vue'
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

const props = useNodeProps<CustomizerProps>()
const callMethod = useComponentMethod()

const options = computed(() => props.value.options)
const icons = computed(() => props.value.icons)

const settings = ref<Settings>({ ...props.value.settings })
const code = ref(props.value.code)
const status = ref<'saved' | 'saving'>('saved')
const isDark = ref(false)
const isCopied = ref(false)

const preset = computed(() => matchingPreset(settings.value, options.value))

const save = debounce(async (next: Settings) => {
    const response = await callMethod<{ settings: Settings; code: string }>('save', { settings: next })

    if (response.result) {
        code.value = response.result.code
    }

    status.value = 'saved'
}, 400)

onMounted(() => {
    isDark.value = isDarkMode()
    applyTheme(settings.value, options.value)
})

watch(
    settings,
    (next) => {
        applyTheme(next, options.value)
        status.value = 'saving'
        save({ ...next })
    },
    { deep: true },
)

function update(changes: Partial<Settings>) {
    settings.value = { ...settings.value, ...changes }
}

function toggleDarkMode() {
    setDarkMode(!isDark.value)
    isDark.value = !isDark.value
}

async function copyCode() {
    await navigator.clipboard.writeText(code.value)
    isCopied.value = true
    setTimeout(() => (isCopied.value = false), 1500)
}

function label(list: Array<{ key: string; label: string }>, key: string): string | undefined {
    return list.find((option) => option.key === key)?.label
}

const choiceClasses = (isActive: boolean) => [
    'rounded-lg px-2 py-1.5 text-xs font-medium ring-1 transition',
    isActive
        ? 'bg-primary-50 text-primary-700 ring-primary-500 dark:bg-primary-500/10 dark:text-primary-300'
        : 'text-gray-700 ring-gray-950/10 hover:bg-gray-50 dark:text-gray-200 dark:ring-white/10 dark:hover:bg-white/5',
]

const swatchClasses = (isActive: boolean) => [
    'aspect-square w-full rounded-full ring-offset-2 ring-offset-(--card) transition',
    isActive ? 'ring-2 ring-gray-950 dark:ring-white' : 'hover:scale-110',
]

const iconButtonClasses =
    'rounded-lg p-1.5 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-200'

const groupLabelClasses = 'text-xs font-semibold tracking-wide text-gray-500 uppercase dark:text-gray-400'
</script>

<template>
    <aside
        class="w-full overflow-hidden rounded-xl bg-(--card) shadow-sm ring-1 ring-gray-950/5 lg:sticky lg:top-6 lg:w-80 dark:ring-white/10"
    >
        <div class="flex items-center gap-2 border-b border-gray-950/5 px-4 py-3 dark:border-white/10">
            <div class="min-w-0 flex-1">
                <h2 class="text-sm font-semibold text-gray-950 dark:text-white">Customize</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    {{ status === 'saving' ? 'Saving…' : 'Saved to your session' }}
                </p>
            </div>

            <button
                type="button"
                :title="isDark ? 'Light mode' : 'Dark mode'"
                :aria-label="isDark ? 'Light mode' : 'Dark mode'"
                :class="iconButtonClasses"
                @click="toggleDarkMode"
            >
                <Icon :icon="isDark ? icons.light : icons.dark" :size="null" class="h-4 w-4" />
            </button>
            <button type="button" title="Shuffle" aria-label="Shuffle" :class="iconButtonClasses" @click="settings = randomSettings(options)">
                <Icon :icon="icons.shuffle" :size="null" class="h-4 w-4" />
            </button>
            <button type="button" title="Reset" aria-label="Reset" :class="iconButtonClasses" @click="settings = { ...props.defaults }">
                <Icon :icon="icons.reset" :size="null" class="h-4 w-4" />
            </button>
        </div>

        <div class="space-y-5 p-4 lg:max-h-[calc(100vh-10rem)] lg:overflow-y-auto">
            <section class="space-y-2">
                <h3 :class="groupLabelClasses">Preset</h3>
                <div class="grid grid-cols-2 gap-2">
                    <button
                        v-for="option in options.presets"
                        :key="option.key"
                        type="button"
                        :class="[
                            'flex items-center gap-2 rounded-lg px-2.5 py-2 text-start text-xs font-medium ring-1 transition',
                            preset === option.key
                                ? 'bg-primary-50 text-primary-700 ring-primary-500 dark:bg-primary-500/10 dark:text-primary-300'
                                : 'text-gray-700 ring-gray-950/10 hover:bg-gray-50 dark:text-gray-200 dark:ring-white/10 dark:hover:bg-white/5',
                        ]"
                        @click="settings = { ...option.settings }"
                    >
                        <span class="flex -space-x-1">
                            <span
                                v-for="(swatch, index) in option.swatches"
                                :key="index"
                                class="h-3.5 w-3.5 rounded-full ring-2 ring-(--card)"
                                :style="{ background: swatch }"
                            />
                        </span>
                        {{ option.label }}
                    </button>
                </div>
            </section>

            <section class="space-y-2">
                <div class="flex items-baseline justify-between">
                    <h3 :class="groupLabelClasses">Accent</h3>
                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ label(options.primary, settings.primary) }}</span>
                </div>
                <div class="grid grid-cols-8 gap-2">
                    <button
                        v-for="option in options.primary"
                        :key="option.key"
                        type="button"
                        :title="option.label"
                        :aria-label="option.label"
                        :aria-pressed="settings.primary === option.key"
                        :class="swatchClasses(settings.primary === option.key)"
                        :style="{ background: option.palette['500'] }"
                        @click="update({ primary: option.key })"
                    />
                </div>
            </section>

            <section class="space-y-2">
                <div class="flex items-baseline justify-between">
                    <h3 :class="groupLabelClasses">Base</h3>
                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ label(options.gray, settings.gray) }}</span>
                </div>
                <div class="grid grid-cols-8 gap-2">
                    <button
                        v-for="option in options.gray"
                        :key="option.key"
                        type="button"
                        :title="option.label"
                        :aria-label="option.label"
                        :aria-pressed="settings.gray === option.key"
                        :class="swatchClasses(settings.gray === option.key)"
                        :style="{ background: option.palette['500'] }"
                        @click="update({ gray: option.key })"
                    />
                </div>
            </section>

            <section class="space-y-2">
                <div class="flex items-baseline justify-between">
                    <h3 :class="groupLabelClasses">Surface</h3>
                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ label(options.surfaces, settings.surface) }}</span>
                </div>
                <div class="grid grid-cols-5 gap-2">
                    <button
                        v-for="option in options.surfaces"
                        :key="option.key"
                        type="button"
                        :title="option.label"
                        :aria-label="option.label"
                        :aria-pressed="settings.surface === option.key"
                        :class="[
                            'flex h-9 overflow-hidden rounded-md ring-1 transition',
                            settings.surface === option.key
                                ? 'ring-2 ring-primary-500'
                                : 'ring-gray-950/10 hover:ring-gray-950/30 dark:ring-white/10 dark:hover:ring-white/30',
                        ]"
                        @click="update({ surface: option.key })"
                    >
                        <span
                            class="flex flex-1 items-center justify-center"
                            :style="{ background: (isDark ? option.dark : option.light)?.background ?? 'var(--gray-50)' }"
                        >
                            <span
                                class="h-4 w-4 rounded-sm shadow-sm"
                                :style="{ background: (isDark ? option.dark : option.light)?.card ?? 'var(--color-white)' }"
                            />
                        </span>
                    </button>
                </div>
            </section>

            <section class="space-y-2">
                <h3 :class="groupLabelClasses">Font</h3>
                <div class="grid grid-cols-2 gap-2">
                    <button
                        v-for="option in options.fonts"
                        :key="option.key"
                        type="button"
                        :aria-pressed="settings.font === option.key"
                        :class="choiceClasses(settings.font === option.key)"
                        @click="update({ font: option.key })"
                    >
                        <span :style="{ fontFamily: `'${option.family}', var(--font-sans)` }">{{ option.label }}</span>
                    </button>
                </div>
            </section>

            <section class="space-y-2">
                <h3 :class="groupLabelClasses">Radius</h3>
                <div class="grid grid-cols-6 gap-1.5">
                    <button
                        v-for="option in options.radii"
                        :key="option.key"
                        type="button"
                        :title="option.label"
                        :aria-label="option.label"
                        :aria-pressed="settings.radius === option.key"
                        :class="choiceClasses(settings.radius === option.key)"
                        @click="update({ radius: option.key })"
                    >
                        <span
                            class="mx-auto block h-4 w-4 border-s-2 border-t-2 border-current"
                            :style="{ borderTopLeftRadius: `min(${option.value}, 0.75rem)` }"
                        />
                    </button>
                </div>
            </section>

            <section class="space-y-2">
                <h3 :class="groupLabelClasses">Density</h3>
                <div class="grid grid-cols-3 gap-1.5">
                    <button
                        v-for="option in options.densities"
                        :key="option.key"
                        type="button"
                        :aria-pressed="settings.density === option.key"
                        :class="choiceClasses(settings.density === option.key)"
                        @click="update({ density: option.key })"
                    >
                        {{ option.label }}
                    </button>
                </div>
            </section>

            <section class="space-y-2">
                <h3 :class="groupLabelClasses">Panel code</h3>
                <div class="relative">
                    <pre
                        class="overflow-x-auto rounded-lg bg-gray-950 p-3 pe-10 font-mono text-[11px] leading-relaxed text-gray-100 dark:bg-black/40"
                    >{{ code }}</pre>
                    <button
                        type="button"
                        :title="isCopied ? 'Copied' : 'Copy'"
                        :aria-label="isCopied ? 'Copied' : 'Copy'"
                        class="absolute end-2 top-2 rounded-md p-1 text-gray-400 hover:bg-white/10 hover:text-white"
                        @click="copyCode"
                    >
                        <Icon :icon="isCopied ? icons.copied : icons.copy" :size="null" class="h-4 w-4" />
                    </button>
                </div>
            </section>
        </div>
    </aside>
</template>
