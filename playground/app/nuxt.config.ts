export default defineNuxtConfig({
  $meta: { name: 'playground' },
  // Always dark, so the visitor's colour mode isn't read.
  ui: { colorMode: false },
  // Optical sizes: headings are narrower than body text.
  fonts: { families: [{ name: 'DM Sans', provider: 'google', providerOptions: { google: { experimental: { variableAxis: { opsz: [['9', '40']] } } } } }] },
  app: { head: { htmlAttrs: { class: 'dark' } } },
})
