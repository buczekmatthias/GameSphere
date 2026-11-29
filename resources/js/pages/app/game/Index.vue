<script setup lang="ts">
import ContentWithFallback from '@/components/app/ContentWithFallback.vue';
import Game from '@/components/app/Game.vue';
import GamesListFilter, { FilterData } from '@/components/app/game/GamesListFilter.vue';
import SearchHeaderText from '@/components/app/game/SearchHeaderText.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import PaginatedContent from '@/components/app/PaginatedContent.vue';
import GameSkeleton from '@/components/fallbacks/GameSkeleton.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import AppLayout from '@/layouts/AppLayout.vue';
import gamesRoutes from '@/routes/games';
import { BreadcrumbItem, Game as GameType, Pagination } from '@/types';
import { Deferred, Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

export interface SearchData {
    title?: string;
    released_after?: string;
    released_before?: string;
    genre?: string;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Games',
        href: gamesRoutes.index(),
    },
];

defineProps<{
    games?: Pagination & { data: GameType[] };
    genres?: string[];
}>();

const title = ref<string>('');
const searchConditions = ref<FilterData>({
    released_after: '',
    released_before: '',
    genre: '',
});

const searchEntries = () => {
    let data: Partial<SearchData> = {};

    if (title.value) data.title = title.value;

    data = {
        ...data,
        ...Object.entries(searchConditions.value)
            .filter(([, value]) => value !== null && value !== undefined && value !== '')
            .reduce((acc, [key, value]) => ({ ...acc, [key]: value }), {}),
    };

    router.reload({ only: reloadOnly, data });
};

const reloadOnly = ['games'];

// const isQueried = computed(
//     (): boolean =>
//         ziggy.value.query.title !== undefined ||
//         ziggy.value.query.released_after !== undefined ||
//         ziggy.value.query.released_before !== undefined ||
//         ziggy.value.query.genre !== undefined,
// );
</script>

<template>
    <Head title="Games" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer class="mx-auto flex max-w-5xl flex-col gap-4">
            <div class="ml:grid-cols-[1fr_auto_auto] grid grid-cols-2 gap-2">
                <Input type="text" v-model="title" class="max-ml:col-span-full" placeholder="Game title" @keyup.enter="searchEntries" />
                <GamesListFilter @update-search-conditions="searchConditions = $event" :genres />
                <Button type="submit" @click="searchEntries"> Search </Button>
            </div>
            <Deferred data="games">
                <template #fallback>
                    <GameSkeleton />
                </template>

                <SearchHeaderText :total="games!.meta.total" :query="{}" />
                <ContentWithFallback :has-value="games!.data.length > 0">
                    <PaginatedContent container-class="games-grid" :pagination="games!" :reload-only pagination-position="bottom">
                        <Game v-for="game in games!.data" :key="game.title" :game />
                    </PaginatedContent>
                </ContentWithFallback>
            </Deferred>
        </MainContainer>
    </AppLayout>
</template>
