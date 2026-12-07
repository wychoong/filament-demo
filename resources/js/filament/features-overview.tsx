import { Icon, useNodeProps } from '@filament/react'
import { Link } from '@inertiajs/react'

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

/**
 * The welcome page's features overview (`App\Filament\Widgets\FeaturesOverview`), for React panels. The Vue version
 * is `features-overview.vue`; both render the same markup and Tailwind classes.
 */
export default function FeaturesOverview() {
    const { viewData } = useNodeProps<{ viewData: ViewData }>()

    return (
        <div className="mt-6 space-y-6">
            <div className="flex items-center gap-4">
                <div className="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-primary-500 to-primary-600 shadow-lg shadow-primary-500/20 dark:shadow-primary-500/10">
                    <Icon icon={viewData.headingIcon} size={null} className="h-6 w-6 text-white" />
                </div>
                <div>
                    <h2 className="text-lg font-medium tracking-tight text-gray-950 dark:text-white">Features Overview</h2>
                    <p className="text-sm text-gray-500 dark:text-gray-400">
                        Click any feature to see it in action across the demo
                    </p>
                </div>
                <div className="ms-auto hidden items-center gap-1.5 rounded-full bg-primary-50 px-3 py-1 dark:bg-primary-500/10 sm:flex">
                    <div className="h-1.5 w-1.5 animate-pulse rounded-full bg-primary-500"></div>
                    <span className="text-xs font-semibold text-primary-700 dark:text-primary-400">
                        {viewData.featuresCount} features
                    </span>
                </div>
            </div>

            <div className="columns-1 gap-6 space-y-6 md:columns-2 xl:columns-3">
                {viewData.categories.map((category) => (
                    <div
                        key={category.name}
                        className="break-inside-avoid overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10"
                    >
                        <div className={`h-1 bg-gradient-to-r ${category.classes.gradient}`}></div>

                        <div className="flex items-center gap-3 px-5 pt-4 pb-3">
                            <div
                                className={`flex h-10 w-10 shrink-0 items-center justify-center rounded-lg ring-1 ${category.classes.bg} ${category.classes.ring}`}
                            >
                                <Icon icon={category.icon} size={null} className={`h-5 w-5 ${category.classes.text}`} />
                            </div>
                            <div className="min-w-0">
                                <h3 className="text-sm font-semibold text-gray-950 dark:text-white">{category.name}</h3>
                                <p className="text-xs text-gray-500 dark:text-gray-400">{category.featuresLabel}</p>
                            </div>
                        </div>

                        <div className="mx-5 border-t border-gray-100 dark:border-white/5"></div>

                        <div className="p-2">
                            {category.features.map((feature) => (
                                <Link
                                    key={feature.name}
                                    href={feature.url}
                                    className="group flex items-center gap-3 rounded-lg px-3 py-2.5 transition-all duration-150 hover:bg-gray-50 dark:hover:bg-white/5"
                                >
                                    <div
                                        className={`flex h-1.5 w-1.5 shrink-0 rounded-full ${category.classes.dot} opacity-40 transition-opacity group-hover:opacity-100`}
                                    ></div>

                                    <div className="min-w-0 flex-1">
                                        <div className="flex items-center gap-2">
                                            <p className="truncate text-sm font-medium text-gray-700 transition-colors group-hover:text-gray-950 dark:text-gray-300 dark:group-hover:text-white">
                                                {feature.name}
                                            </p>
                                            <span className="shrink-0 rounded-md bg-gray-100 px-1.5 py-0.5 text-[10px] leading-tight font-medium text-gray-500 transition-colors group-hover:bg-gray-200/70 group-hover:text-gray-600 dark:bg-white/5 dark:text-gray-500 dark:group-hover:bg-white/10 dark:group-hover:text-gray-400">
                                                {feature.resource}
                                            </span>
                                        </div>
                                        <p className="mt-0.5 text-xs leading-relaxed text-gray-400 dark:text-gray-500">
                                            {feature.description}
                                        </p>
                                    </div>

                                    <Icon
                                        icon={viewData.linkIcon}
                                        size={null}
                                        className="h-4 w-4 shrink-0 text-gray-300 opacity-0 transition-all duration-150 group-hover:translate-x-0.5 group-hover:opacity-100 rtl:-scale-x-100 rtl:group-hover:-translate-x-0.5 dark:text-gray-600"
                                    />
                                </Link>
                            ))}
                        </div>
                    </div>
                ))}
            </div>
        </div>
    )
}
