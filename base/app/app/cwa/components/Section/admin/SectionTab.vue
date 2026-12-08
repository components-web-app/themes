<script setup lang="ts">
import { useCwaResourceManagerTab } from '#imports'

const { exposeMeta } = useCwaResourceManagerTab({ name: 'Section' })

defineExpose(exposeMeta)
</script>

<template>
  <CwaUiManagerTab>
    <CwaUiInput
      field="title"
      label="Heading"
      width="lg"
    />
    <CwaUiInput
      field="linkLabel"
      label="Link label"
      width="lg"
    />
  </CwaUiManagerTab>
</template>
