<script setup lang="ts">
import { buttonVariants } from '@/components/ui/button';
import { cn } from '@/lib/utils';
import { RouteDefinition } from '@/wayfinder';
import { router } from '@inertiajs/vue3';
import { HTMLAttributes } from 'vue';

const props = withDefaults(
    defineProps<{
        class?: HTMLAttributes['class'];
        href: RouteDefinition<'delete'>;
        as?: 'button' | 'text';
        data?: any;
    }>(),
    {
        as: () => 'button',
    },
);

const confirmBeforeAction = () => {
    if (confirm('Are you sure you want to delete this?')) {
        router.visit(props.href.url, {
            method: 'delete',
            data: props.data,
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <button
        :class="cn(as === 'button' ? buttonVariants({ variant: 'destructive' }) : 'text-destructive text-sm', props.class)"
        @click="confirmBeforeAction"
    >
        <slot>Delete</slot>
    </button>
</template>
