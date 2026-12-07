import { defineConfig } from 'vite'
import filamentComponents from './vendor/filament/inertia/resources/js/vite/filament-components.js'

// Builds only the demo's own React components (resources/js/filament/*.tsx) into public/filament/components/react,
// against the React, Inertia and Filament of Filament's prebuilt bundle.
export default defineConfig({
    plugins: [filamentComponents({ framework: 'react' })],
})
