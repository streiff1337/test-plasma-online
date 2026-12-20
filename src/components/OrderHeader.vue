<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue'
import type { Order } from '../domain/order'
import type { Scenario } from '../domain/status'
import PayerDetails from './PayerDetails.vue'
import ScenarioSelect from './ScenarioSelect.vue'

defineProps<{ order: Order; badge: string; busy: boolean }>()
const scenario = defineModel<Scenario>({ required: true })
const compact = ref(false)
const collapseThreshold = 16
const expandThreshold = 5

function updateHeader() {
  if (window.scrollY > collapseThreshold) compact.value = true
  if (window.scrollY < expandThreshold) compact.value = false
}

onMounted(() => {
  updateHeader()
  window.addEventListener('scroll', updateHeader, { passive: true })
})
onUnmounted(() => window.removeEventListener('scroll', updateHeader))
</script>

<template>
  <header :class="{ compact }" :data-stage="scenario">
    <div class="wrap masthead">
      <div class="brand flex items-center gap-2">
        <img src="/zveno.svg" width="36" height="36" alt="" class="size-9 sm:size-10" />
        <span class="wordmark text-2xl font-bold tracking-[-.05em] sm:text-[1.75rem]">Звено</span>
        <span class="subtitle ml-3 hidden border-l border-line pl-5 text-sm text-muted md:block">
          Кабинет покупателя
        </span>
      </div>
      <PayerDetails :payer="order.payer" class="payer" />
      <div class="heading flex flex-wrap items-center gap-x-2 gap-y-2 sm:gap-x-3.5">
        <h1 id="order-title" tabindex="-1" class="leading-tight font-semibold tracking-[-.035em] outline-none">
          Заявка №{{ order.number }}
        </h1>
        <span class="badge">
          <span class="size-1.5 rounded-full bg-current"></span>{{ badge }}
        </span>
      </div>
      <ScenarioSelect v-model="scenario" :busy="busy" class="scenario" />
    </div>
  </header>
</template>

<style scoped>
header {
  --shift: clamp(.75rem, 4vw - 1.5rem, 3rem);
  --brand-width: 10rem;
  --payer-width: 17.5rem;
  --motion: 360ms cubic-bezier(.22, 1, .36, 1);
  position: sticky;
  top: 0;
  z-index: 30;
  pointer-events: none;
}
header::before {
  content: '';
  position: absolute;
  inset: 0 0 auto;
  height: var(--bar);
  background: white;
  border-bottom: 1px solid var(--color-line);
  pointer-events: auto;
  transition: box-shadow var(--motion);
}
.compact::before { box-shadow: 0 4px 18px #1a1e260d; }
.masthead {
  position: relative;
  display: grid;
  grid-template-areas: "brand payer" "heading scenario";
  grid-template-rows: var(--bar) 2.75rem;
  align-items: center;
  row-gap: 1.5rem;
  padding-bottom: 1.25rem;
}
.brand { grid-area: brand; }
.payer { grid-area: payer; justify-self: end; }
.heading { grid-area: heading; }
.scenario { grid-area: scenario; justify-self: end; }

.masthead > * { pointer-events: auto; }
.brand, .heading { justify-self: start; }
.brand, .heading, .scenario, .payer {
  transition: transform var(--motion), translate var(--motion), opacity 180ms;
}
.subtitle, .wordmark { transition: opacity 160ms; }
.heading h1 {
  font-size: clamp(1.5rem, 2.6vw, 2rem);
  transition: font-size var(--motion);
}
.compact .brand { transform: translateX(calc(-1 * var(--shift))); }
.compact .subtitle { opacity: 0; pointer-events: none; }
.compact .heading { translate: calc(var(--brand-width) - var(--shift)) 0; }
.compact .heading h1 { font-size: 1.25rem; }
.compact .scenario { translate: calc(-1 * var(--payer-width)) 0; }
@media (min-width: 40rem) {
  .compact .heading, .compact .scenario {
    transform: translateY(-5rem);
    transition: translate var(--motion), transform 360ms cubic-bezier(.44, 0, .22, 1);
  }
  .masthead { grid-template-columns: 1fr auto; }
  .heading { grid-column: 1 / -1; }
}
@media (min-width: 40rem) and (max-width: 69rem) {
  header { --payer-width: 3.25rem; }
  .payer :deep(.payer-name) {
    overflow: hidden;
    white-space: nowrap;
    max-width: 16rem;
    transition: max-width var(--motion), opacity 150ms;
  }
  .compact .payer :deep(.payer-name) { max-width: 0; opacity: 0; }
  .compact .payer { transform: translateX(.75rem); }
}
@media (min-width: 40rem) and (max-width: 52rem) {
  header { --brand-width: 3.5rem; }
  .compact .wordmark { opacity: 0; }
  .compact .heading { gap: .5rem; }
  .compact .heading h1 { font-size: 1.125rem; }
  .compact .badge { font-size: .75rem; padding-inline: .5rem; }
}
@media (max-width: 39.99rem) {
  .masthead {
    grid-template-areas: "brand scenario" "heading heading" "payer payer";
    grid-template-rows: var(--bar) 2.625rem auto;
    row-gap: .75rem;
    padding-bottom: 1.25rem;
  }
  .heading { padding-top: .75rem; }
  .heading h1 { font-size: clamp(1.25rem, 6.2vw, 1.5rem); }
  .heading .badge { font-size: .75rem; padding-inline: .5rem; }
  .payer { justify-self: start; }
  .compact .brand, .compact .payer { opacity: 0; visibility: hidden; pointer-events: none; }
  .compact .brand { transform: translateX(-2rem); }
  .compact .payer { transform: translateY(-1rem); }
  .brand, .payer { transition: transform var(--motion), opacity 160ms, visibility 160ms; }
  .compact .scenario, .compact .heading { translate: none; }
  .compact .heading {
    transform: translateY(-4.25rem);
    flex-direction: column;
    align-items: flex-start;
    gap: .125rem;
    padding: 0;
  }
  .compact .heading h1 { font-size: 1.0625rem; }
  .compact .badge { padding: 0; font-size: .75rem; background: transparent; gap: .375rem; }
}
@media (max-width: 23rem) {
  [data-stage="review"] .masthead { grid-template-rows: var(--bar) 4.75rem auto; }
  [data-stage="review"] .heading { align-self: start; }
  [data-stage="review"]:not(.compact) .heading { flex-direction: column; align-items: start; }
}
@media (prefers-reduced-motion: reduce) {
  header::before, .masthead *, .payer :deep(.payer-name) { transition: none !important; }
}
</style>
