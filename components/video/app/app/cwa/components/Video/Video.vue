<template>
  <div
    v-if="embedUrl || $cwa.admin.isEditing"
    class="c-video relative isolate overflow-hidden"
  >
    <iframe
      v-if="playing && embedUrl"
      ref="player"
      :src="embedUrl"
      :title="resource?.data?.title"
      allow="autoplay; fullscreen; picture-in-picture"
      class="absolute inset-0 size-full rounded-[inherit] bg-black scheme-normal"
    />
    <template v-else-if="embedUrl">
      <img
        v-if="files.file?.displayMedia"
        :src="files.file.contentUrl"
        :srcset="files.file.srcset"
        sizes="(max-width: 1200px) 100vw, 1200px"
        alt=""
        class="absolute inset-0 size-full rounded-[inherit] object-cover"
      >
      <button
        type="button"
        class="c-video-play absolute inset-0 m-auto flex items-center justify-center"
        :class="{ 'pointer-events-none': $cwa.admin.isEditing }"
        :aria-label="`Play video: ${resource?.data?.title ?? ''}`"
        :disabled="$cwa.admin.isEditing"
        @click="play"
      >
        <svg
          viewBox="0 0 24 24"
          class="size-7.5"
          fill="currentColor"
          aria-hidden="true"
        ><path d="M8 5v14l11-7z" /></svg>
      </button>
    </template>
    <LazyCwaUiEditPlaceholder
      v-else
      label="Add a video link"
      class="absolute inset-0 rounded-[inherit]"
    >
      Add a video link
    </LazyCwaUiEditPlaceholder>
  </div>
</template>

<script setup lang="ts">
import { computed, nextTick, ref, useTemplateRef, watch } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaComponent, videoEmbedUrl, withFile } from '#imports'

defineCwaConfig({
  name: 'Video',
  description: 'A YouTube or Vimeo video, loaded when someone plays it.',
  icon: 'lucide:play',
  group: 'Media',
})

const props = defineProps<IriProp>()
const { resource, exposeMeta, files, $cwa } = useCwaComponent(props, [withFile({ imagineFilterName: 'general' })])
const embedUrl = computed(() => videoEmbedUrl(resource.value?.data?.url ?? undefined))
const playing = ref(false)
const player = useTemplateRef('player')
watch([embedUrl, () => $cwa.admin.isEditing], () => {
  playing.value = false
})
async function play() {
  playing.value = true
  await nextTick()
  player.value?.focus()
}
defineExpose(exposeMeta)
</script>
