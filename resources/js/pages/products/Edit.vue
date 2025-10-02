<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { useForm } from '@inertiajs/vue3';
import { Loader } from 'lucide-vue-next';

const props = defineProps<{
    product: {
        id: number;
        name: string;
        description: string;
        price: number;
    };
}>();

const form = useForm({
    name: props.product.name,
    description: props.product.description,
    price: props.product.price,
});

function submit() {
    form.put(`/products/${props.product.id}`);
}
</script>

<template>
    <div class="h-screen bg-gray-300 p-5">
        <div>Edit</div>

        <form @submit.prevent="submit" class="mt-5 space-y-4">
            <div>
                <Label>Name</Label>
                <Input v-model="form.name" class="mt-2" />
                <span class="text-red-500">
                    {{ form.errors.name }}
                </span>
            </div>
            <div>
                <Label>Description</Label>
                <Textarea v-model="form.description" class="mt-2" />
                <span class="text-red-500">
                    {{ form.errors.description }}
                </span>
            </div>

            <div>
                <Label>Price</Label>
                <Input v-model="form.price" class="mt-2" />
                <span class="text-red-500">
                    {{ form.errors.price }}
                </span>
            </div>
            <Button :disabled="form.processing" type="submit">
                <Loader v-if="form.processing" class="animate-spin" />
                <span v-if="form.processing"> Saving changes ...</span>
                <span v-else>Save Changes</span>
            </Button>
        </form>
    </div>
</template>
