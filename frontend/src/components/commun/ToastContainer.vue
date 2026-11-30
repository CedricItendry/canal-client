<script setup>
import { useToastStore } from '../../stores/toast'
import { CheckCircle, AlertCircle } from 'lucide-vue-next'

const toastStore = useToastStore()
</script>

<template>
  <div class="toast-container">
    <TransitionGroup name="toast-list">
      <div 
        v-for="toast in toastStore.toasts" 
        :key="toast.id" 
        class="toast"
        :class="toast.type"
      >
        <CheckCircle v-if="toast.type === 'succes'" :size="20" />
        <AlertCircle v-if="toast.type === 'erreur'" :size="20" />
        <span>{{ toast.message }}</span>
      </div>
    </TransitionGroup>
  </div>
</template>

<style scoped>
.toast-container {
  position: fixed;
  top: 1rem;
  right: 1rem;
  z-index: 9999;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.toast {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 1rem 1.25rem;
  border-radius: 8px;
  font-weight: 500;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
  color: #fff;
}

/* Animation d'apparition */
.toast-list-enter-active,
.toast-list-leave-active {
  transition: all 0.3s ease;
}
.toast-list-enter-from,
.toast-list-leave-to {
  opacity: 0;
  transform: translateX(30px);
}

/* Couleurs */
.succes { background: #16a34a; }
.erreur { background: #dc2626; }

@media (max-width: 600px) {
  .toast-container {
    top: auto;
    bottom: 5rem; /* Au-dessus du menu mobile */
    left: 1rem;
    right: 1rem;
  }
}
</style>