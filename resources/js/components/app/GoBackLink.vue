<script setup lang="ts">
import { RouteDefinition } from '@/wayfinder';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

defineProps<{
    href: RouteDefinition<'get'>;
}>();
</script>

<template>
    <Link :href class="flex items-center gap-2 self-start hover:underline" as="button">
        <ArrowLeft class="size-5" />
        <slot />
    </Link>
</template>
