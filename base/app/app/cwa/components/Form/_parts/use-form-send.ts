import { computed, nextTick, ref } from 'vue'
import type { ComputedRef } from 'vue'
import type { useCwaForm, useCwaFormInput } from '#imports'

type Field = ReturnType<typeof useCwaFormInput>

/** An input's icon: a spinner while its answer is checked, a tick once it's valid. */
export function checkIcon(field: Field) {
  if (field.validating.value) return { trailingIcon: 'i-lucide-loader-circle', ui: { trailingIcon: 'animate-spin text-dimmed' } }
  if (field.valid.value) return { trailingIcon: 'i-lucide-circle-check', ui: { trailingIcon: 'text-success' } }
  return {}
}

/** Sends the form. If it fails, focus moves to the first invalid field. Bind `element` as the form's ref. */
export function useFormSend(form: ReturnType<typeof useCwaForm>, fields: Field[] = []) {
  const element = ref<HTMLFormElement>()
  const failed = ref(false)
  // What was wrong at the last Send. It doesn't follow the fields, or screen readers would hear it again at every check.
  const problems = ref<string[]>([])
  // A field keeps its error while it's checked again, so the form doesn't jump at every pause in typing.
  const errors = new Map(fields.map(field => [field, computed((shown?: string) => {
    if (field.validating.value) return shown
    return field.displayErrors.value ? field.errors.value[0] : undefined
  })] as [Field, ComputedRef<string | undefined>]))
  const errorOf = (field: Field) => errors.get(field)?.value
  const fieldErrors = computed(() => fields.map(errorOf).filter(error => error !== undefined))

  async function send() {
    if (form.submitting.value) return
    failed.value = false
    problems.value = []
    // Starts any check still waiting for a pause in typing.
    fields.forEach(field => field.onBlur())
    await form.submit()
    await checked()
    failed.value = !form.success.value
    if (failed.value) problems.value = [...fieldErrors.value]
    await nextTick()
    const invalid = element.value?.querySelector<HTMLElement>('[aria-invalid="true"]')
    const field = invalid?.matches('input, textarea, button') ? invalid : invalid?.querySelector<HTMLElement>('input, button')
    field?.focus()
  }

  const checked = () => new Promise<void>((resolve) => {
    const look = () => fields.some(field => field.validating.value) ? setTimeout(look, 50) : resolve()
    look()
  })

  return { element, errorOf, failed, fieldErrors, problems, send }
}
