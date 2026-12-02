p
<script setup lang="ts">
import DeleteActionLink from '@/components/app/DeleteActionLink.vue';
import FallbackContentAuthor from '@/components/app/FallbackContentAuthor.vue';
import ReportModal from '@/components/app/ReportModal.vue';
import TextLink from '@/components/TextLink.vue';
import { Accordion, AccordionContent, AccordionItem, AccordionTrigger } from '@/components/ui/accordion';
import { Card } from '@/components/ui/card';
import games from '@/routes/games';
import reviews from '@/routes/reviews';
import { Review } from '@/types';
import { Link } from '@inertiajs/vue3';
import { Star } from 'lucide-vue-next';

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
        <FallbackContentAuthor :user="review.user" v-if="showUser" />
        <p>{{ review.content }}</p>
        <div class="flex gap-4 text-sm">
            <p class="text-muted-foreground text-sm">{{ review.created_at }}</p>
            <template v-if="review.permissions.destroy">
                <DeleteActionLink :href="reviews.destroy({ review: review.slug })" />
                <Link :href="reviews.show({ review })" as="button">View</Link>
            </template>
            <ReportModal :contentId="review.slug" contentType="review" trigger-class="text-destructive text-sm" />
            <TextLink
                v-if="withLink && review.game"
                as="button"
                :href="games.show({ game: review.game.slug })"
                class="flex items-center gap-2 self-start"
            >
                View "{{ review.game.title }}" game
            </TextLink>
        </div>
        <Accordion type="single" class="w-full" collapsible>
            <AccordionItem value="rating">
                <AccordionTrigger class="cursor-pointer py-2 duration-150 hover:bg-slate-50/10 hover:px-2">
                    <div class="flex items-center gap-1.5">
                        <Star class="h-5" />
                        <span>{{ review.avg_rating }}</span>
                    </div>
                </AccordionTrigger>
                <AccordionContent>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1" v-for="[k, v] in Object.entries(review.ratings)" :key="k">
                            <p class="text-xs uppercase dark:text-slate-300/40">{{ k.replaceAll('_', ' ') }}</p>
                            <div class="flex items-center gap-1.5">
                                <Star class="mt-0.5 size-4" />
                                <p>{{ v }} / 5</p>
                            </div>
                        </div>
                    </div>
                </AccordionContent>
            </AccordionItem>
        </Accordion>
    </Card>
</template>
