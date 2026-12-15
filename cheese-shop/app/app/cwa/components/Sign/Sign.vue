<template>
  <p class="c-sign">
    <CwaUiInlineText
      :model="models.text"
      label="Sign"
      placeholder="Type the sign"
    >
      {{ resource?.data?.text }}
    </CwaUiInlineText>
  </p>
</template>

<script setup lang="ts">
import { toRef } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaComponent, useCwaResourceModel } from '#imports'

defineCwaConfig({
  name: 'Sign',
  description: 'A few words on a shop sign.',
  icon: 'lucide:signpost',
  group: 'Text',
  defaultData: { text: 'Cheese, cut to order' },
  styles: {
    chalk: { label: 'Chalkboard', classes: 'c-sign-chalk' },
    ticket: { label: 'Price ticket', classes: 'c-sign-ticket' },
  },
})

const props = defineProps<IriProp>()
const { resource, exposeMeta } = useCwaComponent(props)
const iri = toRef(props, 'iri')
// The editor while editing, else the text: CwaUiInlineText shows the slot to visitors.
const models = {
  text: useCwaResourceModel<string>(iri, 'text'),
}
defineExpose(exposeMeta)
</script>
