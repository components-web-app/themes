<template>
  <LazyTipTapHtmlEditor
    v-if="$cwa.admin.isEditing"
    :model="resourceModel"
    :iri="iri"
    field="html"
    :disabled="disableEditor"
    data-placeholder="Add some text"
    :class="{ 'is-empty opacity-50 text-inherit': disableEditor && !html }"
    :hidden="!editorReady"
    :editor-classes="proseClass"
    @ready="editorReady = true"
  />
  <div
    v-if="!$cwa.admin.isEditing || !editorReady"
    ref="container"
    v-field-html="html"
    :class="proseClass"
  />
</template>

<script setup lang="ts">
import { computed, inject, ref, toRef } from 'vue'
import type { ObjectDirective } from 'vue'
import { sanitiseHtml } from '#cwa/directives/sanitise-html'
import { useCwa, useCwaHtmlContent, useHtmlField } from '#imports'

const props = withDefaults(defineProps<{ iri: string, proseClass?: string }>(), { proseClass: 'prose max-w-none' })
const $cwa = useCwa()
// A page template can provide this to change the HTML visitors see, e.g. to add ids to its headings.
const transformHtml = inject<(html?: string) => string>('transformHtml', html => html ?? '')
// Cleaned as v-cwa-html does, then transformed: v-cwa-html itself would take the ids out again.
const html = computed<string>(() => transformHtml(sanitiseHtml($cwa.resources.getResource(props.iri).value?.data?.html ?? '')))
const container = ref<null | HTMLElement>(null)
useCwaHtmlContent(container, html)
// v-html would replace the server's HTML when the page hydrates. `html` is already clean.
const vFieldHtml: ObjectDirective<HTMLElement, string> = {
  getSSRProps: ({ value }) => ({ innerHTML: value }),
  mounted(el, { value }) {
    if (el.innerHTML !== value) {
      el.innerHTML = value
    }
  },
  beforeUpdate(el, { value, oldValue }) {
    if (value !== oldValue) {
      el.innerHTML = value
    }
  },
}
const { resourceModel, disableEditor, editorReady } = useHtmlField(toRef(props, 'iri'))
</script>

<style>
.prose p.is-editor-empty:first-child::before,
div.is-empty::before {
  content: attr(data-placeholder);
  float: left;
  height: 0;
  pointer-events: none;
}
</style>
