<script setup lang="ts">
import FormBlock from '@/components/app/FormBlock.vue';
import FormBox from '@/components/app/FormBox.vue';
import FormButton from '@/components/app/FormButton.vue';
import CommentMedia from '@/components/app/game/create/GameMedia.vue';
import CommentTitle from '@/components/app/game/edit/GameTitle.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import InputError from '@/components/InputError.vue';
import Textarea from '@/components/ui/textarea/Textarea.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import discussions from '@/routes/discussions';
import games from '@/routes/games';
import genres from '@/routes/genres';
import type { BreadcrumbItem, Game, Genre } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';
import { capitalize, computed } from 'vue';

const props = defineProps<{
    type: 'game' | 'genre';
    item: Game | Genre;
}>();

const isGameType = computed(() => props.type === 'game');
const computedItem = computed(() =>
    isGameType.value
        ? { display: (props.item as Game).title, route: games.show({ game: props.item.slug }) }
        : { display: (props.item as Genre).name, route: genres.show({ genre: props.item }) },
);

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: capitalize(`${props.type}s`),
        href: isGameType.value ? games.index() : genres.index(),
    },
    {
        title: computedItem.value.display,
        href: computedItem.value.route,
    },
    {
        title: 'Create discussion',
        href: discussions.create({ type: props.type, slug: props.item.slug }),
    },
];

const newDiscussionForm = useForm({
    title: '',
    slug: props.item.slug,
    type: props.type,
    content: '',
    media: [],
});

const isFormValid = computed(() => newDiscussionForm.title.length > 0 && newDiscussionForm.content.length > 0);

const submitForm = () => {
    if (isFormValid.value) {
        newDiscussionForm.submit(discussions.store());
    }
};
</script>

<template>
    <Head title="Create discussion" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer>
            <FormBlock :cancel-route="computedItem.route">
                <template #header>
                    <HeadingSmall title="Create new discussion" />
                </template>
                <template #body>
                    <div class="grid gap-5">
                        <CommentTitle :error="newDiscussionForm.errors.title" v-model="newDiscussionForm.title" />
                        <FormBox id="description" label="Content">
                            <Textarea
                                id="description"
                                required
                                v-model="newDiscussionForm.content"
                                class="h-48 resize-none"
                                placeholder="Example content"
                            />
                            <InputError :message="newDiscussionForm.errors.content" />
                        </FormBox>
                        <CommentMedia :error="newDiscussionForm.errors.media" v-model="newDiscussionForm.media" />
                    </div>
                </template>
                <template #footer>
                    <FormButton label="Start discussion" :is-processing="newDiscussionForm.processing" :disabled="!isFormValid" @click="submitForm" />
                </template>
            </FormBlock>
        </MainContainer>
    </AppLayout>
</template>
