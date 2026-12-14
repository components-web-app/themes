<template>
  <div>
    <CollectionStatus
      :items="latest"
      :empty="collectionItems?.length ? 'No other articles yet.' : undefined"
    />
    <div class="c-posts">
      <CollectionItem
        v-for="post of latest"
        :key="post['@id']"
        :post="post"
        :link="resolveResourceLink(post, 'routePath')"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaComponent, useRoute, withCollection } from '#imports'

defineCwaConfig({ name: 'Latest' })

const props = defineProps<IriProp>()
const route = useRoute()
const { exposeMeta, collectionItems, resolveResourceLink } = useCwaComponent(props, [withCollection()])
// The newest three, leaving out the page being viewed.
const latest = computed(() => collectionItems.value?.filter(post => post.routePath !== route.path).slice(0, 3))
defineExpose(exposeMeta)
</script>
