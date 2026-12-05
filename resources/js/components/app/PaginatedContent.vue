<script setup lang="ts">
import Pagination from '@/components/app/Pagination.vue';
import { Pagination as PaginationType } from '@/types';

withDefaults(
    defineProps<{
        pagination: PaginationType;
        reloadOnly?: string[];
        paginationPosition?: 'top' | 'bottom';
        containerClass?: string;
        align?: 'start' | 'center' | 'end';
    }>(),
    {
        reloadOnly: () => [],
        paginationPosition: () => 'top',
        containerClass: () => 'flex flex-col gap-4',
        align: () => 'center',
    },
);
</script>

<template>
    <div :class="containerClass">
        <Pagination
            v-if="pagination?.links && pagination?.meta?.last_page !== 1"
            :pagination="pagination"
            :reload-only="reloadOnly"
            :class="paginationPosition === 'top' ? 'order-first' : 'order-last'"
            :align
        />
        <slot />
    </div>
</template>
