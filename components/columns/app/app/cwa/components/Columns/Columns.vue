<template>
  <div class="grid gap-x-14 gap-y-8 md:grid-cols-2">
    <div class="c-stack">
      <CwaComponentGroup
        reference="left"
        :location="iri"
      />
    </div>
    <div class="c-stack">
      <CwaComponentGroup
        reference="right"
        :location="iri"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import type { IriProp } from '#cwa/composables/cwa-resource'
import { useCwaComponent, defineCwaConfig } from '#imports'

defineCwaConfig({
  name: 'Columns',
  description: 'Two columns, each holding any components.',
  icon: 'columns',
  group: 'Structure',
  styles: {
    middle: { label: 'Centre vertically', classes: 'items-center' },
  },
})

const props = defineProps<IriProp>()
const { exposeMeta } = useCwaComponent(props)
defineExpose(exposeMeta)
</script>
