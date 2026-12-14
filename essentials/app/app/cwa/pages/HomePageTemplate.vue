<template>
  <div>
    <PageHeading size="large">
      <CwaComponentGroup
        reference="heading"
        :location="iri"
        :allowed-components="[CwaComponentNames.Title]"
        :max-components="1"
      />
      <div class="c-buttons flex flex-wrap gap-3">
        <CwaComponentGroup
          reference="buttons"
          :location="iri"
          :allowed-components="[{ component: CwaComponentNames.NavigationLink, ui: ['Button'] }]"
          :max-components="2"
        />
      </div>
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

defineCwaConfig({ name: 'Home Page' })

defineProps<IriProp>()
</script>
