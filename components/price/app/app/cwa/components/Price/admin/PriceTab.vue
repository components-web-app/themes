<script setup lang="ts">
import { useCwaResourceManagerTab } from '#imports'

const { exposeMeta } = useCwaResourceManagerTab({ name: 'Content' })

defineExpose(exposeMeta)
</script>

<template>
  <CwaUiManagerTab>
    <CwaUiInput
      field="name"
      label="Name"
      width="lg"
    />
    <CwaUiInput
      field="price"
      label="Price"
      width="sm"
    />
    <CwaUiInput
      field="note"
      label="Note"
      width="lg"
    />
  </CwaUiManagerTab>
</template>
