<template>
  <div>
    <component
      :is="tag"
      class="c-title"
    >
      <CwaUiInlineText
        :model="models.title"
        label="Title"
        placeholder="Add a title"
      >
        {{ resource?.data?.title }}
      </CwaUiInlineText>
    </component>
    <p
      v-if="resource?.data?.intro || $cwa.admin.isEditing"
      class="c-intro"
    >
      <CwaUiInlineText
        :model="models.intro"
        label="Intro"
        placeholder="Add an intro"
      >
        {{ resource?.data?.intro }}
      </CwaUiInlineText>
    </p>
  </div>
</template>

<script setup lang="ts">
import { inject, toRef } from 'vue'
import type { Ref } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaComponent, useCwaResourceModel } from '#imports'

defineCwaConfig({
  name: 'Title',
  description: 'A heading, with a line of text under it if you want one.',
  icon: 'heading',
  group: 'Text',
  allowMultiple: true,
  styles: {
    centred: { label: 'Centred', classes: 'text-center [&>:first-child]:after:mx-auto' },
    underlined: { label: 'Underlined', classes: 'c-title-underlined' },
  },
})

const props = defineProps<IriProp>()
const { resource, exposeMeta, $cwa } = useCwaComponent(props)
// The level a Section or page heading sets: h2 unless one says otherwise.
const tag = toRef(inject<Ref<string> | string>('headingTag', 'h2'))
const iri = toRef(props, 'iri')
// The editor while editing, else the text: CwaUiInlineText shows the slot to visitors.
const models = {
  title: useCwaResourceModel<string>(iri, 'title'),
  intro: useCwaResourceModel<string>(iri, 'intro'),
}
defineExpose(exposeMeta)
</script>
