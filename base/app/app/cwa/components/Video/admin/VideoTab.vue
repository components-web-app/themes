<script setup lang="ts">
import { useCwaResourceManagerTab } from '#imports'

const { exposeMeta } = useCwaResourceManagerTab({ name: 'Video' })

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
      field="url"
      label="YouTube or Vimeo link"
      width="lg"
    />
    <CwaUiFileUpload
      field="file"
      label="Picture"
      accept="image/*"
    />
  </CwaUiManagerTab>
</template>
