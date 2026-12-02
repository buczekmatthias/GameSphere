<script setup lang="ts">
import Comment from '@/components/app/comment/DiscussionComment.vue';
import Discussion from '@/components/app/Discussion.vue';
import Game from '@/components/app/Game.vue';
import Genre from '@/components/app/Genre.vue';
import PaginatedContent from '@/components/app/PaginatedContent.vue';
import Review from '@/components/app/Review.vue';
import type {
    DiscussionComment,
    Discussion as DiscussionType,
    Game as GameType,
    Genre as GenreType,
    Pagination,
    Review as ReviewType,
} from '@/types';
import { computed } from 'vue';

const props = defineProps<{
    type: 'created_games' | 'games' | 'genres' | 'reviews' | 'discussions' | 'comments';
    content: Pagination & { data: GameType[] | GenreType[] | ReviewType[] | DiscussionType[] | DiscussionComment[] };
}>();

const games = computed(() => props.content.data as GameType[]);
const genres = computed(() => props.content.data as GenreType[]);
const reviews = computed(() => props.content.data as ReviewType[]);
const discussions = computed(() => props.content.data as DiscussionType[]);
const comments = computed(() => props.content.data as DiscussionComment[]);

const reloadOnly: string[] = ['content'];
</script>

<template>
    <div class="flex flex-col gap-4">
        <template v-if="content.data.length > 0">
            <PaginatedContent :pagination="content" :reload-only>
                <template v-if="['created_games', 'games'].includes(type)">
                    <div class="games-grid">
                        <Game v-for="game in games" :key="game.title" :game />
                    </div>
                </template>

                <template v-else-if="type === 'genres'">
                    <div class="flex flex-col gap-4">
                        <Genre v-for="genre in genres" :key="genre.name" :genre />
                    </div>
                </template>

                <template v-else-if="type === 'reviews'">
                    <div class="flex flex-col gap-4">
                        <Review v-for="review in reviews" :key="review.slug" :review with-link :show-user="false" />
                    </div>
                </template>

                <template v-else-if="type === 'discussions'">
                    <div class="flex flex-col gap-4">
                        <Discussion v-for="discussion in discussions" :key="discussion.slug" :discussion :show-user="false" />
                    </div>
                </template>

                <template v-else-if="type === 'comments'">
                    <Comment v-for="comment in comments" :key="comment.slug" :comment />
                </template>
            </PaginatedContent>
        </template>

        <template v-else>
            <p class="max-md:self-center">There's nothing to be displayed here</p>
        </template>
    </div>
</template>
