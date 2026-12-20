<!-- The words on a cheese's price sign. -->
<template>
  <p
    v-if="text"
    class="c-product-price"
  >
    {{ text }}
  </p>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useCwa } from '#imports'

const props = defineProps<{ iri: string }>()
const $cwa = useCwa()

await $cwa.fetchResource({ path: props.iri })

const text = computed(() => $cwa.resources.getResource(props.iri).value?.data?.text)
</script>
