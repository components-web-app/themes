<!-- Fills the area it's in, cropping the picture to fit. -->
<template>
  <div class="absolute inset-0">
    <img
      v-if="files.file?.displayMedia"
      :src="files.file.contentUrl"
      :srcset="files.file.srcset"
      sizes="max(100vw, 1100px)"
      :alt="resource?.data?.alt || ''"
      class="size-full object-cover object-bottom"
    >
    <LazyCwaUiEditPlaceholder
      v-else-if="$cwa.admin.isEditing"
      label="Add an image"
      class="size-full"
    />
  </div>
</template>

<script setup lang="ts">
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaComponent, withFile } from '#imports'

defineCwaConfig({ name: 'Banner' })

const props = defineProps<IriProp>()
const { exposeMeta, resource, files, $cwa } = useCwaComponent(props, [withFile({ imagineFilterName: 'general' })])
defineExpose(exposeMeta)
</script>
