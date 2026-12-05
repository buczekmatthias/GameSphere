<script setup lang="ts">
import DeleteActionLink from '@/components/app/DeleteActionLink.vue';
import FallbackContentAuthor from '@/components/app/FallbackContentAuthor.vue';
import FormActionTap from '@/components/app/FormActionTap.vue';
import MediaPreview from '@/components/app/MediaPreview.vue';
import ReportModal from '@/components/app/ReportModal.vue';
import comments from '@/routes/comments';
import discussions from '@/routes/discussions';
import { DiscussionComment } from '@/types';
import { Link } from '@inertiajs/vue3';
import { Rss } from 'lucide-vue-next';

withDefaults(
    defineProps<{
        comment: DiscussionComment;
        asCard?: boolean;
        backToDiscussion?: boolean;
    }>(),
    {
        asCard: true,
        backToDiscussion: false,
    },
);
</script>

<template>
    <div class="flex flex-col gap-4" :class="{ 'dark:bg-card/70 rounded-md px-3 py-2.5 shadow-md dark:shadow-none': asCard }">
        <div class="grid grid-cols-[1fr_auto] gap-2">
            <FallbackContentAuthor :user="comment.user" v-if="comment.user" />
            <Link :href="discussions.show({ discussion: comment.discussion })" class="flex items-center gap-1.5 underline" v-if="comment.discussion">
                <Rss class="h-5" />
                <span class="line-clamp-2 text-sm">{{ comment.discussion.title }}</span>
            </Link>
            <ReportModal :contentId="comment.slug" contentType="comment" showIcon :showText="false" />
        </div>
        <p class="text-muted-foreground text-sm">{{ comment.created_at }}</p>
        <p>{{ comment.content }}</p>
        <MediaPreview :media="comment.media" v-if="comment.media.length > 0" />
        <div class="flex w-full items-center gap-4">
            <Link
                as="button"
                :href="comments.edit({ comment: comment.slug })"
                :data="backToDiscussion ? { back_to_discussion: true } : {}"
                v-if="comment.permissions.update"
            >
                <FormActionTap>Edit</FormActionTap>
            </Link>
            <template v-if="comment.permissions.destroy">
                <Link :href="comments.show({ comment })" as="button" class="text-sm">View</Link>
                <DeleteActionLink :href="comments.destroy({ comment: comment.slug })" />
            </template>
        </div>
    </div>
</template>
