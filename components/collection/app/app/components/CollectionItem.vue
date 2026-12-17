<!-- An article in a list: the picture, title and date are one link. -->
<template>
  <article class="c-post">
    <CwaLink
      :to="link"
      class="block"
    >
      <div class="c-post-image relative isolate overflow-hidden">
        <CollectionImage
          v-if="post.image"
          :iri="post.image"
          class="absolute inset-0 rounded-[inherit]"
        />
      </div>
      <component
        :is="tag"
        class="c-post-title"
      >
        {{ post.title }}
      </component>
      <p class="mt-2 text-[15px] text-muted">
        <NuxtTime
          :datetime="post.createdAt"
          locale="en-GB"
          date-style="long"
          time-zone="UTC"
        />
        <span
          v-if="!post.routePath"
          class="text-warning"
        > Draft</span>
      </p>
    </CwaLink>
  </article>
</template>

<script setup lang="ts">
import { inject, toRef } from 'vue'
import type { Ref } from 'vue'

// eslint-disable-next-line @typescript-eslint/no-explicit-any -- any page data
defineProps<{ post: any, link?: string }>()
// The level a Section or page heading sets: h2 unless one says otherwise.
const tag = toRef(inject<Ref<string> | string>('headingTag', 'h2'))
</script>
