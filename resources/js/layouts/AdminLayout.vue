<script setup lang="ts">
import AppLayout from '@/layouts/app/AppHeaderLayout.vue';
import admin from '@/routes/admin';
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
                title: 'Dashboard',
                href: admin.dashboard(),
            },
            ...breadcrumbs,
        ]"
    >
        <slot />
    </AppLayout>
</template>
