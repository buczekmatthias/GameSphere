<script setup lang="ts">
interface Props {
    title: string;
    description?: string;
    clampDescription?: boolean;
}

defineProps<Props>();
</script>

<template>
    <div class="mb-4 space-y-0.5">
        <h2 class="text-xl font-semibold tracking-tight">{{ title }}</h2>
        <p v-if="description" class="text-muted-foreground text-sm" :class="{ 'line-clamp-7': clampDescription || false }">
            {{ description }}
        </p>
    </div>
</template>
