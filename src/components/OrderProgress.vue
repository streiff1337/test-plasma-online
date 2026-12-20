<script setup lang="ts">
import { stages, type OrderStage } from '../domain/status'
import Icon from './Icon.vue'

const props = defineProps<{
  stage: OrderStage
  matched: number
  total: number
}>()

function isDone(index: number) {
  return index < props.stage.index || props.stage.id === 'completed'
}
</script>

<template>
  <section class="progress flex flex-col justify-between p-4 sm:px-6 sm:py-5" :data-stage="stage.id" aria-label="Ход обработки">
    <div aria-live="polite">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <h2>{{ stage.title }}</h2>
        <div v-if="stage.id === 'matching'" class="meter flex items-center gap-3 text-(--stage-color)" aria-hidden="true">
          <span class="flex skew-x-[-18deg] gap-0.5">
            <span v-for="i in total" :key="i" class="h-3.5 w-1.5" :class="i <= matched ? 'bg-current' : 'bg-line'" />
          </span>
          <span class="font-mono text-sm font-medium">{{ matched }}/{{ total }}</span>
        </div>
      </div>
      <p class="mt-2 max-w-[58ch] text-[.9375rem] leading-[1.5] text-balance text-muted">{{ stage.description }}</p>
      <p class="mt-1.5 text-sm leading-5 font-medium text-balance">{{ stage.action }}</p>
    </div>

    <ol class="steps mt-5 flex" aria-label="Этапы заявки">
      <li
        v-for="(step, index) in stages"
        :key="step.id"
        :aria-current="index === stage.index ? 'step' : undefined"
        :class="{ done: isDone(index) }"
      >
        <span class="node">
          <Icon v-if="isDone(index)" name="check" class="size-3.5 stroke-[2.75]" />
          <span v-else-if="index !== stage.index">{{ index + 1 }}</span>
        </span>
        <span>{{ step.label }}</span>
      </li>
    </ol>
  </section>
</template>

<style scoped>
.progress { container-type: inline-size; }
li {
  flex: 1;
  display: grid;
  grid-template-columns: 1.25rem 1fr;
  align-items: center;
  gap: .5rem;
  font-size: .875rem;
  color: var(--color-muted);
}
li:last-child { flex: none; }
li > :last-child { grid-column: 1 / -1; }
li:not(:last-child)::after {
  content: '';
  grid-area: 1 / 2;
  height: 1px;
  margin-right: .5rem;
  background: #d4dae2;
}
.node {
  display: grid;
  place-items: center;
  aspect-ratio: 1;
  font-size: .75rem;
  font-weight: 500;
  border: 1px solid #c9cfd8;
  border-radius: 50%;
}
.done { color: var(--color-ink); }
.done .node { color: white; background: var(--color-positive); border-color: transparent; }
li.done::after { background: var(--color-positive); }
li[aria-current] { color: var(--stage-color); font-weight: 600; }
li[aria-current]:not(.done) .node { background: currentColor; border-color: transparent; }
li[aria-current]:not(.done) .node::before { content: ''; width: .5rem; height: .5rem; border-radius: 50%; background: white; }
@container (width < 28rem) {
  .meter { display: none; }
  .steps { display: grid; grid-template-columns: 1fr 1.12fr; gap: .875rem .4rem; }
  li { font-size: .8125rem; gap: .375rem; }
  li > :last-child { grid-column: 2; }
  li:not(:last-child)::after { display: none; }
}
</style>
