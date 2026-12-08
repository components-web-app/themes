<!-- What a list says when it has nothing to show. -->
<template>
  <LazyCwaUiEditPlaceholder
    v-if="!items && $cwa.admin.isEditing"
    label="Choose what to list"
    class="h-40 w-full"
  />
  <p
    v-else
    role="status"
    class="text-lg text-muted"
  >
    {{ items?.length ? '' : $route.query.search ? 'No articles match that search.' : empty }}
  </p>
</template>

<script setup lang="ts">
withDefaults(defineProps<{ items?: unknown[], empty?: string }>(), { items: undefined, empty: 'No articles yet.' })
</script>
