<!-- A cheese's page (ProductData): its name and price beside its photo, then what there is to know about it. -->
<template>
  <div>
    <PageHeading class="c-product-heading">
      <template #picture>
        <CwaComponentGroup
          reference="photo"
          :location="iri"
          :allowed-components="[CwaComponentNames.Image]"
          :max-components="1"
        />
      </template>
      <BackLink>All cheeses</BackLink>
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
        {{ product?.description || 'Add a description' }}
      </p>
      <CwaComponentGroup
        reference="signs"
        :location="iri"
        :allowed-components="[CwaComponentNames.Sign]"
        :max-components="1"
      />
    </PageHeading>
    <div class="c-container c-content c-stack">
      <div
        v-if="product?.about || facts.length"
        class="c-product-about"
      >
        <div class="min-w-0">
          <CwaComponentGroup
            reference="about"
            :location="iri"
            :allowed-components="[CwaComponentNames.HtmlContent]"
            :max-components="1"
          />
        </div>
        <dl
          v-if="facts.length"
          class="c-facts"
        >
          <div
            v-for="fact of facts"
            :key="fact.field"
            :data-cwa-page-field="fact.field"
          >
            <dt>{{ fact.label }}</dt>
            <dd>{{ fact.value || 'Not set' }}</dd>
          </div>
        </dl>
      </div>
      <CwaComponentGroup
        reference="primary"
        :location="iri"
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
// Visitors see the facts that are filled in; an admin editing the page sees them all.
const facts = computed(() => [
  { field: 'origin', label: 'From' },
  { field: 'milk', label: 'Milk' },
  { field: 'goodWith', label: 'Good with' },
].map(fact => ({ ...fact, value: product.value?.[fact.field] })).filter(fact => fact.value || $cwa.admin.isEditing))
</script>
