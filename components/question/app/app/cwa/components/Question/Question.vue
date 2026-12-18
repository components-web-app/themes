<template>
  <component
    :is="$cwa.admin.isEditing ? 'div' : 'details'"
    class="c-question group"
  >
    <component
      :is="$cwa.admin.isEditing ? 'div' : 'summary'"
      class="c-question-title flex cursor-pointer items-center justify-between gap-5"
    >
      <CwaUiInlineText
        :model="models.question"
        label="Question"
        placeholder="Add a question"
      >
        {{ resource?.data?.question }}
      </CwaUiInlineText>
      <UIcon
        name="i-lucide-chevron-down"
        class="shrink-0 group-open:rotate-180"
      />
    </component>
    <CwaHtmlField
      :iri="iri"
      prose-class="prose max-w-none pb-6 *:first:mt-0 *:last:mb-0"
    />
  </component>
</template>

<script setup lang="ts">
import { toRef } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaComponent, useCwaResourceModel } from '#imports'

defineCwaConfig({
  name: 'Question',
  description: 'A question that opens to show its answer.',
  icon: 'lucide:circle-help',
  group: 'Content',
})

const props = defineProps<IriProp>()
// A div while editing, as typing a space in a <summary> toggles it.
const { resource, exposeMeta, $cwa } = useCwaComponent(props)
const iri = toRef(props, 'iri')
// The editor while editing, else the text: CwaUiInlineText shows the slot to visitors.
const models = {
  question: useCwaResourceModel<string>(iri, 'question'),
}
defineExpose(exposeMeta)
</script>
