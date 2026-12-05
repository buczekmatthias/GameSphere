p
<script setup lang="ts">
import DeleteActionLink from '@/components/app/DeleteActionLink.vue';
import FallbackContentAuthor from '@/components/app/FallbackContentAuthor.vue';
import ReportModal from '@/components/app/ReportModal.vue';
import TextLink from '@/components/TextLink.vue';
import { Card } from '@/components/ui/card';
import { userCanInteract } from '@/composables/useCanInteract';
import games from '@/routes/games';
import reviews from '@/routes/reviews';
import { Review } from '@/types';
import { Link } from '@inertiajs/vue3';
import { Gamepad2, Star } from 'lucide-vue-next';

withDefaults(
    defineProps<{
        review: Review;
        withLink?: boolean;
        showUser?: boolean;
    }>(),
    {
        showUser: true,
        withLink: false,
    },
);
</script>

<template>
    <Card class="gap-4">
        <div class="flex items-center justify-between gap-1">
            <div class="flex items-center gap-1.5">
                <Star class="h-5 fill-amber-400 text-amber-400" />
                <span class="text-sm">{{ review.avg_rating }}</span>
            </div>
            <p class="text-muted-foreground text-sm">{{ review.created_at }}</p>
        </div>
        <div class="grid grid-cols-[1fr_auto]">
            <FallbackContentAuthor :user="review.user" v-if="showUser" />
            <TextLink
                v-if="withLink && review.game"
                as="button"
                :href="games.show({ game: review.game.slug })"
                class="flex items-center gap-2 self-start"
            >
                <Gamepad2 />
                {{ review.game.title }}
            </TextLink>
            <ReportModal v-if="userCanInteract()" :contentId="review.slug" contentType="review" :showText="false" show-icon />
        </div>
        <p class="max-md:text-sm">{{ review.content }}</p>
        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-2" v-for="[k, v] in Object.entries(review.ratings)" :key="k">
                <p class="dark:text-muted-foreground text-xs uppercase">{{ k.replaceAll('_', ' ') }}</p>
                <div class="flex items-center gap-1">
                    <Star
                        class="size-4"
                        v-for="i in 5"
                        :key="i"
                        :class="{
                            'fill-amber-400 text-amber-400': i <= v,
                        }"
                    />
                </div>
            </div>
        </div>
        <div class="flex gap-4 text-sm">
            <template v-if="review.permissions.destroy">
                <DeleteActionLink :href="reviews.destroy({ review: review.slug })" />
                <Link :href="reviews.show({ review })" as="button">View</Link>
            </template>
        </div>
    </Card>
</template>
