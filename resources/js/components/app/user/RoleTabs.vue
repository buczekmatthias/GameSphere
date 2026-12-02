<script setup lang="ts">
import users from '@/routes/users';
import { UserListSearchData } from '@/types/filters';
import { Link } from '@inertiajs/vue3';
import { capitalize } from 'vue';

defineProps<{
    roles: string[];
    total: number;
    reloadOnly: string[];
    filters: UserListSearchData;
}>();
</script>

<template>
    <div class="flex gap-2.5 overflow-auto py-1.5 text-sm text-nowrap">
        <Link
            :href="users.index({ query: { contains: filters.contains } })"
            class="rounded-md px-2 py-1.5"
            :class="{ 'bg-primary text-background pointer-events-none': !filters.role, 'hover:bg-primary/20 duration-150': filters.role }"
            :only="reloadOnly"
            as="button"
        >
            All
        </Link>
        <Link
            v-for="role in roles"
            :key="role"
            :href="users.index({ mergeQuery: { role } })"
            class="rounded-md px-2 py-1.5"
            :class="{
                'bg-primary text-background pointer-events-none': filters.role === role,
                'hover:bg-primary/30 duration-150': filters.role !== role,
            }"
            :only="reloadOnly"
            as="button"
        >
            {{ capitalize(role.replace('_', ' ')) }}s
        </Link>
    </div>
</template>
