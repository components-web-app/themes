<template>
  <form
    ref="element"
    class="c-form flex flex-col gap-5.5"
    novalidate
    @submit.prevent="send"
  >
    <div class="grid sm:grid-cols-2 items-start gap-x-6 gap-y-5.5">
      <UFormField
        size="xl"
        :label="name.vars.value?.label"
        :error="errorOf(name)"
      >
        <UInput
          v-model="name.value.value"
          class="w-full"
          autocomplete="name"
          required
          v-bind="checkIcon(name)"
          @blur="name.onBlur"
          @input="name.onInput"
        />
      </UFormField>
      <UFormField
        size="xl"
        :label="email.vars.value?.label"
        :error="errorOf(email)"
      >
        <UInput
          v-model="email.value.value"
          class="w-full"
          type="email"
          autocomplete="email"
          required
          v-bind="checkIcon(email)"
          @blur="email.onBlur"
          @input="email.onInput"
        />
      </UFormField>
      <UFormField
        size="xl"
        :label="board.vars.value?.label"
        :error="errorOf(board)"
      >
        <USelect
          v-model="board.value.value"
          class="w-full"
          :items="board.vars.value?.choices || []"
          value-key="value"
          label-key="label"
          @update:model-value="board.onInput()"
          @blur="board.onBlur"
        />
      </UFormField>
      <UFormField
        size="xl"
        :label="day.vars.value?.label"
        :error="errorOf(day)"
      >
        <USelect
          v-model="day.value.value"
          class="w-full"
          :items="day.vars.value?.choices || []"
          value-key="value"
          label-key="label"
          @update:model-value="day.onInput()"
          @blur="day.onBlur"
        />
      </UFormField>
    </div>
    <UFormField
      size="xl"
      :label="note.vars.value?.label"
      :error="errorOf(note)"
    >
      <UTextarea
        v-model="note.value.value"
        class="w-full"
        :rows="3"
        v-bind="checkIcon(note)"
        @blur="note.onBlur"
        @input="note.onInput"
      />
    </UFormField>
    <div class="flex flex-wrap items-center gap-4">
      <button
        type="submit"
        class="c-button cursor-pointer"
        @mousedown.prevent
      >
        Send order
      </button>
      <p
        role="status"
        class="text-primary"
      >
        {{ form.submitting.value ? 'Checking…' : form.success.value && !fieldErrors.length ? 'That all looks right.' : '' }}
      </p>
      <p
        role="alert"
        :class="problems.length ? 'sr-only' : 'text-error'"
      >
        {{ failed ? problems.join(' ') || form.formErrors.value[0] || 'Something went wrong. Try again.' : '' }}
      </p>
    </div>
  </form>
</template>

<script setup lang="ts">
import { toRef } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaForm, useCwaFormInput, useCwaResource } from '#imports'
import { checkIcon, useFormSend } from '#layers/components/app/cwa/components/Form/_parts/use-form-send'

defineCwaConfig({ name: 'Order Form' })

const props = defineProps<IriProp>()
const iri = toRef(props, 'iri')
const { exposeMeta } = useCwaResource(iri)
defineExpose(exposeMeta)

// Each answer is checked as you type. Pressing Send doesn't leave the field, or its error could move the button mid-click.
const form = useCwaForm(iri)
const name = useCwaFormInput(iri, 'order_form[name]')
const email = useCwaFormInput(iri, 'order_form[email]')
const board = useCwaFormInput(iri, 'order_form[board]')
const day = useCwaFormInput(iri, 'order_form[day]')
const note = useCwaFormInput(iri, 'order_form[note]')

const { element, errorOf, failed, fieldErrors, problems, send } = useFormSend(form, [name, email, board, day, note])
</script>
