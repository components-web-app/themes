<template>
  <article>
    <CwaHtmlField
      :iri="iri"
      prose-class="prose max-w-none"
    />
  </article>
</template>

<script setup lang="ts">
import type { IriProp } from '#cwa/composables/cwa-resource'
import { useCwaComponent, defineCwaConfig } from '#imports'

defineCwaConfig({
  name: 'Body Text',
  description: 'Text with headings, lists and links.',
  icon: 'rich-text',
  group: 'Text',
  allowMultiple: true,
  styles: {
    panel: { label: 'Panel', classes: 'c-panel' },
  },
})

const props = defineProps<IriProp>()
const { exposeMeta } = useCwaComponent(props)
defineExpose(exposeMeta)
</script>
