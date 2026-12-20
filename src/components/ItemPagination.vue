<script setup lang="ts">
import { computed } from 'vue'
import Icon from './Icon.vue'

const props = defineProps<{
  page: number
  pageCount: number
}>()
defineEmits<{ change: [page: number] }>()

const pages = computed(() => {
  const { page, pageCount } = props
  if (pageCount <= 5) return Array.from({ length: pageCount }, (_, i) => i + 1)
  if (page <= 3) return [1, 2, 3, null, pageCount]
  if (page >= pageCount - 2) return [1, null, pageCount - 2, pageCount - 1, pageCount]
  return [1, null, page, null, pageCount]
})
</script>

<template>
  <nav aria-label="Страницы позиций" class="flex items-center gap-1">
    <button aria-label="Предыдущая страница" :disabled="page === 1" @click="$emit('change', page - 1)">
      <Icon name="down" class="size-4 rotate-90" />
    </button>
    <template v-for="(number, i) in pages" :key="number ?? 'gap-' + i">
      <span v-if="number === null" aria-hidden="true" class="px-1 text-muted">…</span>
      <button
        v-else
        :aria-label="`Страница ${number}`"
        :aria-current="number === page ? 'page' : undefined"
        @click="$emit('change', number)"
      >
        {{ number }}
      </button>
    </template>
    <button aria-label="Следующая страница" :disabled="page === pageCount" @click="$emit('change', page + 1)">
      <Icon name="down" class="size-4 -rotate-90" />
    </button>
  </nav>
</template>

<style scoped>
button {
  display: grid;
  place-items: center;
  min-width: 2.25rem;
  min-height: 2.25rem;
  border-radius: .4375rem;
  font-weight: 500;
  transition: background-color .15s;
}
button:disabled { color: #b9bfc9; cursor: default; }
button:enabled:hover { background: var(--color-surface); }
button:enabled:active { background: var(--color-line); }
button[aria-current], button[aria-current]:hover { background: var(--color-accent); color: white; }
</style>
