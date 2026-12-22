<script setup lang="ts">
import { useCwaResourceManagerTab } from '#imports'

const { exposeMeta } = useCwaResourceManagerTab({ name: 'Video', order: 1 })

defineExpose(exposeMeta)
</script>

<template>
  <CwaUiManagerTab>
    <CwaUiInput
      field="url"
      label="YouTube or Vimeo link"
      width="lg"
    />
    <CwaUiInput
      field="title"
      label="Title"
      width="lg"
    />
  </CwaUiManagerTab>
</template>
