<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

const props = defineProps<{
    products: Array<{
        id: number;
        name: string;
        description: string;
        price: number;
    }>;
}>();
</script>
<template>
    <div>
        <Link href="/products/create"> Create Product </Link>
        <ul class="space-y-2">
            <li v-for="product in props.products" :key="product.id">
                <div class="bg-blue-600 text-white">
                    <h1>{{ product.name }}</h1>
                    <h1>{{ product.description }}</h1>
                    <Link
                        :href="`/products/${product.id}/edit`"
                        class="text-yellow-500"
                    >
                        Edit
                    </Link>
                </div>
            </li>
        </ul>
    </div>
</template>
