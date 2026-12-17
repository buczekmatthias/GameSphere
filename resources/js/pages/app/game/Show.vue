<script setup lang="ts">
import CanInteract from '@/components/app/CanInteract.vue';
import Discussion from '@/components/app/Discussion.vue';
import FormActionTap from '@/components/app/FormActionTap.vue';
import GameDetails from '@/components/app/game/GameDetails.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import PaginatedContent from '@/components/app/PaginatedContent.vue';
import Review from '@/components/app/Review.vue';
import Heading from '@/components/Heading.vue';
import { Separator } from '@/components/ui/separator';
import { Skeleton } from '@/components/ui/skeleton';
import AppLayout from '@/layouts/AppLayout.vue';
import discussionsRoutes from '@/routes/discussions';
import games from '@/routes/games';
import reviewsRoutes from '@/routes/reviews';
import type { BreadcrumbItem, Discussion as DiscussionType, Game, Pagination, Review as ReviewType } from '@/types';
import { RouteDefinition } from '@/wayfinder';
import { Deferred, Head, Link } from '@inertiajs/vue3';
import { LucideIcon, Plus, Rss, Star } from 'lucide-vue-next';
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        game: Game;
        content?: Pagination & { data: ReviewType[] | DiscussionType[] };
        userLists?: { [key: string]: boolean };
        tab: 'reviews' | 'discussions';
    }>(),
    {
        userLists: () => ({}),
    },
);

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Games',
        href: games.index(),
    },
    {
        title: props.game.title,
        href: games.show({ game: props.game.slug }),
    },
];

const tabs: { [key: string]: LucideIcon } = {
    reviews: Star,
    discussions: Rss,
};

const reviews = computed(() => props.content?.data as ReviewType[]);
const discussions = computed(() => props.content?.data as DiscussionType[]);

const getAction = computed(
    (): RouteDefinition<any> =>
        props.tab === 'reviews' ? reviewsRoutes.create({ game: props.game }) : discussionsRoutes.create({ type: 'game', slug: props.game.slug }),
);
</script>

<template>
    <Head :title="game.title" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer>
            <GameDetails :game :user-lists />
            <Separator />
            <template v-if="game.is_released">
                <Deferred data="content">
                    <template #fallback>
                        <Skeleton class="h-12 w-2/3 md:w-1/4" />
                    </template>

                    <template v-if="content">
                        <div class="flex gap-4 max-lg:flex-col lg:items-center">
                            <div class="flex items-center gap-4">
                                <Link
                                    v-for="[name, icon] in Object.entries(tabs)"
                                    :key="name"
                                    :href="games.show({ game: game.slug, tab: name })"
                                    preserve-scroll
                                    :only="['content', 'tab']"
                                    class="flex items-center gap-1 border-b-4 p-2 capitalize"
                                    :class="{
                                        'border-b-primary pointer-events-none': name === tab,
                                        'hover:border-b-primary/50 border-b-transparent duration-150': name !== tab,
                                    }"
                                    as="button"
                                >
                                    <component :is="icon" class="mr-1"></component>
                                    {{ name }}
                                </Link>
                            </div>
                            <CanInteract>
                                <Link :href="getAction.url" class="lg:mb-2 lg:ml-auto">
                                    <FormActionTap>
                                        <Plus class="size-4" />
                                        Create {{ tab === 'reviews' ? 'review' : 'discussion' }}
                                    </FormActionTap>
                                </Link>
                            </CanInteract>
                        </div>
                        <Separator />
                        <template v-if="content.data.length > 0">
                            <PaginatedContent
                                :pagination="content"
                                :container-class="{
                                    'grid grid-cols-[repeat(auto-fill,minmax(400px,1fr))] gap-4': tab === 'reviews',
                                }"
                                paginator-class="col-span-full"
                            >
                                <template v-if="tab === 'reviews'">
                                    <Review v-for="review in reviews" :key="review.slug" :review />
                                </template>
                                <template v-else-if="tab === 'discussions'">
                                    <Discussion v-for="discussion in discussions" :key="discussion.slug" :discussion />
                                </template>
                            </PaginatedContent>
                        </template>
                        <template v-else>
                            <p>Nothing to show</p>
                        </template>
                    </template>
                </Deferred>
            </template>
            <template v-else>
                <template v-if="discussions?.length > 0">
                    <Heading
                        title="Game unreleased"
                        description="No reviews can be posted nor discussions created until release date listed above."
                        class="mb-0!"
                    />
                    <Discussion v-for="discussion in discussions" :key="discussion.slug" :discussion />
                </template>
                <template v-else>
                    <p>Nothing to show</p>
                </template>
            </template>
        </MainContainer>
    </AppLayout>
</template>
