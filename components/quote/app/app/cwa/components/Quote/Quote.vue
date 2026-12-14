<template>
  <figure class="c-quote">
    <blockquote>
      “<CwaUiInlineText
        :model="models.text"
        label="Quote"
        placeholder="Add a quote"
      >
        {{ resource?.data?.text }}
      </CwaUiInlineText>”
    </blockquote>
    <figcaption
      v-if="resource?.data?.name || $cwa.admin.isEditing"
      class="text-muted"
    >
      <CwaUiInlineText
        :model="models.name"
        label="Name"
        placeholder="Add a name"
      >
        {{ resource?.data?.name }}
      </CwaUiInlineText>
    </figcaption>
  </figure>
</template>

<script setup lang="ts">
import { toRef } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaComponent, useCwaResourceModel } from '#imports'

defineCwaConfig({
  name: 'Quote',
  description: 'Something a customer said, and their name.',
  icon: 'lucide:quote',
  group: 'Text',
})

const props = defineProps<IriProp>()
const { resource, exposeMeta, $cwa } = useCwaComponent(props)
const iri = toRef(props, 'iri')
// The editor while editing, else the text: CwaUiInlineText shows the slot to visitors.
const models = {
  text: useCwaResourceModel<string>(iri, 'text'),
  name: useCwaResourceModel<string>(iri, 'name'),
}
defineExpose(exposeMeta)
</script>
