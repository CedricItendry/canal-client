<script setup>
defineProps({
  message: { type: String, default: '' },
  type: { type: String, default: 'erreur' },
})
</script>

<template>
  <p v-if="message" :class="['alerte', 'alerte-' + type]">{{ message }}</p>
</template>