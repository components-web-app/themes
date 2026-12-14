<template>
  <div class="c-stack mt-8 border-t border-default pt-8">
    <CwaComponentGroup
      reference="primary"
      :location="iri"
    />
  </div>
</template>

<script setup lang="ts">
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig } from '#imports'

defineCwaConfig({ name: 'Nested Sub-Page' })

defineProps<IriProp>()
</script>
