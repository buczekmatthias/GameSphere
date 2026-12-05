<script setup lang="ts">
import Comment from '@/components/app/comment/DiscussionComment.vue';
import DiscussionBaseInformation from '@/components/app/discussion/DiscussionBaseInformation.vue';
import NewCommentForm from '@/components/app/discussion/NewCommentForm.vue';
import LoginRequired from '@/components/app/LoginRequired.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import PaginatedContent from '@/components/app/PaginatedContent.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import discussions from '@/routes/discussions';
import type { BreadcrumbItem, DiscussionComment, Discussion as DiscussionType, Pagination } from '@/types';
import { Deferred, Head } from '@inertiajs/vue3';
import { Lock } from 'lucide-vue-next';

const props = defineProps<{
    discussion: DiscussionType;
    comments?: Pagination & { data: DiscussionComment[] };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Discussions',
        href: discussions.index(),
    },
    {
        title: props.discussion.title,
        href: discussions.show({ discussion: props.discussion.slug }),
    },
];
</script>

<template>
    <Head :title="discussion.title" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer class="gap-6">
            <div class="grid grid-cols-[auto_1fr] gap-4 rounded-md border-4 border-amber-400 bg-amber-600/20 p-4" v-if="discussion.is_locked">
                <Lock />
                <p>Discussion has been locked. Only creator and staff members can post new comments</p>
            </div>

            <DiscussionBaseInformation :discussion />

            <div class="flex flex-col gap-4">
                <Deferred data="comments">
                    <template #fallback></template>

                    <template v-if="comments">
                        <PaginatedContent :pagination="comments" pagination-position="bottom" align="start">
                            <Comment :comment v-for="comment in comments.data" :key="comment.slug" back-to-discussion />
                        </PaginatedContent>
                    </template>
                </Deferred>
                <LoginRequired>
                    <NewCommentForm v-if="!discussion.is_locked || discussion.permissions.lock" :discussion-slug="discussion.slug" />
                </LoginRequired>
            </div>
        </MainContainer>
    </AppLayout>
</template>
