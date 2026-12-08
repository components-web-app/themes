<template>
  <component
    :is="$cwa.admin.isEditing ? 'div' : 'details'"
    class="c-question group"
  >
    <component
      :is="$cwa.admin.isEditing ? 'div' : 'summary'"
      class="c-question-title flex cursor-pointer items-center justify-between gap-5"
    >
      <InlineText
        :iri="iri"
        field="question"
        label="Question"
        placeholder="Add a question"
      />
      <UIcon
        name="i-lucide-chevron-down"
        class="shrink-0 group-open:rotate-180"
      />
    </component>
    <HtmlField
      :iri="iri"
      prose-class="prose max-w-none pb-6 *:first:mt-0 *:last:mb-0"
    />
  </component>
</template>

<script setup lang="ts">
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaComponent } from '#imports'

defineCwaConfig({
  name: 'Question',
  description: 'A question that opens to show its answer.',
  icon: 'lucide:circle-help',
  group: 'Content',
})

const props = defineProps<IriProp>()
// A div while editing, as typing a space in a <summary> toggles it.
const { exposeMeta, $cwa } = useCwaComponent(props)
defineExpose(exposeMeta)
</script>
