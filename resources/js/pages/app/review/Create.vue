<script setup lang="ts">
import FormBlock from '@/components/app/FormBlock.vue';
import FormBox from '@/components/app/FormBox.vue';
import FormButton from '@/components/app/FormButton.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import InputError from '@/components/InputError.vue';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import games from '@/routes/games';
import reviews from '@/routes/reviews';
import type { BreadcrumbItem, Game, ReviewRatings } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';
import { Star } from 'lucide-vue-next';
import { capitalize, computed } from 'vue';

const props = defineProps<{
    game: Game;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Games',
        href: games.index(),
    },
    {
        title: props.game.title,
        href: games.show({ game: props.game.slug }),
    },
    {
        title: 'Create review',
        href: reviews.create({ game: props.game }),
    },
];

const newReviewForm = useForm({
    content: '',
    ratings: {
        gameplay: 0,
        graphics: 0,
        storyline: 0,
        replayability: 0,
        sound_and_music: 0,
        performance: 0,
    },
    game_slug: props.game.slug,
});

const isFormValid = computed(() => newReviewForm.content.length > 0 && Object.values(newReviewForm.ratings).every((i) => i > 0));

const submitForm = () => {
    if (isFormValid.value) {
        newReviewForm.submit(reviews.store());
    }
};
</script>

<template>
    <Head title="Create review" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer>
            <FormBlock :cancelRoute="games.show({ game: game.slug })">
                <template #header>
                    <HeadingSmall title="Create new review" />
                </template>
                <template #body>
                    <div class="grid gap-5">
                        <FormBox>
                            <Label html-for="content">Content</Label>
                            <Textarea id="content" v-model="newReviewForm.content" class="h-48 resize-none" />
                            <InputError :message="newReviewForm.errors.content" />
                        </FormBox>
                        <div class="flex flex-col gap-6">
                            <p class="text-lg">Ratings</p>
                            <div class="grid gap-6" style="grid-template-columns: repeat(auto-fill, minmax(150px, 1fr))">
                                <div class="flex flex-col gap-4" v-for="(k, ind) in Object.keys(newReviewForm.ratings)" :key="k">
                                    <p class="text-sm">{{ capitalize(k.replaceAll('_', ' ')) }}</p>
                                    <div class="flex gap-3">
                                        <Star
                                            v-for="i in 5"
                                            :key="i"
                                            @click="newReviewForm.ratings[k as keyof ReviewRatings] = i"
                                            class="size-5 cursor-pointer"
                                            :class="{
                                                'fill-amber-400 text-amber-400': i <= newReviewForm.ratings[k as keyof ReviewRatings],
                                            }"
                                        />
                                    </div>
                                    <InputError :message="newReviewForm.errors.ratings?.[ind]" />
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
                <template #footer>
                    <FormButton label="Add review" :is-processing="newReviewForm.processing" :disabled="!isFormValid" @click="submitForm" />
                </template>
            </FormBlock>
        </MainContainer>
    </AppLayout>
</template>
