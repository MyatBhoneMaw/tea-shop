<template>
    <layout>
        <div class="px-4 relative">
            <div class="">
                <div class="flex float-end py-4">
                    <button class="bg-green-400 px-4 py-2 rounded cursor-pointer" @click="showModal"> ➕
                        Create</button>
                </div>
               <div class="py-20">
                hello   
               </div>
            </div>

            <div v-if="modal" class="flex items-center justify-center min-h-screen">
                <div class="bg-gray-600 text-white rounded py-3 px-3">
                    <form action="">
                        <h3 class="bg-gray-500 text-center py-2 rounded">Create Table</h3>
                        <div class="py-4">
                            <input type="text" name="table" id="table" placeholder="Add Table"
                                class="border border-gray-300 rounded-md py-2 px-3 text-white focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-200 transition duration-150 w-64" />
                        </div>
                        <div class="flex justify-center">
                            <button class="bg-gray-900 me-8 cursor-pointer py-2 px-2 rounded"
                                @click="showModal">Cancel</button>
                            <button class="bg-green-500 cursor-pointer  py-2 px-2 rounded">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </layout>
</template>

<script setup>
    import {
        ref
    } from 'vue';
    import layout from '../layouts/layout.vue';


    const modal = ref(false);
    const showModal = () => {
        modal.value = !modal.value;
    }
</script>
