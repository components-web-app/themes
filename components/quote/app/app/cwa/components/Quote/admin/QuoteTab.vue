<script setup lang="ts">
import { useCwaResourceManagerTab } from '#imports'

const { exposeMeta } = useCwaResourceManagerTab({ name: 'Content' })

defineExpose(exposeMeta)
</script>

<template>
  <CwaUiManagerTab>
    <CwaUiInput
      field="text"
      label="Quote"
      width="lg"
    />
    <CwaUiInput
      field="name"
      label="Name"
      width="lg"
    />
  </CwaUiManagerTab>
</template>
