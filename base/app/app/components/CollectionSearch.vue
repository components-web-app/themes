<template>
  <UFormField
    label="Search articles"
    class="w-full sm:max-w-86"
  >
    <UInput
      v-model="searchModel"
      type="search"
      name="search"
      autocomplete="off"
      class="w-full"
      :ui="{ base: 'h-12 text-base' }"
    />
  </UFormField>
</template>

<script setup lang="ts">
import { useQueryBoundModel } from '#cwa/composables/cwa-query-bound-model'

const { model: searchModel } = useQueryBoundModel(['search'], {
  delay: 250,
})
</script>
