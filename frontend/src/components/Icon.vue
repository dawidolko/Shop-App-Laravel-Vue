<!-- The few signs of the interface, drawn as lines. They only decorate: the text beside or behind them says the rest. -->
<template>
  <svg viewBox="0 0 24 24" :width="size" :height="size" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true" focusable="false">
    <path v-for="path in shapes[name]" :key="path" :d="path" />
  </svg>
</template>

<script setup>
defineProps({ name: { type: String, required: true }, size: { type: Number, default: 22 } });

const shapes = {
  search: ["M10.5 4a6.5 6.5 0 1 1 0 13a6.5 6.5 0 0 1 0-13", "M15.5 15.5 21 21"],
  cart: ["M2.5 4H6l2.4 11H19l2-8H6.7", "M9.5 19.5h.01M17.5 19.5h.01"],
  close: ["M5 5l14 14M19 5 5 19"],
  menu: ["M3 6h18M3 12h18M3 18h18"],
  sun: ["M12 8a4 4 0 1 1 0 8a4 4 0 0 1 0-8", "M12 2.5v1M12 20.5v1M2.5 12h1M20.5 12h1M5.3 5.3l.7.7M18 18l.7.7M18.7 5.3l-.7.7M6 18l-.7.7"],
  moon: ["M20 14.5A8.5 8.5 0 0 1 9.5 4 8.5 8.5 0 1 0 20 14.5z"],
  plus: ["M12 5v14M5 12h14"],
  minus: ["M5 12h14"],
  check: ["M4.5 12.5l5 5L20 7"],
  back: ["M15 5l-7 7 7 7"],
  next: ["M9 5l7 7-7 7"],
  filter: ["M3 7h11M18 7h3M3 17h3M10 17h11", "M16 4.8v4.4M8 14.8v4.4"],
};
</script>
