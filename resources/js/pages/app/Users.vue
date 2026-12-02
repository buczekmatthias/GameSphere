<script setup lang="ts">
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
import { UserListSearchData } from '@/types/filters';
import { Deferred, Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    users?: Pagination & { data: User[] };
    roles: string[];
    filters: UserListSearchData;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Users',
        href: usersRoutes.index(),
    },
];

const contains = ref<string>(props.filters.contains || '');
const role = ref<string>(props.filters.role || '');

const searchEntries = () => {
    const data: Partial<UserListSearchData> = {};

    if (contains.value) data.contains = contains.value;
    if (role.value) data.role = role.value;

    router.visit(usersRoutes.index(), { only: reloadOnly, data });
};

const reloadOnly = ['users', 'filters'];
</script>

<template>
    <Head title="Users" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer class="mx-auto flex max-w-3xl flex-col gap-4">
            <Deferred data="users">
                <template #fallback>
                    <UsersIndexSkeleton />
                </template>

                <template v-if="users">
                    <div class="grid grid-cols-[1fr_auto] gap-2">
                        <Input type="text" v-model="contains" placeholder="Search by name or username..." @keyup.enter="searchEntries" />
                        <Button type="submit" @click="searchEntries">Search</Button>
                    </div>
                    <RoleTabs :roles :total="users.meta.total" :reloadOnly :filters />
                    <PaginatedContent v-if="users.data.length > 0" :pagination="users" :reload-only pagination-position="bottom">
                        <Link
                            :href="usersRoutes.profile({ user: user.username })"
                            v-for="user in users.data"
                            :key="user.username"
                            class="flex w-full items-center justify-between gap-4 rounded-md border px-2.5 py-3.5"
                        >
                            <UserInfo show-username :user="user" />
                            <UserRole :role="user.role" class="text-sm" :show-user-role-tag="false" />
                        </Link>
                    </PaginatedContent>
                    <p v-else>Nothing to show</p>
                </template>
            </Deferred>
        </MainContainer>
    </AppLayout>
</template>
