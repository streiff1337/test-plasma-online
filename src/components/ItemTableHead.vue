<script setup lang="ts">
import { computed } from 'vue'
import { nextSort, type ItemSort } from '../domain/itemSort'

defineProps<{ received: boolean }>()
const sort = defineModel<ItemSort | null>({ required: true })

const columns = [
  { field: 'quantity', label: 'Кол-во', width: 'w-[8%]' },
  { field: 'unitPriceKopecks', label: 'Цена за ед.', width: 'w-[11%]' },
  { field: 'lineTotalKopecks', label: 'Сумма', width: 'w-[10%]' },
] as const

function sortHint(next: ItemSort | null) {
  if (!next) return 'Вернуть исходный порядок'
  return next.direction === 'ascending' ? 'По возрастанию' : 'По убыванию'
}

const sortableColumns = computed(() => columns.map(column => {
  const next = nextSort(sort.value, column.field)
  const direction = sort.value?.field === column.field ? sort.value.direction : undefined
  return { ...column, direction, next, hint: sortHint(next) }
}))
</script>

<template>
  <thead class="border-t border-line bg-[#f6f7f9] text-[.8125rem] text-muted">
    <tr>
      <th class="w-[4.5%]">№</th>
      <th class="w-[24%]">Ваша позиция</th>
      <th>Предложение поставщика</th>
      <th
        v-for="column in sortableColumns"
        :key="column.field"
        scope="col"
        class="numeric-heading text-right"
        :class="column.width"
        :aria-sort="column.direction"
      >
        <button
          v-if="!received || column.field === 'quantity'"
          type="button"
          class="sort-button inline-flex items-center justify-end gap-1 whitespace-nowrap hover:text-accent-dark active:text-ink"
          :title="column.hint"
          @click="sort = column.next"
        >
          {{ column.label }}
          <svg class="shrink-0" width="12" height="16" viewBox="0 0 12 16"
            fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path class="ascending" d="m3 6 3-3 3 3" />
            <path class="descending" d="m3 10 3 3 3-3" />
          </svg>
          <span class="sr-only"> — {{ column.hint }}</span>
        </button>
        <span v-else class="hidden lg:inline">{{ column.label }}</span>
      </th>
      <th class="w-[16%]">Отгрузка</th>
    </tr>
  </thead>
</template>

<style scoped>
th { font-weight: 500; padding: .65rem .625rem; }
.numeric-heading { padding: 0 .625rem 0 0; }
.sort-button { min-height: 2.625rem; vertical-align: middle; }
.sort-button:focus-visible { outline-offset: -1px; border-radius: .25rem; }
.sort-button path { opacity: .7; }
th[aria-sort] .sort-button { color: var(--color-accent-dark); }
th[aria-sort] path { opacity: .24; }
th[aria-sort="ascending"] .ascending,
th[aria-sort="descending"] .descending { opacity: 1; stroke-width: 2; }
th:first-child { padding-left: 1.5rem; }
th:last-child { padding-left: clamp(1rem, 6vw - 2.8rem, 2.25rem); }
@media (max-width: 63.99rem) {
  thead { display: block; }
  thead tr { display: flex; justify-content: space-between; padding-inline: 1rem; }
  th:not(.numeric-heading), th:not(:has(button)) { display: none; }
  .numeric-heading { width: auto; padding: 0; }
  .sort-button { min-height: 2.75rem; }
}
</style>
