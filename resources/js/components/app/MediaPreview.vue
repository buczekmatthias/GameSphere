<script setup lang="ts">
import Preview from '@/components/app/Preview.vue';
import { Media } from '@/types';

defineProps<{
    media: Media[];
}>();
</script>

<template>
    <div class="flex flex-wrap gap-1.5">
        <template v-for="item in media" :key="item.filename">
            <Preview :item />
        </template>
    </div>
</template>
