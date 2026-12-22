<script setup lang="ts">
import { useCwaResourceManagerTab } from '#imports'

const { exposeMeta } = useCwaResourceManagerTab({ name: 'Picture' })

defineExpose(exposeMeta)
</script>

<template>
  <CwaUiManagerTab>
    <CwaUiImageAlt
      field="file"
      alt-field="alt"
      label="Image"
    />
  </CwaUiManagerTab>
</template>
