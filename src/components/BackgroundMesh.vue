<script setup lang="ts">
import { onMounted, onUnmounted, shallowRef, triggerRef } from 'vue'

const mesh: [edgeOffset: number, y: number, links: number[]][] = [
  [-18, 0, []], [80, 67, [0]], [33, 118, [0, 1]], [147, 144, [1, 2]],
  [210, 54, [1, 3]], [318, 115, [3, 4]], [238, 223, [3, 5]],
  [-12, 202, [2]], [94, 260, [2, 3, 7]], [166, 304, [3, 6, 8]],
  [21, 358, [7, 8]], [284, 354, [6, 9]], [217, 426, [9, 11]],
  [-24, 454, [10]], [65, 507, [10, 13]], [113, 434, [10, 12, 14]],
  [161, 565, [12, 14, 15]], [306, 529, [12, 16]],
  [36, 606, [13, 14, 16]], [101, 686, [16, 18]],
  [242, 644, [16, 17, 19]], [170, 746, [19, 20]],
  [-18, 800, [18, 19]], [295, 795, [20, 21]],
]

const motionQuery = window.matchMedia(
  '(min-width: 64rem) and (hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)',
)
const sides = ['left', 'right'] as const
const attractionRadius = 260

interface Point {
  x: number
  y: number
  originX: number
  originY: number
  links: number[]
  highlight: number
}

function makePoints(offset: number) {
  const points: Point[] = []
  for (let top = offset; top < window.innerHeight; top += 800) {
    const base = points.length
    for (const [x, y, links] of mesh) {
      points.push({
        x, y: top + y, originX: x, originY: top + y,
        links: links.map(index => base + index),
        highlight: 0,
      })
    }
  }
  return points
}

const edges = shallowRef<Record<string, Point[]>>({})
let pointer: { x: number; y: number } | null = null
let frame = 0

function animate() {
  frame = 0
  let moving = false
  let changed = false
  for (const side of sides) {
    const points = edges.value[side]
    const mouseX = pointer && side === 'right' ? window.innerWidth - pointer.x : pointer?.x
    for (const point of points) {
      const dx = (mouseX ?? -attractionRadius) - point.originX
      const dy = (pointer?.y ?? -attractionRadius) - point.originY
      const force = Math.max(0, 1 - Math.hypot(dx, dy) / attractionRadius) ** 2
      const x = point.originX + dx * force * .8
      const y = point.originY + dy * force * .8
      const distance = Math.abs(x - point.x) + Math.abs(y - point.y) + Math.abs(force - point.highlight)
      if (distance === 0) continue
      changed = true

      const step = distance < 0.1 ? 1 : 0.16
      point.x += (x - point.x) * step
      point.y += (y - point.y) * step
      point.highlight += (force - point.highlight) * step
      if (step < 1) moving = true
    }
  }
  if (changed) triggerRef(edges)
  if (moving) frame = requestAnimationFrame(animate)
}

function move(event?: PointerEvent) {
  pointer = event ? { x: event.clientX, y: event.clientY } : null
  if (!frame) frame = requestAnimationFrame(animate)
}

function reset() {
  move()
}

function stop() {
  window.removeEventListener('pointermove', move)
  document.documentElement.removeEventListener('pointerleave', reset)
  window.removeEventListener('blur', reset)
  cancelAnimationFrame(frame)
  frame = 0
}

function sync() {
  stop()
  edges.value = {}
  if (!motionQuery.matches) return
  edges.value = { left: makePoints(45), right: makePoints(-230) }
  window.addEventListener('pointermove', move)
  document.documentElement.addEventListener('pointerleave', reset)
  window.addEventListener('blur', reset)
}

onMounted(() => {
  motionQuery.addEventListener('change', sync)
  window.addEventListener('resize', sync)
  sync()
})
onUnmounted(() => {
  motionQuery.removeEventListener('change', sync)
  window.removeEventListener('resize', sync)
  stop()
})
</script>

<template>
  <div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
    <svg v-for="(points, side) in edges" :key="side" class="edge" :class="side">
      <g v-for="(point, i) in points" :key="i">
        <line v-for="j in point.links" :key="j"
          :x1="point.x" :y1="point.y" :x2="points[j].x" :y2="points[j].y"
          stroke="#b8c3d1" stroke-width=".9"
          :opacity=".46 + .45 * (point.highlight + points[j].highlight)" />
        <circle :cx="point.x" :cy="point.y"
          :r="(i % 4 === 2 ? 3 : 2) + point.highlight * 2"
          :opacity=".46 + point.highlight" :fill="i % 4 === 2 ? 'var(--color-accent)' : '#9baabd'" />
      </g>
    </svg>
  </div>
</template>

<style scoped>
.edge {
  position: absolute;
  top: 0;
  width: clamp(5vw, 50% - 37rem, 22rem);
  height: 100%;
  mask-image: linear-gradient(to right, black 20%, transparent 100%);
}
.right { right: 0; transform: scaleX(-1); }
</style>
