<template>
    <layout>
        <div class="px-4 relative">
            <div class="">
                <div class="flex float-end py-4">
                    <button class="bg-green-400 px-4 py-2 rounded cursor-pointer" @click="showModal"> ➕
                        Create</button>
                </div>
                <div class="py-20">
                    <table class="w-full table-fixed text-cyan-300 rounded bg-gray-900">
                        <thead>
                            <tr class="text-purple-500">
                                <th class="w-1/5 py-4 px-6 text-left font-bold uppercase">No</th>
                                <th class="w-1/5 py-4 px-6 text-left font-bold uppercase">Name</th>
                                <th class="w-1/5 py-4 px-6 text-left font-bold uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(data, i) in tables" :key="i">
                                <td class="py-4 px-6 border-b border-gray-700">{{ i + 1 }}</td>
                                <td class="py-4 px-6 border-b border-gray-700">{{ data . name }}</td>
                                <td class="py-4 px-6 border-b border-gray-700">
                                    <div class="flex space-x-2">
                                        <router-link
                                            class="text-blue-400 hover:text-blue-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25"
                                                viewBox="0 0 256 256">
                                                <path fill="currentColor"
                                                    d="M224 128v80a16 16 0 0 1-16 16H48a16 16 0 0 1-16-16V48a16 16 0 0 1 16-16h80a8 8 0 0 1 0 16H48v160h160v-80a8 8 0 0 1 16 0m5.66-58.34l-96 96A8 8 0 0 1 128 168H96a8 8 0 0 1-8-8v-32a8 8 0 0 1 2.34-5.66l96-96a8 8 0 0 1 11.32 0l32 32a8 8 0 0 1 0 11.32m-17-5.66L192 43.31L179.31 56L200 76.69Z" />
                                            </svg>
                                        </router-link>

                                        <button class="text-red-600 hover:text-red-800" @click="userDelete(data.id)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25"
                                                viewBox="0 0 256 256">
                                                <g fill="currentColor">
                                                    <path d="M200 56v152a8 8 0 0 1-8 8H64a8 8 0 0 1-8-8V56Z"
                                                        opacity="0.2" />
                                                    <path
                                                        d="M216 48h-40v-8a24 24 0 0 0-24-24h-48a24 24 0 0 0-24 24v8H40a8 8 0 0 0 0 16h8v144a16 16 0 0 0 16 16h128a16 16 0 0 0 16-16V64h8a8 8 0 0 0 0-16M96 40a8 8 0 0 1 8-8h48a8 8 0 0 1 8 8v8H96Zm96 168H64V64h128Zm-80-104v64a8 8 0 0 1-16 0v-64a8 8 0 0 1 16 0m48 0v64a8 8 0 0 1-16 0v-64a8 8 0 0 1 16 0" />
                                                </g>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div v-if="modal" class="flex items-center justify-center">
                <div class="bg-gray-600 text-white rounded py-3 px-3">
                    <form @submit.prevent="createTable()">
                        <h3 class="bg-gray-500 text-center py-2 rounded">Create Table</h3>
                        <div class="py-4">
                            <input type="text" name="table" id="table" placeholder="Add Table"
                                v-model="form.tableName"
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
    import {
        post,
        get
    } from '../utils/api';
    import layout from '../layouts/layout.vue';

    const form = ref({
        tableName: ''
    });
    const tables = ref([]);
    const modal = ref(false);
    const showModal = () => {
        modal.value = !modal.value;
    }
    const getTable = async () => {
        try {
            const data = await get('table');
            tables.value = data
            console.log('this is data', data);
        } catch (response) {
            console.log(response.error)
        }
    }

    const createTable = async () => {
        try {
            const data = await post('table', form.value);
            modal.value = !modal.value
            getTable();
        } catch (response) {
            console.log(response.error);
        }
    }
    getTable();
</script>
