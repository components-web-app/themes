<template>
  <nav
    aria-label="Pages"
    class="flex items-center justify-between border-t border-default px-4 sm:px-0"
  >
    <div class="-mt-px flex w-0 flex-1">
      <button
        :disabled="currentPage === 1"
        :class="nextPreviousClass"
        @click="$emit('previous')"
      >
        <span
          class="mr-3"
          aria-hidden="true"
        >&larr;</span>
        Previous
      </button>
    </div>
    <div class="hidden md:-mt-px md:flex">
      <button
        v-for="page of pages"
        :key="`page-${page}`"
        class="inline-flex items-center min-h-11 border-t-2 px-4 pt-2 text-sm font-medium"
        :class="[page === currentPage ? selectedPageClass : pageClass]"
        :aria-current="page === currentPage ? 'page' : undefined"
        @click="$emit('change', page)"
      >
        {{ page }}
      </button>
    </div>
    <div class="-mt-px flex w-0 flex-1 justify-end">
      <button
        :disabled="currentPage === totalPages"
        :class="nextPreviousClass"
        @click="$emit('next')"
      >
        Next
        <span
          class="ml-3"
          aria-hidden="true"
        >&rarr;</span>
      </button>
    </div>
  </nav>
</template>

<script setup lang="ts">
import { useCwaCollectionPagination } from '#cwa/composables/cwa-collection-pagination'
import type { CwaPaginationEmits, CwaPaginationProps } from '#cwa/composables/cwa-collection-pagination'

const pageClass = 'border-transparent text-muted hover:border-accented hover:text-highlighted transition'
const selectedPageClass = 'border-primary text-primary'
const nextPreviousClass = 'inline-flex items-center border-t-2 border-transparent px-1 min-h-11 pt-2 text-sm font-medium text-muted enabled:hover:border-accented enabled:hover:text-highlighted disabled:opacity-50'

const props = defineProps<CwaPaginationProps>()
defineEmits<CwaPaginationEmits>()
const { pages } = useCwaCollectionPagination(props)
</script>
