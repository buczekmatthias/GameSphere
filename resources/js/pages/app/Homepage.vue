<script setup lang="ts">
import Game from '@/components/app/Game.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import TabNavigation, { TabNavigationItem } from '@/components/app/TabNavigation.vue';
import GameSkeleton from '@/components/fallbacks/GameSkeleton.vue';
import { Skeleton } from '@/components/ui/skeleton';
import AppLayout from '@/layouts/AppLayout.vue';
import app from '@/routes/app';
import type { BreadcrumbItem, Game as GameType } from '@/types';
import { Deferred, Head } from '@inertiajs/vue3';
import { capitalize } from 'vue';

const props = defineProps<{
    games?: GameType[];
    activeType: string;
    types: TabNavigationItem[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: capitalize(props.activeType.replaceAll('_', ' ')),
        href: app.home({ type: props.activeType }),
    },
];
</script>

<template>
    <Head title="Homepage" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer>
            <Deferred data="games">
                <template #fallback>
                    <div class="flex flex-col items-start gap-4">
                        <Skeleton class="h-12 w-74" />
                        <GameSkeleton class="self-stretch" />
                    </div>
                </template>

                <template v-if="games">
                    <div class="flex flex-col items-start gap-4">
                        <TabNavigation :tabs="types" :active-tab="activeType" :reload-only="['activeType', 'games']" />
                        <template v-if="games.length > 0">
                            <div class="games-grid self-stretch">
                                <Game v-for="game in games" :key="game.title" :game />
                            </div>
                        </template>
                        <template v-else>
                            <p>Nothing to display here</p>
                        </template>
                    </div>
                </template>
            </Deferred>
        </MainContainer>
    </AppLayout>
</template>
