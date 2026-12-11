<!-- A cheese's page (ProductData): its photo beside its name, description and sign. -->
<template>
  <div class="c-container c-product">
    <div class="min-w-0">
      <CwaComponentGroup
        reference="photo"
        :location="iri"
        :allowed-components="[CwaComponentNames.Image]"
        :max-components="1"
      />
    </div>
    <div class="c-product-info">
      <NuxtLink
        to="/cheeses"
        class="inline-flex min-h-11 items-center gap-2 text-muted hover:text-primary"
      >
        <UIcon name="i-lucide-arrow-left" />
        All cheeses
      </NuxtLink>
      <h1
        class="c-title"
        data-cwa-page-field="title"
      >
        {{ product?.title }}
      </h1>
      <p
        v-if="product?.description || $cwa.admin.isEditing"
        class="c-intro"
        data-cwa-page-field="description"
      >
        {{ product?.description }}
      </p>
      <CwaComponentGroup
        reference="signs"
        :location="iri"
        :allowed-components="[CwaComponentNames.Sign]"
        :max-components="1"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { CwaComponentNames, defineCwaConfig, useCwa } from '#imports'

defineCwaConfig({ name: 'Product page' })

defineProps<IriProp>()
const $cwa = useCwa()
const product = computed(() => $cwa.resources.pageData?.value?.data)
</script>
