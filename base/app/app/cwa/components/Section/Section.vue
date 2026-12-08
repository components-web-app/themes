<template>
  <section class="c-section">
    <div
      v-if="resource?.data?.title || hasLink || $cwa.admin.isEditing"
      class="c-section-header flex flex-wrap items-baseline justify-between gap-x-8 gap-y-2"
    >
      <component
        :is="tag"
        v-if="resource?.data?.title || $cwa.admin.isEditing"
        class="c-section-title"
      >
        <InlineText
          :iri="iri"
          field="title"
          label="Heading"
          placeholder="Add a heading"
        />
      </component>
      <CwaLink
        v-if="hasLink"
        :to="resource?.data?.url"
        class="inline-flex min-h-11 items-center underline"
      >
        {{ resource?.data?.linkLabel }}
      </CwaLink>
    </div>
    <div class="c-stack">
      <CwaComponentGroup
        reference="items"
        :location="iri"
      />
    </div>
  </section>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, provideHeadingTag, useCwaComponent, useHeadingTag } from '#imports'

defineCwaConfig({
  name: 'Section',
  description: 'A heading with components under it, moved as one.',
  icon: 'lucide:rows-3',
  group: 'Structure',
  styles: {
    grid: { label: 'Side by side', classes: '[&>.c-stack]:grid [&>.c-stack]:grid-cols-[repeat(auto-fit,minmax(min(100%,260px),1fr))]' },
  },
})

const props = defineProps<IriProp>()
const { resource, exposeMeta, $cwa } = useCwaComponent(props)
const hasLink = computed(() => !!resource.value?.data?.linkLabel && !!resource.value?.data?.url)
const tag = useHeadingTag()
provideHeadingTag(() => resource.value?.data?.title ? (tag.value === 'h2' ? 'h3' : 'h4') : tag.value)
defineExpose(exposeMeta)
</script>
