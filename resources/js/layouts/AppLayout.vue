<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import app from '@/routes/app';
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
                href: app.home(),
            },
            ...breadcrumbs,
        ]"
    >
        <slot />
    </AppLayout>
</template>
