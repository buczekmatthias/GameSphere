<script setup lang="ts">
import { RouteDefinition } from '@/wayfinder';
import { Method } from '@inertiajs/core';
import { Link } from '@inertiajs/vue3';

interface Props {
    href: RouteDefinition<any> | string;
    tabindex?: number;
    method?: Method;
    as?: string;
}

withDefaults(defineProps<Props>(), {
    as: 'button',
});
</script>

<template>
    <Link
        :href="typeof href === 'string' ? href : href.url"
        :tabindex="tabindex"
        :method="method"
        :as="as"
        class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
    >
        <slot />
    </Link>
</template>
