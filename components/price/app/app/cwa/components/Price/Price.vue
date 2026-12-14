<template>
  <div class="c-price">
    <p>
      <CwaUiInlineText
        :model="models.name"
        label="Name"
        placeholder="Add a name"
      >
        {{ resource?.data?.name }}
      </CwaUiInlineText>
    </p>
    <p class="c-price-amount">
      <CwaUiInlineText
        :model="models.price"
        label="Price"
        placeholder="Add a price"
      >
        {{ resource?.data?.price }}
      </CwaUiInlineText>
    </p>
    <p v-if="resource?.data?.note || $cwa.admin.isEditing">
      <CwaUiInlineText
        :model="models.note"
        label="Note"
        placeholder="Add a note"
      >
        {{ resource?.data?.note }}
      </CwaUiInlineText>
    </p>
  </div>
</template>

<script setup lang="ts">
import { toRef } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaComponent, useCwaResourceModel } from '#imports'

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
const iri = toRef(props, 'iri')
// The editor while editing, else the text: CwaUiInlineText shows the slot to visitors.
const models = {
  name: useCwaResourceModel<string>(iri, 'name'),
  price: useCwaResourceModel<string>(iri, 'price'),
  note: useCwaResourceModel<string>(iri, 'note'),
}
defineExpose(exposeMeta)
</script>
