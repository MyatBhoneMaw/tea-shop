<template>
  <div class="grid grid-cols-12 min-h-screen">
    <!-- Sidebar -->
    <div :class="[hide ? 'col-span-2' : 'w-[70px]']" class="transition-all duration-300">
      <Aside :hide="hide" @toggle="hide = !hide" />
    </div>

    <div class="col-span-10 p-6">
      <slot />
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import Aside from './Aside.vue'

const hide = ref(true) 
</script>
