<script setup lang="ts">
import FormActionTap from '@/components/app/FormActionTap.vue';
import MediaPreview from '@/components/app/MediaPreview.vue';
import TextLink from '@/components/TextLink.vue';
import games from '@/routes/games';
import genres from '@/routes/genres';
import users from '@/routes/users';
import { Game } from '@/types';
import { Dot } from '@lucide/vue';
import { Blocks, Calendar, Star, User } from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    game: Game;
}>();

const isGameDescriptionShort = ref<boolean>(props.game.description.length < 655);
const displayFullGameDescription = ref<boolean>(isGameDescriptionShort.value);
</script>

<template>
    <div class="flex flex-col gap-4">
        <h1 class="text-3xl">{{ game.title }}</h1>
        <div class="flex gap-y-2 text-sm max-lg:flex-col lg:items-center">
            <div class="flex flex-wrap items-center">
                <div class="flex items-center gap-2">
                    <Star class="size-4 fill-amber-400 text-amber-400" />
                    <p>{{ game.score || '0.0' }}</p>
                </div>
                <Dot class="text-muted-foreground" />
                <p>{{ game.reviews_count }} {{ game.reviews_count === 1 ? 'review' : 'reviews' }}</p>
            </div>
            <Dot class="text-muted-foreground max-lg:hidden" />
            <div class="flex flex-wrap items-center">
                <div class="flex items-center gap-2">
                    <Calendar class="mt-0.5 size-4" />
                    <TextLink :href="games.index()" :data="{ released_after: game.released_at, released_before: game.released_at }">
                        {{ game.released_at }}
                    </TextLink>
                </div>
                <Dot class="text-muted-foreground" />
                <div class="flex items-center gap-2 max-lg:col-span-full">
                    <User class="size-4" />
                    <TextLink :href="users.profile({ user: game.creator.username })">{{ game.creator.name }}</TextLink>
                </div>
                <Dot class="text-muted-foreground" />
                <div class="flex items-center gap-2">
                    <Blocks class="size-4" />
                    <TextLink :href="genres.show({ genre: game.genre })">{{ game.genre.name }}</TextLink>
                </div>
            </div>
        </div>
        <p class="text-sm leading-[165%]">
            <span :class="{ 'line-clamp-4 lg:line-clamp-12': !isGameDescriptionShort && !displayFullGameDescription }">{{ game.description }}</span>
            <FormActionTap @click="displayFullGameDescription = !displayFullGameDescription" v-if="!isGameDescriptionShort">
                Show {{ displayFullGameDescription ? 'less' : 'more' }}
            </FormActionTap>
        </p>
        <MediaPreview :media="game.media" v-if="game.media.length > 0" />
    </div>
</template>
