<template>
  <figure class="c-quote">
    <blockquote>
      “<InlineText
        :iri="iri"
        field="text"
        label="Quote"
        placeholder="Add a quote"
      />”
    </blockquote>
    <figcaption
      v-if="resource?.data?.name || $cwa.admin.isEditing"
      class="text-muted"
    >
      <InlineText
        :iri="iri"
        field="name"
        label="Name"
        placeholder="Add a name"
      />
    </figcaption>
  </figure>
</template>

<script setup lang="ts">
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaComponent } from '#imports'

defineCwaConfig({
  name: 'Quote',
  description: 'Something a customer said, and their name.',
  icon: 'lucide:quote',
  group: 'Text',
})

const props = defineProps<IriProp>()
const { resource, exposeMeta, $cwa } = useCwaComponent(props)
defineExpose(exposeMeta)
</script>
