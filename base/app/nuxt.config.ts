// The simple version of every layout, page template and component. A theme's file with the same name replaces one, and the site's replaces both.
const isEditor = (id: string) => id.endsWith('components/TipTapHtmlEditor.vue')

export default defineNuxtConfig({
  $meta: { name: 'base' },
  cwa: {
    pageData: {
      BlogArticleData: {
        name: 'Blog Articles',
        properties: {
          image: 'Hero Image',
          htmlContent: 'Article Body',
        },
      },
      NestedPageData: {
        name: 'Nested Topics',
        properties: {
          introContent: 'Introduction Content',
        },
      },
    },
  },
  // Pre-bundled, or the dev server reloads the page the first time someone edits text.
  vite: { optimizeDeps: { include: ['@tiptap/extension-collaboration', '@tiptap/extension-link', '@tiptap/y-tiptap', 'yjs'] } },
  hooks: {
    // Visitors never load the editor: no prefetch hint on their pages (cwa-nuxt-module#332), and the template's nuxt.config.ts leaves `adminOnly` chunks out of the service worker.
    'build:manifest': (manifest) => {
      for (const [id, chunk] of Object.entries(manifest)) {
        if (isEditor(id)) Object.assign(chunk, { adminOnly: true })
        chunk.dynamicImports = chunk.dynamicImports?.filter(id => !isEditor(id))
      }
    },
  },
})
