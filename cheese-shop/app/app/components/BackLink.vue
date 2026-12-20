<!-- Up to the page this one is under, e.g. /blog from /blog/an-article. Hidden on a page with nothing above it. -->
<template>
  <NuxtLink
    v-if="parent"
    :to="parent"
    class="c-back"
  >
    <UIcon name="i-lucide-arrow-left" />
    <slot />
  </NuxtLink>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from '#imports'

const route = useRoute()
const parent = computed(() => route.path.split('/').slice(0, -1).join('/'))
</script>
