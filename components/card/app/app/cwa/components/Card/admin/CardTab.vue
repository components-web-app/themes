<script setup lang="ts">
import { useCwaResourceManagerTab } from '#imports'

const { exposeMeta } = useCwaResourceManagerTab({ name: 'Content', order: 1 })

defineExpose(exposeMeta)
</script>

<template>
  <CwaUiManagerTab>
    <CwaUiInput
      field="title"
      label="Title"
      width="lg"
    />
    <CwaUiInput
      field="text"
      label="Text"
      width="lg"
    />
  </CwaUiManagerTab>
</template>
