<template>
  <LazyTipTapHtmlEditor
    v-if="$cwa.admin.isEditing"
    v-bind="$attrs"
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
    v-cwa-html="html"
    :class="proseClass"
  />
</template>

<script setup lang="ts">
import { computed, inject, ref, toRef } from 'vue'
import { useCwa, useCwaHtmlContent, useHtmlField } from '#imports'

// Anything else, such as config, no-menu, extensions or to-stored-html, goes to the editor.
defineOptions({ inheritAttrs: false })
const props = withDefaults(defineProps<{ iri: string, proseClass?: string }>(), { proseClass: 'prose max-w-none' })
const $cwa = useCwa()
// A page template can provide this to change the HTML visitors see, e.g. to add ids to its headings.
const transformHtml = inject<(html?: string) => string>('transformHtml', html => html ?? '')
const html = computed<string>(() => transformHtml($cwa.resources.getResource(props.iri).value?.data?.html))
const container = ref<null | HTMLElement>(null)
const { vCwaHtml } = useCwaHtmlContent(container, html)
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
