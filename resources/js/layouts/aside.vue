<template>
  <aside class="h-full flex flex-col items-center bg-gray-900 text-white transition-all duration-300 ease-in-out">
    <div class="w-full relative border-b border-gray-800 py-4 px-2">
      <div v-if="hide" class="text-xl font-semibold tracking-wide text-white px-2">
        🍵 Tea Shop
      </div>
      <div v-else class="flex justify-center">
        <span class="text-3xl" title="Tea Shop">🍵</span>
      </div>

      <button
        class="absolute top-2 right-2 p-2 rounded-md bg-gray-800 hover:bg-gray-700 transition-colors duration-200"
        @click="$emit('toggle')"
      >
        <span class="text-xl">{{ hide ? '⬅️' : '🍵' }}</span>
      </button>
    </div>

    <div class="mt-4 w-full flex-1">
      <div v-if="hide" class="flex flex-col gap-2 px-4">
        <router-link
          v-for="(d, i) in data"
          :key="i"
          :to="d.path"
          class="flex items-center gap-3 px-4 py-2 rounded-md hover:bg-gray-700 transition-all duration-200"
          :class="{
            'bg-purple-600 text-white': active === d.slug,
            'text-gray-300': active !== d.slug
          }"
        >
          <span class="text-xl">{{ d.icon }}</span>
          <span class="font-medium">{{ d.name }}</span>
        </router-link>
      </div>

      <div v-else class="flex flex-col items-center gap-4">
        <router-link
          v-for="(d, i) in data"
          :key="i"
          :to="d.path"
          @click="$emit('toggle')"  
          class="p-3 rounded-md hover:bg-gray-700 transition-all duration-200 relative group"
          :class="{
            'bg-purple-600 text-white': active === d.slug,
            'text-gray-300': active !== d.slug
          }"
          :title="d.name"
        >
          <span class="text-xl">{{ d.icon }}</span>

          <!-- Tooltip -->
          <div
            class="absolute left-full ml-2 opacity-0 group-hover:opacity-100 bg-black text-white text-sm rounded px-2 py-1 whitespace-nowrap transition-opacity duration-300 z-10"
          >
            {{ d.name }}
          </div>
        </router-link>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { ref, watchEffect } from 'vue'
import { useRoute } from 'vue-router'


const props = defineProps({
  hide: Boolean,
})
defineEmits(['toggle'])

const data = ref([
  { name: 'Home Page', path: '/', slug: 'home', icon: '🏠' },
  { name: 'Table', path: '/table', slug: 'table', icon: '📊' },
])

const active = ref('')
const route = useRoute()

watchEffect(() => {
  const matched = data.value.find((item) => item.path === route.path)
  active.value = matched ? matched.slug : ''
})
</script>
