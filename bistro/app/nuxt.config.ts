export default defineNuxtConfig({
  $meta: { name: 'bistro' },
  // Always light, so the visitor's colour mode isn't read.
  ui: { colorMode: false },
  app: { head: { htmlAttrs: { class: 'light' } } },
})
