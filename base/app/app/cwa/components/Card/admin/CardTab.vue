<script setup lang="ts">
import { useCwaResourceManagerTab } from '#imports'

const { exposeMeta } = useCwaResourceManagerTab({ name: 'Card' })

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
    <CwaUiImageAlt
      field="file"
      alt-field="alt"
      label="Picture"
    />
  </CwaUiManagerTab>
</template>
