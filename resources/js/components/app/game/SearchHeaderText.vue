<script setup lang="ts">
import { GameListSearchData } from '@/types/filters';
import { Diamond } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps<{
    total: number;
    filters: GameListSearchData;
}>();

const queriesCount = computed((): number => Object.keys(props.filters).length);
</script>

<template>
    <div class="col-span-full flex flex-col gap-2">
        <p class="text-2xl">{{ total }} {{ total === 1 ? 'result' : 'results' }}</p>
        <div class="text-muted-foreground flex flex-wrap items-center gap-2.5">
            <p v-if="filters.title">Contains "{{ filters.title }}"</p>
            <Diamond class="mt-0.5 size-2" v-if="filters.title && queriesCount > 1" />
            <p v-if="filters.genre">Genre: "{{ filters.genre }}"</p>
            <Diamond class="mt-0.5 size-2" v-if="(filters.released_after || filters.released_before) && filters.genre" />
            <template v-if="filters.released_after || filters.released_before">
                <p v-if="filters.released_after && !filters.released_before">After {{ filters.released_after }}</p>
                <p v-else-if="!filters.released_after && filters.released_before">Before {{ filters.released_before }}</p>
                <p v-else>Between {{ filters.released_after }} and {{ filters.released_before }}</p>
            </template>
        </div>
    </div>
</template>
