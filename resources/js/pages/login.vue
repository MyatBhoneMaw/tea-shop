<template>
    <div
        class="min-h-screen bg-gradient-to-br from-green-100 to-green-300 flex items-center justify-center relative overflow-hidden">
        <!-- Animated background bubbles -->
        <div class="absolute w-full h-full z-0 overflow-hidden">
            <div class="animate-bubble w-20 h-20 bg-green-200 rounded-full absolute top-0 left-0 opacity-30"></div>
            <div
                class="animate-bubble w-32 h-32 bg-green-300 rounded-full absolute bottom-10 right-10 opacity-30 delay-200">
            </div>
            <div class="animate-bubble w-24 h-24 bg-white rounded-full absolute top-1/2 left-1/3 opacity-20 delay-500">
            </div>
        </div>

        <!-- Login card -->
        <div class="relative z-10 w-[400px] bg-white shadow-2xl rounded-xl p-8">
            <div class="text-center mb-6">
                <h1 class="text-3xl font-bold text-green-700">🍵</h1>
                <p class="text-green-500 text-2xl">Login</p>
            </div>

            <form @submit.prevent="login">
                <div class="mb-4 relative">
                    <input type="text" id="phone" placeholder=" " v-model="form.phone" autocomplete="off"
                        class="peer w-full border border-green-300 rounded-md px-4 py-2 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200" />
                    <label for="phone"
                        class="absolute left-3 top-2 text-green-600 text-sm transition-all peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-green-400 peer-focus:top-2 peer-focus:text-sm peer-focus:text-green-600">
                        Phone
                    </label>
                    <p v-if="message.phone" class="mt-2 text-sm text-red-500">{{ message . phone[0] }}</p>
                </div>

                <div class="mb-6 relative">
                    <input type="password" id="password" placeholder=" " v-model="form.password" autocomplete="off"
                        class="peer w-full border border-green-300 rounded-md px-4 py-2 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200" />
                    <label for="password"
                        class="absolute left-3 top-2 text-green-600 text-sm transition-all peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-green-400 peer-focus:top-2 peer-focus:text-sm peer-focus:text-green-600">
                        Password
                    </label>
                    <p v-if="message.password" class="mt-2 text-sm text-red-500">{{ message . password[0] }}</p>
                </div>

                <button :disabled="loading"
                    :class="['w-full bg-green-600 text-white py-2 rounded-md transition duration-300', loading ?
                        'opacity-50 cursor-not-allowed' : 'hover:bg-green-700'
                    ]">
                    {{ loading ? 'Logging in...' : 'Login' }}
                </button>

            </form>
        </div>
    </div>
    <!-- <pre>{{ form }}</pre> -->
</template>

<script setup>
    import {
        ref
    } from 'vue';
    import {
        post
    } from '@/utils/api';
    import {
        useRouter
    } from 'vue-router';
    import Swal from 'sweetalert2'
    import {
        useAuthStore
    } from '../src/stores/useAuthStore';
    const authstore = useAuthStore();
    const router = useRouter();
    const loading = ref(false);
    const form = ref({
        phone: '',
        password: ''
    });
    const message = ref({
        phone: '',
        password: ''
    })
    const login = async () => {
        loading.value = true;
        try {
            const data = await post('/login', form.value);
            authstore.setUser(data);
            const Toast = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 1800,
                timerProgressBar: true,
                background: "#333", // 333 //10B981
                color: "#fff",
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });

            Toast.fire({
                icon: "success",
                title: "Login Successfully"
            });
            router.push('/');
        } catch (error) {
            if (error.response) {
                message.value.phone = error.response.data.errors?.phone || '';
                message.value.password = error.response.data.errors?.password || '';
                if (error.response.data.message && !error.response.data.errors) {
                    Swal.fire({
                        title: 'Login Failed',
                        text: error.response.data.message,
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    });
                }
            }
        } finally {
            loading.value = false;
        }
    };
</script>



<style scoped>
    @keyframes bubble {
        0% {
            transform: translateY(0) scale(1);
        }

        50% {
            transform: translateY(-30px) scale(1.1);
        }

        100% {
            transform: translateY(0) scale(1);
        }
    }

    .animate-bubble {
        animation: bubble 6s ease-in-out infinite;
    }

    .delay-200 {
        animation-delay: 2s;
    }

    .delay-500 {
        animation-delay: 5s;
    }
</style>
