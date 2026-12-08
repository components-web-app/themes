<template>
  <CwaLink
    :to="resource?.data?.url"
    class="c-button"
    data-inline
  >
    {{ resource?.data?.label || 'No Link Label' }}
  </CwaLink>
</template>

<script setup lang="ts">
import type { IriProp } from '#cwa/composables/cwa-resource'
import { useCwaComponent, defineCwaConfig } from '#imports'

defineCwaConfig({
  name: 'Button',
  styles: {
    outline: { label: 'Outline', classes: 'c-button-outline' },
  },
})

const props = defineProps<IriProp>()
const { resource, exposeMeta } = useCwaComponent(props)
defineExpose(exposeMeta)
</script>
