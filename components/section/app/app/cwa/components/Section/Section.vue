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
        <CwaUiInlineText
          :model="models.title"
          label="Heading"
          placeholder="Add a heading"
        >
          {{ resource?.data?.title }}
        </CwaUiInlineText>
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
import { computed, inject, provide, toRef } from 'vue'
import type { Ref } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaComponent, useCwaResourceModel } from '#imports'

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
// The level a Section or page heading sets: h2 unless one says otherwise.
const tag = toRef(inject<Ref<string> | string>('headingTag', 'h2'))
// Headings inside go a level down when this one shows.
provide('headingTag', computed(() => resource.value?.data?.title ? (tag.value === 'h2' ? 'h3' : 'h4') : tag.value))
const iri = toRef(props, 'iri')
// The editor while editing, else the text: CwaUiInlineText shows the slot to visitors.
const models = {
  title: useCwaResourceModel<string>(iri, 'title'),
}
defineExpose(exposeMeta)
</script>
