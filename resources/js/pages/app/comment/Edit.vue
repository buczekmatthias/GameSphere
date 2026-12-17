<script setup lang="ts">
import FormBlock from '@/components/app/FormBlock.vue';
import FormBox from '@/components/app/FormBox.vue';
import FormButton from '@/components/app/FormButton.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import Preview from '@/components/app/Preview.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import InputError from '@/components/InputError.vue';
import { Label } from '@/components/ui/label';
import { Switch } from '@/components/ui/switch';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import comments from '@/routes/comments';
import discussions from '@/routes/discussions';
import type { BreadcrumbItem, DiscussionComment } from '@/types';
import { RouteDefinition } from '@/wayfinder';
import { Head, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps<{
    comment: DiscussionComment;
    backToComment: boolean;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Discussions',
        href: discussions.index(),
    },
    {
        title: props.comment.discussion.title,
        href: discussions.show({ discussion: props.comment.discussion }),
    },
    {
        title: 'Comments',
        href: '',
    },
    {
        title: props.comment.slug,
        href: comments.show({ comment: props.comment }),
    },
];

const updateCommentForm = useForm({
    content: props.comment.content,
    media_to_delete: [] as string[],
});

const hasFormChanged = computed(() => updateCommentForm.content !== props.comment.content || updateCommentForm.media_to_delete.length > 0);
const isFormValid = computed(() => updateCommentForm.content.length > 0);

const submitForm = () => {
    if (isFormValid.value) {
        updateCommentForm.submit(comments.update({ comment: props.comment, ...{} }), {
            preserveState: false,
            preserveScroll: true,
        });
    }
};

const toggleItem = (filename: string) => {
    if (updateCommentForm.media_to_delete.includes(filename)) {
        updateCommentForm.media_to_delete = updateCommentForm.media_to_delete.filter((i) => i !== filename);
    } else {
        updateCommentForm.media_to_delete.push(filename);
    }
};

const getBackLinkHref = (): RouteDefinition<'get'> =>
    props.backToComment ? comments.show({ comment: props.comment }) : discussions.show({ discussion: props.comment.discussion });
</script>

<template>
    <Head title="Discussion comment" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer>
            <FormBlock :cancel-route="getBackLinkHref()">
                <template #header>
                    <HeadingSmall title="Update comment contents" />
                </template>
                <template #body>
                    <FormBox>
                        <Label html-for="content">Content</Label>
                        <Textarea id="content" v-model="updateCommentForm.content" :default-value="comment.content" class="h-64 resize-none" />
                        <InputError :message="updateCommentForm.errors.content" />
                    </FormBox>
                    <template v-if="comment.media.length > 0">
                        <div class="flex flex-col justify-between gap-4">
                            <HeadingSmall title="Media to delete" :description="`${updateCommentForm.media_to_delete.length} selected`" />
                            <div v-for="item in comment.media" :key="item.path" class="flex items-center justify-between gap-3">
                                <Preview :item />
                                <div class="flex items-center gap-2">
                                    <p class="text-sm">Remove this item</p>
                                    <Switch
                                        @update:model-value="toggleItem(item.filename)"
                                        :model-value="updateCommentForm.media_to_delete.includes(item.filename)"
                                    />
                                </div>
                            </div>
                        </div>
                    </template>
                </template>
                <template #footer>
                    <FormButton
                        label="Update comment"
                        :is-processing="updateCommentForm.processing"
                        :disabled="!isFormValid || !hasFormChanged"
                        @click="submitForm"
                    />
                </template>
            </FormBlock>
        </MainContainer>
    </AppLayout>
</template>
