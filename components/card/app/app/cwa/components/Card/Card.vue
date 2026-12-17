<template>
  <div
    class="c-card isolate"
    :class="{ 'c-card-plain': !files.file?.displayMedia, 'c-card-linked': linked }"
  >
    <img
      v-if="files.file?.displayMedia"
      :src="files.file.contentUrl"
      :srcset="files.file.srcset"
      sizes="(max-width: 640px) 100vw, 400px"
      :alt="resource?.data?.alt || ''"
      class="c-card-image block w-full rounded-t-[inherit] object-cover"
    >
    <div class="c-card-body">
      <component
        :is="tag"
        class="c-card-title flex items-center justify-between gap-4"
      >
        <component
          :is="linked ? CwaLink : 'span'"
          :to="linked ? url : undefined"
          class="c-card-link min-w-0"
        >
          <CwaUiInlineText
            :model="models.title"
            label="Title"
            placeholder="Add a title"
          >
            {{ resource?.data?.title }}
          </CwaUiInlineText>
        </component>
        <UIcon
          v-if="url && !files.file?.displayMedia"
          name="i-lucide-arrow-right"
          class="shrink-0"
        />
      </component>
      <p
        v-if="resource?.data?.text || $cwa.admin.isEditing"
        class="text-muted"
      >
        <CwaUiInlineText
          :model="models.text"
          label="Text"
          placeholder="Add some text"
        >
          {{ resource?.data?.text }}
        </CwaUiInlineText>
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, inject, toRef } from 'vue'
import type { Ref } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { CwaLink } from '#components'
import { defineCwaConfig, useCwaComponent, useCwaResourceModel, withFile } from '#imports'

defineCwaConfig({
  name: 'Card',
  description: 'A title and a line of text, with a picture and a link if you want them.',
  icon: 'lucide:panel-top',
  group: 'Content',
})

const props = defineProps<IriProp>()
const { resource, exposeMeta, files, $cwa } = useCwaComponent(props, [withFile({ imagineFilterName: 'general' })])
const url = computed(() => resource.value?.data?.url)
// Only the title is a link, stretched over the card: swapping the whole card for editing made its picture blink.
const linked = computed(() => !!url.value && !$cwa.admin.isEditing)
// The level a Section or page heading sets: h2 unless one says otherwise.
const tag = toRef(inject<Ref<string> | string>('headingTag', 'h2'))
const iri = toRef(props, 'iri')
// The editor while editing, else the text: CwaUiInlineText shows the slot to visitors.
const models = {
  title: useCwaResourceModel<string>(iri, 'title'),
  text: useCwaResourceModel<string>(iri, 'text'),
}
defineExpose(exposeMeta)
</script>
