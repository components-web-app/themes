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
import { provideHeadingTag } from '#imports'

const { size = 'compact' } = defineProps<{ size?: 'compact' | 'large' }>()
provideHeadingTag(() => 'h1')
</script>
