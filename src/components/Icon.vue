<script setup lang="ts">
const paths = {
  up: 'M12 20V4m-7 7 7-7 7 7',
  down: 'm6 9 6 6 6-6',
  check: 'm5 12 4.5 4.5L19 7',
  close: 'm6 6 12 12M18 6 6 18',
  download: 'M12 3v12m-5-5 5 5 5-5M4 15v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4',
  clock: 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0M12 6.5V12l3.5 2',
  building: 'M2 21h20M5 21V4a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v17m0-12h3a1 1 0 0 1 1 1v11M9 7h3m-3 4h3m-3 4h3m-2 6v-2',
  sliders: 'M3 7h3m5 0h10M3 17h10m5 0h3M11 7a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0m7 10a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0',
  search: 'M17.5 10.5a7 7 0 1 1-14 0 7 7 0 0 1 14 0M16 16l5 5',
  info: 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0M12 11v5m0-9v.3',
}
defineProps<{ name: keyof typeof paths }>()
</script>

<template>
  <svg aria-hidden="true" width="20" height="20" class="shrink-0" viewBox="0 0 24 24" fill="none"
    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
    <path :d="paths[name]" />
  </svg>
</template>
