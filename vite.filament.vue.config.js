import vue from '@vitejs/plugin-vue'
import { defineConfig } from 'vite'
import filamentComponents from './vendor/filament/inertia/resources/js/vite/filament-components.js'

// Builds only the demo's own Vue components (resources/js/filament/*.vue) into public/filament/components/vue,
// against the Vue, Inertia and Filament of Filament's prebuilt bundle.
export default defineConfig({
    plugins: [vue(), filamentComponents({ framework: 'vue' })],
})
