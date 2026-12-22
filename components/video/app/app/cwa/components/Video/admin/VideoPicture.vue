<script setup lang="ts">
import { useCwaResourceManagerTab } from '#imports'

const { exposeMeta } = useCwaResourceManagerTab({ name: 'Picture', order: 2 })

defineExpose(exposeMeta)
</script>

<template>
  <CwaUiManagerTab>
    <CwaUiFileUpload
      field="file"
      label="Picture"
      accept="image/*"
    />
  </CwaUiManagerTab>
</template>
