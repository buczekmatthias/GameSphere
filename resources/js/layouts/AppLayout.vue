<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import { home } from '@/routes';
import type { BreadcrumbItemType } from '@/types';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            {
                title: 'Home',
                href: home(),
            },
            ...breadcrumbs,
        ]"
    >
        <slot />
    </AppLayout>
</template>
