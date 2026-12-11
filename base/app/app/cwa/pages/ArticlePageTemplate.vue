<template>
  <div>
    <PageHeading>
      <h1
        class="c-title"
        data-cwa-page-field="title"
      >
        {{ article?.title }}
      </h1>
      <p class="c-intro">
        <NuxtTime
          v-if="article"
          :datetime="article.createdAt"
          locale="en-GB"
          date-style="long"
          time-zone="UTC"
        />
      </p>
    </PageHeading>
    <div class="c-container c-content">
      <div class="c-article-image">
        <CwaComponentGroup
          reference="image"
          :location="iri"
        />
      </div>
      <div class="c-article grid gap-x-20 gap-y-12 lg:grid-cols-[1fr_230px]">
        <div class="c-stack min-w-0">
          <CwaComponentGroup
            reference="primary"
            :location="iri"
          />
        </div>
        <nav
          v-if="headings.length > 1"
          aria-label="In this article"
        >
          <p class="mb-1 text-[15px] text-muted">
            In this article
          </p>
          <a
            v-for="heading of headings"
            :key="heading.id"
            :href="`#${heading.id}`"
            class="flex min-h-11 items-center hover:text-primary"
          >{{ heading.text }}</a>
        </nav>
      </div>
    </div>
    <div class="c-related">
      <div class="c-container">
        <CwaComponentGroup
          reference="related"
          :location="iri"
        />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, provide } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { sanitiseHtml } from '#cwa/directives/sanitise-html'
import { addHeadingIds, defineCwaConfig, listHeadings, useCwa } from '#imports'

defineCwaConfig({ name: 'Article' })

defineProps<IriProp>()
const $cwa = useCwa()
const article = computed(() => $cwa.resources.pageData?.value?.data)
const headings = computed(() => {
  const published = article.value?.htmlContent
  if (!published) {
    return []
  }
  // Outside edit mode an admin sees the live text too, not its draft.
  const shown = ($cwa.admin.isEditing && $cwa.resources.findDraftComponentIri(published).value) || published
  // Cleaned as HtmlField does, so both give a heading the same id.
  return listHeadings(sanitiseHtml($cwa.resources.getResource(shown).value?.data?.html ?? '')).filter(heading => heading.text)
})
provide('transformHtml', addHeadingIds)
</script>
