<script setup lang="ts">
import Pagination from '@/components/app/Pagination.vue';
import { cn } from '@/lib/utils';
import { Pagination as PaginationType } from '@/types';
import { HTMLAttributes } from 'vue';

withDefaults(
    defineProps<{
        pagination: PaginationType;
        reloadOnly?: string[];
        paginationPosition?: 'top' | 'bottom';
        containerClass?: HTMLAttributes['class'];
        paginatorClass?: HTMLAttributes['class'];
    }>(),
    {
        reloadOnly: () => ['flash'],
        paginationPosition: () => 'top',
        containerClass: () => 'flex flex-col gap-4',
    },
);
</script>

<template>
    <div :class="containerClass">
        <Pagination
            v-if="pagination?.links && pagination?.meta?.last_page !== 1"
            :pagination="pagination"
            :reload-only="reloadOnly"
            :class="cn(paginatorClass, paginationPosition === 'top' ? 'order-first' : 'order-last')"
        />
        <slot />
    </div>
</template>
