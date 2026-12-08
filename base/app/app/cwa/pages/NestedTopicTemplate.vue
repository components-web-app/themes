<template>
  <div>
    <PageHeading>
      <h1 class="c-title">
        {{ topic?.data?.title }}
      </h1>
    </PageHeading>
    <div class="c-container c-content">
      <div class="c-stack">
        <CwaComponentGroup
          reference="primary"
          :location="iri"
        />
      </div>
      <CwaPage />
    </div>
  </div>
</template>

<script setup lang="ts">
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwa } from '#imports'

defineCwaConfig({ name: 'Nested Topic Page' })

defineProps<IriProp>()
// This page's own data: `pageData` is the chapter's.
const topic = useCwa().resources.pageDataAtDepth()
</script>
