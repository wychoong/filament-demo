<script setup lang="ts">
/**
 * The welcome page's features overview (`App\Filament\Widgets\FeaturesOverview`), for Vue panels. The React version
 * is `features-overview.tsx`; both render the same markup and Tailwind classes.
 */
import { Icon, useNodeProps } from '@filament/vue'
import { Link } from '@inertiajs/vue3'

type Feature = { name: string; description: string; url: string; resource: string }

type Category = {
    name: string
    icon: string | null
    classes: { gradient: string; bg: string; text: string; ring: string; dot: string }
    featuresLabel: string
    features: Feature[]
}

type ViewData = {
    categories: Category[]
    featuresCount: number
    headingIcon: string | null
    linkIcon: string | null
}

const props = useNodeProps<{ viewData: ViewData }>()
</script>

<template>
    <div class="mt-6 space-y-6">
        <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-primary-500 to-primary-600 shadow-lg shadow-primary-500/20 dark:shadow-primary-500/10">
                <Icon :icon="props.viewData.headingIcon" :size="null" class="h-6 w-6 text-white" />
            </div>
            <div>
                <h2 class="text-lg font-medium tracking-tight text-gray-950 dark:text-white">Features Overview</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Click any feature to see it in action across the demo</p>
            </div>
            <div class="ms-auto hidden items-center gap-1.5 rounded-full bg-primary-50 px-3 py-1 dark:bg-primary-500/10 sm:flex">
                <div class="h-1.5 w-1.5 animate-pulse rounded-full bg-primary-500"></div>
                <span class="text-xs font-semibold text-primary-700 dark:text-primary-400">
                    {{ props.viewData.featuresCount }} features
                </span>
            </div>
        </div>

        <div class="columns-1 gap-6 space-y-6 md:columns-2 xl:columns-3">
            <div
                v-for="category in props.viewData.categories"
                :key="category.name"
                class="break-inside-avoid overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10"
            >
                <div :class="['h-1 bg-gradient-to-r', category.classes.gradient]"></div>

                <div class="flex items-center gap-3 px-5 pt-4 pb-3">
                    <div :class="['flex h-10 w-10 shrink-0 items-center justify-center rounded-lg ring-1', category.classes.bg, category.classes.ring]">
                        <Icon :icon="category.icon" :size="null" :class="['h-5 w-5', category.classes.text]" />
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-semibold text-gray-950 dark:text-white">{{ category.name }}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ category.featuresLabel }}</p>
                    </div>
                </div>

                <div class="mx-5 border-t border-gray-100 dark:border-white/5"></div>

                <div class="p-2">
                    <Link
                        v-for="feature in category.features"
                        :key="feature.name"
                        :href="feature.url"
                        class="group flex items-center gap-3 rounded-lg px-3 py-2.5 transition-all duration-150 hover:bg-gray-50 dark:hover:bg-white/5"
                    >
                        <div :class="['flex h-1.5 w-1.5 shrink-0 rounded-full opacity-40 transition-opacity group-hover:opacity-100', category.classes.dot]"></div>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <p class="truncate text-sm font-medium text-gray-700 transition-colors group-hover:text-gray-950 dark:text-gray-300 dark:group-hover:text-white">
                                    {{ feature.name }}
                                </p>
                                <span class="shrink-0 rounded-md bg-gray-100 px-1.5 py-0.5 text-[10px] leading-tight font-medium text-gray-500 transition-colors group-hover:bg-gray-200/70 group-hover:text-gray-600 dark:bg-white/5 dark:text-gray-500 dark:group-hover:bg-white/10 dark:group-hover:text-gray-400">
                                    {{ feature.resource }}
                                </span>
                            </div>
                            <p class="mt-0.5 text-xs leading-relaxed text-gray-400 dark:text-gray-500">{{ feature.description }}</p>
                        </div>

                        <Icon
                            :icon="props.viewData.linkIcon"
                            :size="null"
                            class="h-4 w-4 shrink-0 text-gray-300 opacity-0 transition-all duration-150 group-hover:translate-x-0.5 group-hover:opacity-100 rtl:-scale-x-100 rtl:group-hover:-translate-x-0.5 dark:text-gray-600"
                        />
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
