<!-- Three cheeses. On a cheese's page they're the ones after it, so each page shows different ones. -->
<template>
  <div>
    <CollectionStatus
      :items="others"
      empty="No other cheeses yet."
    />
    <div class="c-products">
      <ProductCard
        v-for="product of others"
        :key="product['@id']"
        :product="product"
        :link="resolveResourceLink(product, 'routePath')"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaComponent, useRoute, withCollection } from '#imports'

defineCwaConfig({ name: 'Three cheeses' })

const props = defineProps<IriProp>()
const route = useRoute()
const { exposeMeta, collectionItems, resolveResourceLink } = useCwaComponent(props, [withCollection()])
const others = computed(() => {
  const all = collectionItems.value
  // -1 when this page isn't a cheese's, which starts the list at the first one.
  const current = all?.findIndex(product => product.routePath === route.path) ?? -1
  return all && [...all.slice(current + 1), ...all.slice(0, Math.max(current, 0))].slice(0, 3)
})
defineExpose(exposeMeta)
</script>
