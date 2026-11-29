<script setup lang="ts">
import ContentWithFallback from '@/components/app/ContentWithFallback.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import PaginatedContent from '@/components/app/PaginatedContent.vue';
import RoleTabs from '@/components/app/user/RoleTabs.vue';
import UserRole from '@/components/app/user/UserRole.vue';
import UsersIndexSkeleton from '@/components/fallbacks/UsersIndexSkeleton.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import UserInfo from '@/components/UserInfo.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import usersRoutes from '@/routes/users';
import type { BreadcrumbItem, Pagination, User } from '@/types';
import { Deferred, Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

interface SearchData {
    contains?: string;
    role?: string;
}

defineProps<{
    users?: Pagination & { data: User[] };
    roles: string[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Users',
        href: usersRoutes.index(),
    },
];

const contains = ref<string>('');
const role = ref<string>('');

const searchEntries = () => {
    const data: Partial<SearchData> = {};

    if (contains.value) data.contains = contains.value;

    if (role.value) data.role = role.value;

    router.visit(usersRoutes.index(), { only: reloadOnly, data });
};

const reloadOnly = ['users'];
</script>

<template>
    <Head title="Users" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer class="mx-auto flex max-w-3xl flex-col gap-4">
            <Deferred data="users">
                <template #fallback>
                    <UsersIndexSkeleton />
                </template>

                <ContentWithFallback :has-value="users!.data.length > 0">
                    <div class="grid grid-cols-[1fr_auto] gap-2">
                        <Input type="text" v-model="contains" placeholder="Search by name or username..." @keyup.enter="searchEntries" />
                        <Button type="submit" @click="searchEntries">Search</Button>
                    </div>
                    <RoleTabs :roles :total="users!.meta.total" :reloadOnly />
                    <PaginatedContent :pagination="users!" :reload-only pagination-position="bottom">
                        <Link
                            :href="usersRoutes.profile({ user: user.username })"
                            v-for="user in users!.data"
                            :key="user.username"
                            class="flex w-full items-center justify-between gap-4 rounded-md border px-2.5 py-3.5"
                        >
                            <UserInfo show-username :user="user" />
                            <UserRole :role="user.role" class="text-sm" :show-user-role-tag="false" />
                        </Link>
                    </PaginatedContent>
                </ContentWithFallback>
            </Deferred>
        </MainContainer>
    </AppLayout>
</template>
