<!-- A title beside a picture, then every cheese, then anything else the page needs. -->
<template>
  <div>
    <PageHeading>
      <template #picture>
        <CwaComponentGroup
          reference="image"
          :location="iri"
          :allowed-components="[{ component: CwaComponentNames.Image, ui: ['Banner'] }]"
          :max-components="1"
        />
      </template>
      <CwaComponentGroup
        reference="heading"
        :location="iri"
        :allowed-components="[CwaComponentNames.Title]"
        :max-components="1"
      />
    </PageHeading>
    <div class="c-container c-content c-stack">
      <!-- The collection adds new cheeses by itself. Cards are for a list you pick by hand. -->
      <div class="c-product-cards">
        <CwaComponentGroup
          reference="cheeses"
          :location="iri"
          :allowed-components="[{ component: CwaComponentNames.Collection, ui: ['Products'] }, CwaComponentNames.Card]"
        />
      </div>
      <CwaComponentGroup
        reference="primary"
        :location="iri"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import type { IriProp } from '#cwa/composables/cwa-resource'
import { CwaComponentNames, defineCwaConfig } from '#imports'

defineCwaConfig({ name: 'Cheese list' })

defineProps<IriProp>()
</script>
