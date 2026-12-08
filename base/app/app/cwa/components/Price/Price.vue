<template>
  <div class="c-price">
    <p>
      <InlineText
        :iri="iri"
        field="name"
        label="Name"
        placeholder="Add a name"
      />
    </p>
    <p class="c-price-amount">
      <InlineText
        :iri="iri"
        field="price"
        label="Price"
        placeholder="Add a price"
      />
    </p>
    <p v-if="resource?.data?.note || $cwa.admin.isEditing">
      <InlineText
        :iri="iri"
        field="note"
        label="Note"
        placeholder="Add a note"
      />
    </p>
  </div>
</template>

<script setup lang="ts">
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaComponent } from '#imports'

defineCwaConfig({
  name: 'Price',
  description: 'What something costs, and a note about it.',
  icon: 'lucide:tag',
  group: 'Content',
  styles: {
    highlight: { label: 'Highlighted', classes: 'c-price-highlight' },
  },
})

const props = defineProps<IriProp>()
const { resource, exposeMeta, $cwa } = useCwaComponent(props)
defineExpose(exposeMeta)
</script>
