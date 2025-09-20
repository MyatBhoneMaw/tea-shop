<template>
    <div class="grid grid-cols-12 min-h-screen">
        <div class="col-span-2 border-r border-r-cyan-900 bg-blue-500">
            <Aside></Aside>
        </div>
        <div class="coll-span-10">
            <slot></slot>
        </div>
    </div>
</template>

<script setup>
import Aside from './aside.vue';
</script>