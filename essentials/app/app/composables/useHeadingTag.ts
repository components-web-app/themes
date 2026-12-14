import { computed, inject, provide, toRef } from 'vue'
import type { Ref } from 'vue'

type HeadingTag = 'h1' | 'h2' | 'h3' | 'h4'

/** The tag for a component's heading: h1 in the page heading, h3 in a Section with a title, otherwise h2. */
export const useHeadingTag = (): Ref<HeadingTag> => toRef(inject<HeadingTag | Ref<HeadingTag>>('headingTag', 'h2'))

export const provideHeadingTag = (tag: () => HeadingTag) => provide('headingTag', computed(tag))
