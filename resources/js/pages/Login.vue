<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Loader } from 'lucide-vue-next';

const form = useForm({
    email: '',
    password: '',
});

function submit() {
    form.post('/sign-in');
}
</script>

<template>
    <div>
        <div>
            <div>
                <label>Email</label>
                <input
                    v-model="form.email"
                    type="text"
                    class="border border-green-500"
                />
                <h1 class="text-red-500">
                    {{ form.errors.email }}
                </h1>
            </div>
            <div>
                <label>Password</label>
                <input
                    v-model="form.password"
                    type="password"
                    class="border border-green-500"
                />
                <h1 class="text-red-500">
                    {{ form.errors.password }}
                </h1>
            </div>
            <button
                @click="submit"
                :disabled="form.processing"
                class="bg-blue-500 p-1 text-white disabled:bg-red-500"
            >
                <Loader v-if="form.processing" class="animate-spin" />
                Login
            </button>
        </div>
    </div>
</template>
