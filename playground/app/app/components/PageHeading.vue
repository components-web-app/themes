<template>
  <div
    class="c-page-heading relative"
    :data-size="size"
  >
    <PlaygroundWave
      class="absolute inset-x-0 bottom-0"
      :class="size === 'large' ? 'h-150' : 'h-110'"
    />
    <div class="c-container relative">
      <slot />
    </div>
  </div>
</template>

<script setup lang="ts">
import { provideHeadingTag } from '#imports'

const { size = 'compact' } = defineProps<{ size?: 'compact' | 'large' }>()
provideHeadingTag(() => 'h1')
</script>
