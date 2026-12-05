<script setup lang="ts">
import LazyAvatar from '@/components/app/LazyAvatar.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import ReportModal from '@/components/app/ReportModal.vue';
import TabNavigation, { TabNavigationItem } from '@/components/app/TabNavigation.vue';
import UserProfileTab from '@/components/app/user/UserProfileTab.vue';
import UserRole from '@/components/app/user/UserRole.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import { userCanInteract } from '@/composables/useCanInteract';
import { useInitials } from '@/composables/useInitials';
import { useCurrentUser } from '@/composables/useUser';
import AppLayout from '@/layouts/AppLayout.vue';
import settings from '@/routes/settings';
import users from '@/routes/users';
import type { BreadcrumbItem, Discussion, DiscussionComment, Game, Genre, Pagination, Review, User } from '@/types';
import { Deferred, Head, Link } from '@inertiajs/vue3';
import { CheckCircle, Settings } from 'lucide-vue-next';
import { capitalize } from 'vue';

const props = defineProps<{
    user: User;
    content?: Pagination & { data: Game[] | Genre[] | Review[] | Discussion[] | DiscussionComment[] };
    tabs: TabNavigationItem[];
    activeTab: 'created_games' | 'games' | 'genres' | 'reviews' | 'discussions' | 'comments';
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Users',
        href: users.index(),
    },
    {
        title: props.user.username,
        href: users.profile({ user: props.user.username }),
    },
    {
        title: capitalize(props.activeTab.replace('_', ' ')),
        href: users.profile({ user: props.user.username, tab: props.activeTab }),
    },
];

const { getInitials } = useInitials();
</script>

<template>
    <Head :title="`${user.name}\'s profile | ${capitalize(activeTab)}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer class="grid w-full grid-cols-1 xl:grid-cols-[auto_1fr] xl:gap-8">
            <div class="grid grid-cols-[auto_1fr] gap-4 self-start xl:grid-cols-1">
                <LazyAvatar
                    :src="user.avatar"
                    :alt="user.name"
                    :fallback="getInitials(user.name)"
                    fallback-text-size="text-3xl"
                    class="h-56 w-44 lg:w-60 xl:h-72"
                />
                <div class="flex flex-col items-start gap-4 self-start">
                    <UserRole :role="user.role" class="ml:order-first my-auto" v-if="user.role !== 'user'" />
                    <Heading :title="user.name" :description="`@${user.username}`" />
                    <div class="flex items-center gap-2 text-sm" v-if="user.is_verified">
                        <CheckCircle class="text-primary size-4" />
                        <p>Verified user</p>
                    </div>
                    <p class="text-sm">Joined {{ user.created_at }}</p>
                </div>
                <div class="col-span-full grid grid-cols-1" v-if="userCanInteract()">
                    <Button variant="outline" as-child v-if="useCurrentUser().value.username === user.username">
                        <Link :href="settings.profile.edit()" as="button">
                            <Settings class="size-4" />
                            Settings
                        </Link>
                    </Button>
                    <ReportModal :contentId="user.username" contentType="user" show-icon v-else />
                </div>
            </div>
            <div class="flex flex-col gap-4">
                <Deferred data="content">
                    <template #fallback>
                        <Skeleton class="h-12 w-120" />
                        <Skeleton class="h-60 w-full" />
                    </template>

                    <template v-if="content">
                        <TabNavigation :tabs="tabs" :active-tab :reload-only="['activeTab', 'content']" />
                        <UserProfileTab :type="activeTab" :content />
                    </template>
                </Deferred>
            </div>
        </MainContainer>
    </AppLayout>
</template>
