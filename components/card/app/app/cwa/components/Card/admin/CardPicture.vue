<script setup lang="ts">
import { useCwaResourceManagerTab } from '#imports'

const { exposeMeta } = useCwaResourceManagerTab({ name: 'Picture', order: 2 })

defineExpose(exposeMeta)
</script>

<template>
  <CwaUiManagerTab>
    <CwaUiImageAlt
      field="file"
      alt-field="alt"
      label="Picture"
    />
  </CwaUiManagerTab>
</template>
