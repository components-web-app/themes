<!-- A cheese in a list: its photo, name, description and price are one link. -->
<template>
  <article class="c-product-card">
    <CwaLink
      :to="link"
      class="c-product-link"
    >
      <div class="c-product-photo">
        <CollectionImage
          v-if="product.photo"
          :iri="product.photo"
          sizes="(max-width: 640px) 100vw, 560px"
          class="absolute inset-0"
        />
      </div>
      <div class="c-product-body">
        <div class="c-product-top">
          <component
            :is="tag"
            class="c-card-title"
          >
            {{ product.title }}
          </component>
          <ProductPrice
            v-if="product.sign"
            :iri="product.sign"
          />
        </div>
        <p
          v-if="product.description"
          class="line-clamp-2 text-muted"
        >
          {{ product.description }}
        </p>
        <p
          v-if="!product.routePath"
          class="text-warning"
        >
          Draft
        </p>
      </div>
    </CwaLink>
  </article>
</template>

<script setup lang="ts">
import { inject, toRef } from 'vue'
import type { Ref } from 'vue'

// eslint-disable-next-line @typescript-eslint/no-explicit-any -- any page data
defineProps<{ product: any, link?: string }>()
// The level a Section or page heading sets: h2 unless one says otherwise.
const tag = toRef(inject<Ref<string> | string>('headingTag', 'h2'))
</script>
