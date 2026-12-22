<script setup lang="ts">
import { computed } from 'vue'
import { useCwaResourceManagerTab } from '#imports'

const { exposeMeta, resource } = useCwaResourceManagerTab({ name: 'Link', order: 2 })

// The label shows only with a link, so it's offered once there is one.
const hasLink = computed(() => !!(resource.value?.data?.route || resource.value?.data?.rawPath))

defineExpose(exposeMeta)
</script>

<template>
  <CwaUiManagerTab>
    <CwaUiLinkInput info="Pick a page on this site, or switch to URL and type one." />
    <CwaUiInput
      v-if="hasLink"
      field="linkLabel"
      label="Label"
      width="lg"
    />
  </CwaUiManagerTab>
</template>
