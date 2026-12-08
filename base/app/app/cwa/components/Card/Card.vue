<template>
  <component
    :is="url && !$cwa.admin.isEditing ? CwaLink : 'div'"
    :to="$cwa.admin.isEditing ? undefined : url"
    class="c-card"
    :class="{ 'c-card-plain': !files.file?.displayMedia }"
  >
    <img
      v-if="files.file?.displayMedia"
      :src="files.file.contentUrl"
      :srcset="files.file.srcset"
      sizes="(max-width: 640px) 100vw, 400px"
      :alt="resource?.data?.alt || ''"
      class="c-card-image block w-full object-cover"
    >
    <div class="c-card-body">
      <component
        :is="tag"
        class="c-card-title flex items-center justify-between gap-4"
      >
        <InlineText
          :iri="iri"
          field="title"
          label="Title"
          placeholder="Add a title"
        />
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
        <InlineText
          :iri="iri"
          field="text"
          label="Text"
          placeholder="Add some text"
        />
      </p>
    </div>
  </component>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { CwaLink } from '#components'
import { defineCwaConfig, useCwaComponent, useHeadingTag, withFile } from '#imports'

defineCwaConfig({
  name: 'Card',
  description: 'A title and a line of text, with a picture and a link if you want them.',
  icon: 'lucide:panel-top',
  group: 'Content',
})

const props = defineProps<IriProp>()
const { resource, exposeMeta, files, $cwa } = useCwaComponent(props, [withFile({ imagineFilterName: 'general' })])
const url = computed(() => resource.value?.data?.url)
const tag = useHeadingTag()
defineExpose(exposeMeta)
</script>
