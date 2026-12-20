<!-- An article in a list: the picture, title, summary and date are one link. -->
<template>
  <article class="c-post">
    <CwaLink
      :to="link"
      class="c-post-link"
    >
      <div class="c-post-image relative isolate overflow-hidden">
        <CollectionImage
          v-if="post.image"
          :iri="post.image"
          sizes="(max-width: 900px) 100vw, 640px"
          class="absolute inset-0 rounded-[inherit]"
        />
      </div>
      <div class="c-post-body">
        <component
          :is="tag"
          class="c-post-title"
        >
          {{ post.title }}
        </component>
        <p
          v-if="post.metaDescription"
          class="c-post-summary"
        >
          {{ post.metaDescription }}
        </p>
        <p class="c-post-date">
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
      </div>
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
