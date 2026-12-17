<script setup lang="ts">
import DeleteActionLink from '@/components/app/DeleteActionLink.vue';
import LabelDivider from '@/components/app/LabelDivider.vue';
import LazyAvatar from '@/components/app/LazyAvatar.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import ReportsTable from '@/components/app/ReportsTable.vue';
import ScoreDetail from '@/components/app/review/ScoreDetail.vue';
import Heading from '@/components/Heading.vue';
import { Separator } from '@/components/ui/separator';
import UserInfo from '@/components/UserInfo.vue';
import { userHasSpecialPermissions } from '@/composables/useCanInteract';
import AppLayout from '@/layouts/AppLayout.vue';
import games from '@/routes/games';
import reviews from '@/routes/reviews';
import users from '@/routes/users';
import type { BreadcrumbItem, Pagination, Report, Review } from '@/types';
import { Deferred, Head, Link } from '@inertiajs/vue3';
import { Trash } from '@lucide/vue';
import { Calendar, Star } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps<{
    review: Review;
    reports?: Pagination & { data: Report[] };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Review',
        href: '',
    },
    {
        title: props.review.slug,
        href: '',
    },
];

const avgRating = computed(() =>
    (Object.values(props.review.ratings).reduce((a, b) => a + b, 0) / Object.keys(props.review.ratings).length).toFixed(1),
);
</script>

<template>
    <Head :title="`Review by ${review.user.name}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer class="gap-6">
            <LabelDivider>
                <template #leading>
                    <div class="flex items-center gap-1.5 text-sm">
                        <Star class="size-4 fill-amber-400 text-amber-400" />
                        <span>{{ avgRating }}</span>
                    </div>
                </template>
                <template #trailing>
                    <div class="flex items-center gap-1.5 text-sm">
                        <Calendar class="size-4" />
                        <span>{{ review.created_at }}</span>
                    </div>
                </template>
            </LabelDivider>
            <div class="grid grid-cols-[1fr_auto] gap-6">
                <Link class="flex gap-3" :href="users.profile({ user: review.user })">
                    <UserInfo :show-username="true" :user="review.user" />
                </Link>
                <div class="flex gap-3">
                    <DeleteActionLink
                        as="button"
                        :href="reviews.destroy({ review })"
                        :data="{ to_route: 'app.home' }"
                        v-if="review.permissions.destroy"
                    >
                        <Trash />
                    </DeleteActionLink>
                </div>
            </div>
            <p>{{ review.content }}</p>
            <ScoreDetail :ratings="review.ratings" />
            <Link as="button" class="hover:bg-card/50 duration-150" :href="games.show({ game: review.game.slug })">
                <div class="flex items-center gap-4 rounded-md border p-2">
                    <LazyAvatar :src="review.game.thumbnail" :alt="review.game.title" class="h-48 w-40" />
                    <Heading class="mb-0! text-left" :title="review.game.title" :description="review.game.description" clampDescription />
                </div>
            </Link>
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
