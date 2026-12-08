<template>
  <img
    v-if="contentUrl"
    :src="contentUrl"
    :srcset="srcset"
    :sizes="sizes"
    alt=""
    loading="lazy"
    class="size-full object-cover"
  >
</template>

<script setup lang="ts">
import { useCwa, useCwaFileField } from '#imports'

const props = withDefaults(defineProps<{ iri: string, sizes?: string }>(), { sizes: '(max-width: 670px) 100vw, 360px' })
const $cwa = useCwa()

await $cwa.fetchResource({
  path: props.iri,
})

const { contentUrl, srcset } = useCwaFileField(props, { imagineFilterName: 'thumbnail' })
</script>
