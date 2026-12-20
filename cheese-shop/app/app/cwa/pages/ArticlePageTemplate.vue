<template>
  <div>
    <PageHeading>
      <template #picture>
        <CwaComponentGroup
          reference="image"
          :location="iri"
        />
      </template>
      <BackLink>All articles</BackLink>
      <h1
        class="c-title"
        data-cwa-page-field="title"
      >
        {{ article?.title }}
      </h1>
      <p
        v-if="article?.metaDescription || $cwa.admin.isEditing"
        class="c-intro"
        data-cwa-page-field="metaDescription"
      >
        {{ article?.metaDescription || 'Add a summary' }}
      </p>
      <p class="c-byline">
        <NuxtTime
          v-if="article"
          :datetime="article.createdAt"
          locale="en-GB"
          date-style="long"
          time-zone="UTC"
        />
        <span v-if="minutes">{{ minutes }} min read</span>
      </p>
    </PageHeading>
    <div class="c-container c-content">
      <div class="c-article">
        <nav
          v-if="headings.length > 1"
          class="c-contents"
          aria-label="In this article"
        >
          <p>In this article</p>
          <a
            v-for="heading of headings"
            :key="heading.id"
            :href="`#${heading.id}`"
          >{{ heading.text }}</a>
        </nav>
        <div class="c-article-body c-stack">
          <CwaComponentGroup
            reference="primary"
            :location="iri"
          />
        </div>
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
import { addHeadingIds, defineCwaConfig, listHeadings, useCwa } from '#imports'

defineCwaConfig({ name: 'Article' })

defineProps<IriProp>()
const $cwa = useCwa()
const article = computed(() => $cwa.resources.pageData?.value?.data)
const html = computed<string | undefined>(() => {
  const published = article.value?.htmlContent
  if (!published) {
    return
  }
  // Outside edit mode an admin sees the live text too, not its draft.
  const shown = ($cwa.admin.isEditing && $cwa.resources.findDraftComponentIri(published).value) || published
  return $cwa.resources.getResource(shown).value?.data?.html
})
const headings = computed(() => listHeadings(html.value).filter(heading => heading.text))
// At 200 words a minute.
const minutes = computed(() => html.value && Math.ceil(html.value.replace(/<[^>]*>/g, ' ').trim().split(/\s+/).length / 200))
provide('transformHtml', addHeadingIds)
</script>
