<!-- A component's single-line text: edited on the page by an admin, plain text for visitors. -->
<template>
  <LazyCwaUiInlineEdit
    v-if="$cwa.admin.isEditing"
    :model="model"
    :label="label"
    :placeholder="placeholder"
  />
  <template v-else>
    {{ $cwa.resources.getResource(iri).value?.data?.[field] }}
  </template>
</template>

<script setup lang="ts">
import { toRef } from 'vue'
import { useCwa, useCwaResourceModel } from '#imports'

const props = defineProps<{ iri: string, field: string, label: string, placeholder?: string }>()
const $cwa = useCwa()
const model = useCwaResourceModel<string>(toRef(props, 'iri'), props.field)
</script>
