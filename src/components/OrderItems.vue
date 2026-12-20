<script setup lang="ts">
import { computed, nextTick, ref, watch } from 'vue'
import type { Item } from '../domain/order'
import type { Scenario } from '../domain/status'
import { sortItems, type ItemSort } from '../domain/itemSort'
import Icon from './Icon.vue'
import ItemTableHead from './ItemTableHead.vue'
import ItemRow from './ItemRow.vue'
import ItemPagination from './ItemPagination.vue'

const props = defineProps<{
  items: readonly Item[]
  scenario: Scenario
  money: (amount: number) => string
}>()

const section = ref<HTMLElement>()
const rows = ref<HTMLTableSectionElement>()

const received = computed(() => props.scenario === 'received')
const query = ref('')
const filter = ref<'all' | Item['status']>('all')
const sort = ref<ItemSort | null>(null)

const pageSizes = [5, 10]
const pageSize = ref(pageSizes[0])
const firstPage = ref(1)
const lastPage = ref(1)
const expanded = computed(() => lastPage.value > firstPage.value)

const filters = computed(() => {
  const total = props.items.length
  const matched = props.items.filter(item => item.status === 'matched').length
  return [
    { value: 'all', label: 'Все', count: total },
    { value: 'matched', label: 'Подобраны', count: matched },
    { value: 'pending', label: props.scenario === 'completed' ? 'Вне счёта' : 'В подборе', count: total - matched },
  ] as const
})

const filteredItems = computed(() => {
  const term = query.value.trim().toLowerCase()
  return props.items.filter(item => {
    if (filter.value !== 'all' && item.status !== filter.value) return false
    if (!term) return true

    const fields = received.value ? [item.clientName] : [item.clientName, item.supplierName, item.supplierSku]
    return fields.some(field => field?.toLowerCase().includes(term))
  })
})

const sortedItems = computed(() => sortItems(filteredItems.value, sort.value))
const resultCount = computed(() => filteredItems.value.length)
const pageCount = computed(() => Math.ceil(resultCount.value / pageSize.value))
const start = computed(() => (firstPage.value - 1) * pageSize.value)
const end = computed(() => Math.min(lastPage.value * pageSize.value, resultCount.value))
const visibleItems = computed(() => sortedItems.value.slice(start.value, end.value))
const nextCount = computed(() => Math.min(pageSize.value, resultCount.value - end.value))

function resetFilters() {
  filter.value = 'all'
  query.value = ''
}

function setPage(page: number) {
  firstPage.value = page
  lastPage.value = page
}

function scrollTo(element?: Element) {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches
  element?.scrollIntoView({ block: 'start', behavior: reducedMotion ? 'instant' : 'smooth' })
}

async function goToPage(page: number) {
  setPage(page)
  await nextTick()
  scrollTo(section.value)
}

async function toggleRows() {
  if (!nextCount.value) {
    setPage(firstPage.value)
    return
  }

  const firstNewIndex = visibleItems.value.length
  lastPage.value++
  await nextTick()
  scrollTo(rows.value?.rows[firstNewIndex])
}

watch(received, () => {
  sort.value = null
  resetFilters()
})

watch([query, filter, sort, pageSize, received, resultCount], () => setPage(1))
</script>

