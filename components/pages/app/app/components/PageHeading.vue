<!-- The title area at the top of a page. -->
<template>
  <div
    class="c-page-heading"
    :data-size="size"
  >
    <div class="c-container">
      <slot />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, provide } from 'vue'

const { size = 'compact' } = defineProps<{ size?: 'compact' | 'large' }>()
// Headings in the page heading are h1.
provide('headingTag', computed(() => 'h1'))
</script>
