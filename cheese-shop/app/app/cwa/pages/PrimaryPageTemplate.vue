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

defineCwaConfig({ name: 'Primary Page' })

defineProps<IriProp>()
</script>
