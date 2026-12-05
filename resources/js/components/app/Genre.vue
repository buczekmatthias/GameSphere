<script setup lang="ts">
import TextLink from '@/components/TextLink.vue';
import { Card } from '@/components/ui/card';
import genres from '@/routes/genres';
import { Genre } from '@/types';
import { Gamepad2, MessageCircle, Star } from 'lucide-vue-next';

defineProps<{
    genre: Genre;
}>();
</script>

<template>
    <Card
        class="grid gap-6 md:grid-cols-2"
        :class="genre?.is_user_favorite ? 'xl:grid-cols-[1fr_auto_auto_auto_auto]' : 'xl:grid-cols-[1fr_auto_auto_auto]'"
    >
        <p class="truncate text-xl max-xl:col-span-full">{{ genre.name }}</p>
        <div class="flex items-center gap-2 text-sm text-amber-400" v-if="genre.is_user_favorite">
            <Star class="size-5 fill-amber-400" />
            <p>Favorite</p>
        </div>
        <div class="flex items-center gap-2 text-sm">
            <Gamepad2 class="size-5" />
            <p>{{ genre.games_count }} {{ genre.games_count === 1 ? 'game' : 'games' }}</p>
        </div>
        <div class="flex items-center gap-2 text-sm">
            <MessageCircle class="size-5" />
            <p>{{ genre.discussions_count }} {{ genre.discussions_count === 1 ? 'discussion' : 'discussions' }}</p>
        </div>
        <TextLink :href="genres.show({ genre: genre.slug })" class="justify-self-start">View genre</TextLink>
    </Card>
</template>
