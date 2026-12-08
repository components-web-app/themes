<template>
  <div class="flex flex-col gap-6">
    <CollectionSearch />
    <div class="relative min-h-96">
      <CollectionStatus :items="collectionItems" />
      <div class="divide-y divide-default">
        <article
          v-for="post of collectionItems"
          :key="post['@id']"
        >
          <CwaLink
            :to="resolveResourceLink(post, 'routePath')"
            class="flex items-center gap-6 py-6"
          >
            <div class="h-20 w-26 shrink-0 overflow-hidden bg-elevated">
              <CollectionImage
                v-if="post.image"
                :iri="post.image"
                sizes="104px"
              />
            </div>
            <div>
              <component
                :is="tag"
                class="text-2xl italic text-highlighted"
              >
                {{ post.title }}
              </component>
              <p class="text-sm text-muted">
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
      </div>
      <Transition
        enter-from-class="transform opacity-0"
        enter-active-class="duration-300 ease-out"
        enter-to-class="opacity-100"
        leave-from-class="opacity-100"
        leave-active-class="duration-300 ease-in"
        leave-to-class="transform opacity-0"
      >
        <div
          v-if="isLoadingCollection"
          class="absolute z-10 top-0 left-0 right-0 bottom-0 flex justify-center items-center"
        >
          <span
            role="status"
            class="cwa:inline-flex"
          ><Spinner /><span class="cwa:sr-only">Loading</span></span>
        </div>
      </Transition>
    </div>
    <CollectionPagination
      v-if="totalPages > 1"
      class="w-full"
      :current-page="pageModel || 1"
      :total-pages="totalPages"
      :max-pages-to-display="7"
      @next="goToNextPage"
      @previous="goToPreviousPage"
      @change="changePage"
    />
  </div>
</template>

<script setup lang="ts">
import Spinner from '#cwa/templates/components/ui/Spinner.vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { useCwaComponent, useHeadingTag, withCollection } from '#imports'

const props = defineProps<IriProp>()
const {
  exposeMeta,
  collectionItems,
  isLoadingCollection,
  pageModel,
  totalPages,
  goToNextPage,
  goToPreviousPage,
  changePage,
  resolveResourceLink,
} = useCwaComponent(props, [withCollection()])

const tag = useHeadingTag()

defineExpose(exposeMeta)
</script>
