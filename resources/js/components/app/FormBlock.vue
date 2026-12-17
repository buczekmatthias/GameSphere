<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { cn } from '@/lib/utils';
import { RouteDefinition } from '@/wayfinder';
import { Link } from '@inertiajs/vue3';
import { HTMLAttributes } from 'vue';

defineProps<{
    headerClass?: HTMLAttributes['class'];
    bodyClass?: HTMLAttributes['class'];
    footerClass?: HTMLAttributes['class'];
    cancelRoute?: RouteDefinition<'get'>;
    withoutCancel?: boolean;
}>();
</script>

<script setup lang="ts"></script>

<template>
    <div class="grid rounded-md border">
        <div :class="cn('bg-input/75 px-3 py-4 text-sm lg:px-4', headerClass, { hidden: !$slots.header })">
            <slot name="header" />
        </div>
        <div :class="cn('border-y px-3 py-5 lg:px-4', headerClass, { hidden: !$slots.body })">
            <slot name="body" />
        </div>
        <div
            :class="cn('grid gap-2 px-3 py-4 lg:justify-self-end lg:px-4', headerClass, { hidden: !$slots.footer, 'lg:grid-cols-2': !withoutCancel })"
        >
            <Button variant="outline" as-child v-if="!withoutCancel">
                <Link :href="cancelRoute" as="button">Cancel</Link>
            </Button>
            <slot name="footer" />
        </div>
    </div>
</template>
