<script setup lang="ts">
import { cn } from '@/lib/utils';
import { HTMLAttributes } from 'vue';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>

<template>
    <div
        class="grid items-center gap-3"
        :class="{
            'grid-cols-[auto_1fr]': $slots.leading,
            'grid-cols-[1fr_auto]': $slots.trailing,
            'grid-cols-[auto_1fr_auto]': $slots.leading && $slots.trailing,
        }"
    >
        <slot name="leading" />
        <div class="col-start-2" :class="cn('h-1 rounded-md bg-slate-400/30', props.class)"></div>
        <slot name="trailing" />
    </div>
</template>
