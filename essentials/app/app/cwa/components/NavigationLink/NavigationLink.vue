<template>
  <CwaLink
    :to="resource?.data?.url"
    class="c-nav-link"
    :data-active="isActive || undefined"
  >
    {{ resource?.data?.label || 'No Link Label' }}
  </CwaLink>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { useCwaComponent, defineCwaConfig, useRoute } from '#imports'

defineCwaConfig({
  name: 'Link',
  description: 'A link to another page or website.',
  icon: 'link',
  group: 'Navigation',
})

const props = defineProps<IriProp>()
const { resource, exposeMeta } = useCwaComponent(props)
const route = useRoute()
// /blog is also active on /blog/an-article; / only on itself.
const isActive = computed(() => {
  const url = resource.value?.data?.url
  return url === route.path || (!!url && url !== '/' && route.path.startsWith(`${url}/`))
})
defineExpose(exposeMeta)
</script>
