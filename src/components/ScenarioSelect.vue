<script setup lang="ts">
import { computed, nextTick, onMounted, onUnmounted, ref, useId } from 'vue'
import { stages, type Scenario } from '../domain/status'
import Icon from './Icon.vue'

defineProps<{ busy: boolean }>()
const scenario = defineModel<Scenario>({ required: true })
const selected = computed(() => stages.findIndex(stage => stage.id === scenario.value))
const menuId = useId()
const root = ref<HTMLDivElement>()
const trigger = ref<HTMLButtonElement>()
const menu = ref<HTMLDivElement>()
const open = ref(false)

function focusItem(index: number) {
  const items = menu.value?.querySelectorAll('button')
  items?.[(index + stages.length) % stages.length]?.focus({ preventScroll: true })
}

async function show() {
  open.value = true
  await nextTick()
  focusItem(selected.value)
}

function close() {
  open.value = false
  trigger.value?.focus({ preventScroll: true })
}

function choose(id: Scenario) {
  scenario.value = id
  close()
}

function dismissOutside(event: Event) {
  if (event.target instanceof Node && !root.value?.contains(event.target)) {
    open.value = false
  }
}

onMounted(() => {
  document.addEventListener('pointerdown', dismissOutside)
  document.addEventListener('focusin', dismissOutside)
})
onUnmounted(() => {
  document.removeEventListener('pointerdown', dismissOutside)
  document.removeEventListener('focusin', dismissOutside)
})
</script>

<template>
  <div ref="root" class="relative text-sm font-medium" @keydown.esc.prevent="close">
    <button
      ref="trigger"
      type="button"
      aria-haspopup="menu"
      :disabled="busy"
      :aria-busy="busy"
      :aria-label="`Демо-сценарий, ${stages[selected].label}`"
      :aria-expanded="open"
      :aria-controls="menuId"
      class="flex w-36 disabled:cursor-wait items-center justify-between gap-2.5 rounded-lg border bg-white px-3 py-2.5 sm:py-2 transition-colors min-[22rem]:w-40 sm:w-auto"
      :class="open ? 'border-accent ring-2 ring-accent-soft' : 'border-[#d4d9e0] hover:border-accent active:bg-surface'"
      @click="open ? close() : show()"
      @keydown.down.prevent="show"
      @keydown.up.prevent="show"
    >
      <Icon name="sliders" class="size-4.5" />
      <span>Демо<span class="hidden sm:inline">-сценарий</span></span>
      <Icon name="down" class="size-4 motion-safe:transition-transform" :class="{ 'rotate-180': open }" />
    </button>

    <div
      v-show="open"
      :id="menuId"
      ref="menu"
      role="menu"
      aria-label="Этап обработки заявки"
      class="absolute top-full right-0 z-20 mt-2 w-full rounded-[.625rem] border border-line bg-white p-1 shadow-[0_10px_32px_#1923341c,0_2px_6px_#19233408] sm:p-1.5"
      @keydown.home.prevent="focusItem(0)"
      @keydown.end.prevent="focusItem(-1)"
      @keydown.tab="close"
    >
      <button
        v-for="(stage, index) in stages"
        :key="stage.id"
        type="button"
        role="menuitemradio"
        :aria-checked="scenario === stage.id"
        tabindex="-1"
        class="flex min-h-11 w-full items-center justify-between rounded-md px-1 text-left text-[.8125rem] transition-colors focus-visible:-outline-offset-2 max-[22rem]:tracking-tight min-[22rem]:px-2 sm:px-3 sm:text-sm"
        :class="scenario === stage.id ? 'bg-accent-soft text-accent-dark' : 'hover:bg-surface active:bg-line'"
        @click="choose(stage.id)"
        @keydown.down.prevent="focusItem(index + 1)"
        @keydown.up.prevent="focusItem(index - 1)"
      >
        {{ stage.label }}
        <Icon v-if="scenario === stage.id" name="check" class="size-4 stroke-[2.5] sm:size-4.5" />
      </button>
    </div>
  </div>
</template>
