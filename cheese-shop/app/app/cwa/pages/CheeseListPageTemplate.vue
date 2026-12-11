<!-- A title and intro, then signs, then a card for each cheese. -->
<template>
  <div>
    <PageHeading>
      <CwaComponentGroup
        reference="heading"
        :location="iri"
        :allowed-components="[CwaComponentNames.Title]"
        :max-components="1"
      />
    </PageHeading>
    <div class="c-container c-content c-stack">
      <CwaComponentGroup
        reference="signs"
        :location="iri"
        :allowed-components="[CwaComponentNames.Sign]"
      />
      <div class="c-product-cards">
        <CwaComponentGroup
          reference="cheeses"
          :location="iri"
          :allowed-components="[CwaComponentNames.Card]"
        />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { IriProp } from '#cwa/composables/cwa-resource'
import { CwaComponentNames, defineCwaConfig } from '#imports'

defineCwaConfig({ name: 'Cheese list' })

defineProps<IriProp>()
</script>
