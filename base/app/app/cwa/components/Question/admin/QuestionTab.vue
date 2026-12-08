<script setup lang="ts">
import { useCwaResourceManagerTab } from '#imports'

const { exposeMeta } = useCwaResourceManagerTab({ name: 'Question' })

defineExpose(exposeMeta)
</script>

<template>
  <CwaUiManagerTab>
    <CwaUiInput
      field="question"
      label="Question"
      width="lg"
    />
    <CwaUiInlineHandoff
      field="html"
      label="Answer"
    />
  </CwaUiManagerTab>
</template>
