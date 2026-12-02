<script setup lang="ts">
import Game from '@/components/app/Game.vue';
import GamesListFilter from '@/components/app/game/GamesListFilter.vue';
import SearchHeaderText from '@/components/app/game/SearchHeaderText.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import PaginatedContent from '@/components/app/PaginatedContent.vue';
import GameSkeleton from '@/components/fallbacks/GameSkeleton.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import gamesRoutes from '@/routes/games';
import { BreadcrumbItem, Game as GameType, Pagination } from '@/types';
import { GameListSearchData } from '@/types/filters';
import { Deferred, Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Games',
        href: gamesRoutes.index(),
    },
];

const props = defineProps<{
    games?: Pagination & { data: GameType[] };
    genres?: string[];
    filters: GameListSearchData;
}>();

const searchConditions = ref<GameListSearchData>({
    title: props.filters.title || '',
    released_after: props.filters.released_after,
    released_before: props.filters.released_before,
    genre: props.filters.genre || '',
});

const reloadOnly = ['games', 'genres', 'filters'];

const isQueried = computed(
    (): boolean =>
        searchConditions.value.title !== undefined ||
        searchConditions.value.released_after !== undefined ||
        searchConditions.value.released_before !== undefined ||
        searchConditions.value.genre !== undefined,
);
</script>

<template>
    <Head title="Games" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer class="flex flex-col gap-4">
            <GamesListFilter v-model="searchConditions" :genres :reloadOnly />

            <Deferred data="games">
                <template #fallback>
                    <GameSkeleton :has-queries="isQueried" />
                </template>

                <template v-if="games">
                    <SearchHeaderText :total="games.meta.total" :filters />
                    <PaginatedContent
                        v-if="games.data.length > 0"
                        container-class="games-grid"
                        :pagination="games"
                        :reload-only
                        pagination-position="bottom"
                    >
                        <Game v-for="game in games.data" :key="game.title" :game />
                    </PaginatedContent>
                    <p v-else>Nothing to show</p>
                </template>
            </Deferred>
        </MainContainer>
    </AppLayout>
</template>
