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
    <div class="c-container c-content grid gap-10 lg:grid-cols-[1fr_18rem]">
      <div class="c-stack min-w-0">
        <CwaComponentGroup
          reference="primary"
          :location="iri"
        />
      </div>
      <aside class="c-stack">
        <CwaComponentGroup
          reference="sidebar"
          :location="iri"
        />
      </aside>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { IriProp } from '#cwa/composables/cwa-resource'
import { CwaComponentNames, defineCwaConfig } from '#imports'

defineCwaConfig({ name: 'Page with Sidebar' })

defineProps<IriProp>()
</script>
