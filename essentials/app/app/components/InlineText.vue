<!-- A component's single-line text: edited on the page by an admin, plain text for visitors. -->
<template>
  <CwaUiInlineText
    :model="model"
    :label="label"
    :placeholder="placeholder"
  >
    {{ $cwa.resources.getResource(iri).value?.data?.[field] }}
  </CwaUiInlineText>
</template>

<script setup lang="ts">
import { toRef } from 'vue'
import { useCwa, useCwaResourceModel } from '#imports'

const props = defineProps<{ iri: string, field: string, label: string, placeholder?: string }>()
const $cwa = useCwa()
const model = useCwaResourceModel<string>(toRef(props, 'iri'), props.field)
</script>
