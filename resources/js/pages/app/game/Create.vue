<script setup lang="ts">
import FormBlock from '@/components/app/FormBlock.vue';
import FormButton from '@/components/app/FormButton.vue';
import GameGenre from '@/components/app/game/create/GameGenre.vue';
import GameMedia from '@/components/app/game/create/GameMedia.vue';
import GameReleasedAt from '@/components/app/game/create/GameReleasedAt.vue';
import GameThumbnail from '@/components/app/game/create/GameThumbnail.vue';
import GameDescription from '@/components/app/game/edit/GameDescription.vue';
import GameTitle from '@/components/app/game/edit/GameTitle.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import { constants } from '@/constants';
import AppLayout from '@/layouts/AppLayout.vue';
import games from '@/routes/games';
import type { BreadcrumbItem, Genre } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';
import { getLocalTimeZone, today } from '@internationalized/date';

defineProps<{
    genres: Genre[];
}>();

const form = useForm({
    title: '',
    description: '',
    thumbnail: null,
    media: [],
    released_at: today(getLocalTimeZone()).toString(),
    genre: '',
});

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Games',
        href: games.index(),
    },
    {
        title: 'Add new game',
        href: games.create(),
    },
];

const isFormValid = () => {
    return (
        form.title.length > 0 &&
        form.description.length >= constants.value.form.description.min_length &&
        form.thumbnail !== null &&
        form.released_at &&
        form.genre.length > 0
    );
};

const submitForm = () => {
    form.transform((data) => ({
        ...data,
        released_at: data.released_at.toString(),
    })).submit(games.store());
};
</script>

<template>
    <Head title="Add new game" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer>
            <FormBlock without-cancel>
                <template #header>
                    <HeadingSmall title="Create new game" />
                </template>
                <template #body>
                    <div class="grid gap-5">
                        <GameTitle :error="form.errors.title" v-model="form.title" />
                        <GameDescription :error="form.errors.description" v-model="form.description" />
                        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                            <GameThumbnail :error="form.errors.thumbnail" v-model="form.thumbnail" />
                            <GameMedia :error="form.errors.media" v-model="form.media" />
                        </div>
                        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                            <GameReleasedAt :error="form.errors.released_at" v-model="form.released_at" />
                            <GameGenre :error="form.errors.genre" v-model="form.genre" :genres />
                        </div>
                    </div>
                </template>
                <template #footer>
                    <FormButton label="Create game" :is-processing="form.processing" :disabled="!isFormValid()" @click="submitForm" />
                </template>
            </FormBlock>
        </MainContainer>
    </AppLayout>
</template>
