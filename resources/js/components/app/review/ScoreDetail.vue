<script setup lang="ts">
import { ReviewRatings } from '@/types';
import { Star } from '@lucide/vue';

defineProps<{
    ratings: ReviewRatings;
}>();
</script>

<template>
    <div class="grid gap-4" style="grid-template-columns: repeat(auto-fill, minmax(150px, 1fr))">
        <div class="flex flex-col gap-2" v-for="[k, v] in Object.entries(ratings)" :key="k">
            <p class="dark:text-muted-foreground text-xs uppercase">{{ k.replaceAll('_', ' ') }}</p>
            <div class="flex items-center gap-1">
                <Star
                    class="size-4"
                    v-for="i in 5"
                    :key="i"
                    :class="{
                        'fill-amber-400 text-amber-400': i <= v,
                    }"
                />
            </div>
        </div>
    </div>
</template>
