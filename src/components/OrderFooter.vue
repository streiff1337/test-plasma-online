<script setup lang="ts">
import Icon from './Icon.vue'

function backToTop() {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches
  document.getElementById('order-title')?.focus({ preventScroll: true })
  window.scrollTo({ top: 0, behavior: reducedMotion ? 'instant' : 'smooth' })
}
</script>

<template>
  <footer class="border-t border-line bg-white text-sm text-muted">
    <div class="wrap flex min-h-20 flex-col justify-center gap-2 py-5 pr-16 md:flex-row md:items-center md:justify-between md:gap-6 min-[87rem]:pr-0">
      <p>© 2026 Звено. Все права защищены.</p>
      <p>Учебные данные. Счёт не предназначен для оплаты.</p>
    </div>
    <button
      type="button"
      aria-label="Наверх"
      title="Наверх"
      class="back-to-top fixed z-20 grid size-11 place-items-center rounded-full bg-black text-white shadow-lg hover:bg-ink sm:size-12"
      @click="backToTop"
    >
      <Icon name="up" class="size-5 stroke-2" />
    </button>
  </footer>
</template>

<style scoped>
.back-to-top {
  right: max(clamp(1rem, 2vw, 2rem), env(safe-area-inset-right));
  bottom: calc(clamp(1rem, 2vw, 2rem) + env(safe-area-inset-bottom));
}
:global(header:not(.compact) ~ footer .back-to-top) {
  opacity: 0;
  visibility: hidden;
  transform: translateY(.5rem);
}
@media (prefers-reduced-motion: no-preference) {
  .back-to-top { transition: opacity .2s, visibility .2s, transform .2s, background-color .2s; }
  .back-to-top:hover { transform: translateY(-2px); }
}
</style>
