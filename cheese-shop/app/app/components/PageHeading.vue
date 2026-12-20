<!-- The top of a page: its title on the shop's green wall, beside the page's picture. Without one, the cheese counter shows. -->
<template>
  <div
    class="c-page-heading"
    :data-size="size"
  >
    <div
      v-if="size === 'compact'"
      class="c-heading-picture"
    >
      <slot name="picture" />
    </div>
    <div class="c-container">
      <slot />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, provide } from 'vue'

// Large is for Home, which has its own picture behind this.
const { size = 'compact' } = defineProps<{ size?: 'compact' | 'large' }>()
// Headings in the page heading are h1.
provide('headingTag', computed(() => 'h1'))
</script>
