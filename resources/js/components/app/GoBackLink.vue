<script setup lang="ts">
import { RouteDefinition } from '@/wayfinder';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

defineProps<{
    href: RouteDefinition<any>;
}>();
</script>

<template>
    <Link :href class="self-start" as="button">
        <ArrowLeft class="size-5" />
    </Link>
</template>
