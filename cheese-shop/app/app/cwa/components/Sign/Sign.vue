<template>
  <p class="c-sign">
    <InlineText
      :iri="iri"
      field="text"
      label="Sign"
      placeholder="Type the sign"
    />
  </p>
</template>

<script setup lang="ts">
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaComponent } from '#imports'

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
const { exposeMeta } = useCwaComponent(props)
defineExpose(exposeMeta)
</script>
