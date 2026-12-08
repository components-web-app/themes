import { nextTick, ref } from 'vue'
import type { useCwaForm } from '#imports'

/** Sends the form. If it fails, focus moves to the first invalid field. Bind `element` as the form's ref. */
export function useFormSend(form: ReturnType<typeof useCwaForm>) {
  const element = ref<HTMLFormElement>()
  const failed = ref(false)

  async function send() {
    if (form.submitting.value) return
    failed.value = false
    await form.submit()
    failed.value = !form.success.value
    await nextTick()
    const invalid = element.value?.querySelector<HTMLElement>('[aria-invalid="true"]')
    const field = invalid?.matches('input, textarea, button') ? invalid : invalid?.querySelector<HTMLElement>('input, button')
    field?.focus()
  }

  return { element, failed, send }
}