<template>
  <section ref="section" class="panel mt-4 overflow-hidden sm:mt-5" aria-labelledby="items-heading">
    <div class="tools flex flex-wrap items-center gap-x-6 gap-y-3 px-4 sm:px-6">
      <h2 id="items-heading">Позиции заявки</h2>
      <div v-if="!received" class="filters flex items-stretch gap-5 self-stretch" role="group" aria-label="Фильтр по подбору">
        <button v-for="tab in filters" :key="tab.value" :aria-pressed="filter === tab.value"
          class="flex items-center gap-1.5 border-b-2 border-transparent text-sm font-medium whitespace-nowrap text-muted hover:text-ink active:text-accent-dark aria-pressed:border-accent aria-pressed:text-ink"
          @click="filter = tab.value">
          {{ tab.label }} <span class="font-mono text-[.8125rem] font-medium text-muted">{{ tab.count }}</span>
        </button>
      </div>
      <div class="toolbar flex grow items-center justify-end gap-3 sm:gap-4">
        <label class="flex min-w-0 grow items-center gap-2 rounded-lg border border-[#d4d9e0] px-3 py-2 text-muted transition-colors focus-within:border-accent focus-within:ring-2 focus-within:ring-accent-soft lg:max-w-56">
          <Icon name="search" class="size-4.5" />
          <input v-model="query" type="search" aria-label="Поиск по позициям" placeholder="Поиск"
            class="w-full min-w-0 grow text-base text-ink outline-none! placeholder:text-muted sm:text-sm" />
        </label>
        <div v-if="items.length > pageSizes[0]" role="group" aria-label="Позиций на странице"
          class="flex shrink-0 items-center gap-1.5 text-sm text-muted">
          <span class="sm:hidden">По</span>
          <span class="hidden sm:inline">На странице</span>
          <div class="flex divide-x divide-line rounded-lg border border-[#d4d9e0]">
            <button v-for="size in pageSizes" :key="size"
              :aria-pressed="pageSize === size"
              :aria-label="`По ${size} позиций на странице`"
              class="size-9 font-medium first:rounded-l-[7px] last:rounded-r-[7px] hover:bg-surface hover:text-ink active:bg-line aria-pressed:bg-accent-soft aria-pressed:text-accent-dark"
              @click="pageSize = size">
              {{ size }}
            </button>
          </div>
        </div>
      </div>
    </div>
    <table v-if="visibleItems.length" class="w-full table-fixed text-left" aria-labelledby="items-heading">
      <ItemTableHead v-model="sort" :received="received" />
      <tbody id="order-rows" ref="rows">
        <ItemRow
          v-for="(item, index) in visibleItems"
          :key="item.id"
          :item="item"
          :scenario="scenario"
          :money="money"
          :class="{ reveal: index >= pageSize }"
          :style="{ '--delay': (index % pageSize) * 40 + 'ms' }"
        />
      </tbody>
    </table>
    <div v-else class="border-t border-line px-4 py-12 text-center" role="status">
      <p class="font-medium">Таких позиций не найдено</p>
      <button class="mt-3 text-sm font-medium text-accent-dark hover:underline" @click="resetFilters">
        Сбросить поиск и фильтр
      </button>
    </div>
    <div v-if="pageCount > 1" class="pagination border-t border-line px-4 py-3 text-sm sm:px-6">
      <p role="status" class="text-muted">
        {{ start + 1 }}–{{ end }} из {{ resultCount }}
      </p>
      <button
        v-if="nextCount || expanded"
        type="button"
        aria-controls="order-rows"
        :aria-expanded="expanded"
        class="more control flex min-h-10 items-center justify-center gap-2 px-5 font-medium"
        @click="toggleRows"
      >
        {{ nextCount ? `Показать ещё ${nextCount}` : 'Свернуть' }}
        <Icon name="down" class="size-4 motion-safe:transition-transform" :class="{ 'rotate-180': !nextCount }" />
      </button>
      <ItemPagination :page="lastPage" :page-count="pageCount" @change="goToPage" />
    </div>
  </section>
</template>

<style scoped>
.pagination {
  display: grid;
  grid-template-columns: 1fr auto 1fr;
  align-items: center;
  gap: .75rem;
}
.pagination nav { grid-column: 3; justify-self: end; }
.tools { min-height: 4.25rem; }
.toolbar { flex-basis: 19rem; }
.filters button { padding-top: 2px; }
.filters button[aria-pressed="true"] span { color: var(--color-accent-dark); }
@media (max-width: 63.99rem) {
  table, tbody { display: block; }
  .tools { padding-top: 1rem; }
  .filters { order: 1; width: 100%; }
  .filters button { min-height: 2.75rem; }
  .toolbar { flex-basis: 16rem; }
  .toolbar label { max-width: 18rem; }
  .tools:not(:has(.filters)) { padding-bottom: 1rem; }
}
@media (max-width: 48rem) {
  .pagination { display: flex; flex-wrap: wrap; justify-content: space-between; }
  .more { order: -1; width: 100%; }
}
section, .reveal { scroll-margin-top: calc(var(--bar) + 1rem); }
@media (prefers-reduced-motion: no-preference) {
  .reveal { animation: reveal-row 360ms cubic-bezier(.2,.7,.3,1) var(--delay) backwards; }
}
@keyframes reveal-row {
  from { opacity: 0; transform: translateY(14px); }
  to { opacity: 1; transform: translateY(0); }
}
@media (max-width: 36rem) {
  .toolbar { flex-basis: 100%; }
  .toolbar label { max-width: none; }
  .filters { justify-content: space-between; flex-wrap: wrap; gap: 0 .375rem; }
  .filters button { font-size: .8125rem; gap: .25rem; }
}
@media (max-width: 22rem) {
  .filters button, .filters button span { font-size: .75rem; }
}
</style>
