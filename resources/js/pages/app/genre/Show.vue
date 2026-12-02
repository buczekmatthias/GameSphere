<script setup lang="ts">
import CanInteract from '@/components/app/CanInteract.vue';
import Discussion from '@/components/app/Discussion.vue';
import FormActionTap from '@/components/app/FormActionTap.vue';
import Game from '@/components/app/Game.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import PaginatedContent from '@/components/app/PaginatedContent.vue';
import Heading from '@/components/Heading.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import discussionsRoutes from '@/routes/discussions';
import genres from '@/routes/genres';
import type { BreadcrumbItem, Discussion as DiscussionType, Game as GameType, Genre, Pagination } from '@/types';
import { Deferred, Head, Link } from '@inertiajs/vue3';
import { Gamepad2, MessageCircle, Plus, Star } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps<{
    genre: Genre;
    games?: Pagination & { data: GameType[] };
    discussions?: Pagination & { data: DiscussionType[] };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Genres',
        href: genres.index(),
    },
    {
        title: props.genre.shortName,
        href: genres.show({ genre: props.genre.name }),
    },
];

const description = computed((): string =>
    props.games && props.discussions
        ? `${props.games.meta.total} ${props.games.meta.total === 1 ? 'game' : 'games'} | ${props.discussions.meta.total} ${props.games.meta.total === 1 ? 'discusssion' : 'discusssions'}`
        : '',
);
</script>

<template>
    <Head :title="genre.name" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer class="mx-auto flex max-w-5xl flex-col gap-2">
            <div class="flex items-center justify-between gap-3">
                <Heading :title="genre.name" :description />
                <CanInteract>
                    <Link :href="genres.favorite({ genre: genre.slug })" method="post" :only="['genre']">
                        <Star class="size-6" :class="genre.is_user_favorite ? 'text-amber-300' : 'text-slate-200'" />
                    </Link>
                </CanInteract>
            </div>

            <Deferred data="games">
                <template #fallback></template>

                <template v-if="games">
                    <div class="flex flex-col gap-4 border-y py-4">
                        <div class="flex items-center gap-3">
                            <Gamepad2 class="mt-1 size-7" />
                            <p class="text-2xl font-semibold">Games</p>
                        </div>
                        <PaginatedContent :pagination="games" page-name="games" pagination-position="bottom">
                            <div class="games-grid">
                                <Game class="w-full shrink-0" v-for="game in games.data" :key="game.title" :game="game" />
                            </div>
                        </PaginatedContent>
                    </div>
                </template>
            </Deferred>

            <Deferred data="discussions">
                <template #fallback></template>

                <template v-if="discussions">
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-3">
                            <MessageCircle class="mt-1 size-7" />
                            <p class="mr-auto text-2xl font-semibold">Discussions</p>
                            <CanInteract>
                                <Link :href="discussionsRoutes.create({ type: 'genre', slug: genre.slug })">
                                    <FormActionTap>
                                        <Plus class="size-4" />
                                        Create discussion
                                    </FormActionTap>
                                </Link>
                            </CanInteract>
                        </div>
                        <PaginatedContent :pagination="discussions" page-name="discussions" pagination-position="bottom">
                            <div class="flex flex-col gap-2">
                                <Discussion v-for="discussion in discussions.data" :key="discussion.title" :discussion="discussion" />
                            </div>
                        </PaginatedContent>
                    </div>
                </template>
            </Deferred>
        </MainContainer>
    </AppLayout>
</template>
