<script setup lang="ts">
import { Pagination, PaginationMetaLink } from '@/types';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        pagination: Pagination;
        reloadOnly?: string[];
        align: 'start' | 'center' | 'end';
    }>(),
    {
        reloadOnly: () => [],
    },
);

const links = computed((): PaginationMetaLink[] => props.pagination.meta?.links.slice(1, -1));
</script>

<template>
    <div class="flex items-center gap-4" :class="{ 'self-start': align === 'start', 'self-center': align === 'center', 'self-end': align === 'end' }">
        <template v-for="(link, i) in links" :key="i">
            <template v-if="link.active || link.label === '...'">
                <p
                    class="pointer-events-none cursor-default"
                    :class="{
                        'bg-primary text-foreground rounded-md p-2': link.active,
                    }"
                >
                    {{ link.label }}
                </p>
            </template>
            <Link v-else :href="link.url" class="hover:bg-muted rounded-md p-2 duration-150" :only="reloadOnly">{{ link.label }}</Link>
        </template>
    </div>
</template>
