import { defineConfig } from 'vitest/config'
import { fileURLToPath } from 'node:url'

export default defineConfig({
  resolve: {
    alias: { '@': fileURLToPath(new URL('./resources/js', import.meta.url)) },
  },
  test: {
    include: ['resources/js/**/__tests__/**/*.test.ts'],
    environment: 'node',
  },
})
