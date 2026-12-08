<template>
  <aside class="c-callout">
    <HtmlField :iri="iri" />
  </aside>
</template>

<script setup lang="ts">
import { toRef } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { useCwaResource, defineCwaConfig } from '#imports'

defineCwaConfig({ name: 'Callout' })

const props = defineProps<IriProp>()
const { exposeMeta } = useCwaResource(toRef(props, 'iri'), { name: 'Callout' })
defineExpose(exposeMeta)
</script>
