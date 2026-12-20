<!-- Every cheese in the collection. Point its source at the cheeses. -->
<template>
  <div>
    <CollectionStatus
      :items="collectionItems"
      empty="No cheeses yet."
    />
    <div class="c-products">
      <ProductCard
        v-for="product of collectionItems"
        :key="product['@id']"
        :product="product"
        :link="resolveResourceLink(product, 'routePath')"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaComponent, withCollection } from '#imports'

defineCwaConfig({ name: 'Cheeses' })

const props = defineProps<IriProp>()
const { exposeMeta, collectionItems, resolveResourceLink } = useCwaComponent(props, [withCollection()])
defineExpose(exposeMeta)
</script>
