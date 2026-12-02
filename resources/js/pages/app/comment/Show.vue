<script setup lang="ts">
import Comment from '@/components/app/comment/DiscussionComment.vue';
import FallbackContentAuthor from '@/components/app/FallbackContentAuthor.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import ReportsTable from '@/components/app/ReportsTable.vue';
import TextLink from '@/components/TextLink.vue';
import { Separator } from '@/components/ui/separator';
import { userHasSpecialPermissions } from '@/composables/useCanInteract';
import AppLayout from '@/layouts/AppLayout.vue';
import discussions from '@/routes/discussions';
import type { BreadcrumbItem, DiscussionComment, Pagination, Report } from '@/types';
import { Deferred, Head } from '@inertiajs/vue3';
import { Calendar } from 'lucide-vue-next';

const props = defineProps<{
    comment: DiscussionComment;
    reports?: Pagination & { data: Report[] };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Comment',
        href: '',
    },
    {
        title: props.comment.slug,
        href: '',
    },
];
</script>

<template>
    <Head :title="comment.user ? `Comment by ${comment.user.name}` : 'Discussion comment'" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer class="flex flex-col gap-4">
            <Comment :comment :as-card="false" />

            <div class="flex flex-col gap-4">
                <div class="flex flex-col gap-4 rounded-md border p-3">
                    <FallbackContentAuthor :user="comment.discussion.author" />
                    <p class="text-xl">{{ comment.discussion.title }}</p>
                    <div class="flex gap-4">
                        <div class="flex items-center gap-1.5">
                            <Calendar class="mt-0.5 size-4" />
                            <p>{{ comment.discussion.created_at }}</p>
                        </div>
                        <TextLink :href="discussions.show({ discussion: comment.discussion.slug })" v-if="'discussion' in comment" class="text-sm">
                            View discussion
                        </TextLink>
                    </div>
                </div>
            </div>

            <template v-if="userHasSpecialPermissions()">
                <Separator />
                <Deferred data="reports">
                    <template #fallback></template>

                    <template v-if="reports">
                        <ReportsTable :reports="reports" />
                    </template>
                </Deferred>
            </template>
        </MainContainer>
    </AppLayout>
</template>
