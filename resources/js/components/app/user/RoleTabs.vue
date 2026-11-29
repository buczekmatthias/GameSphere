<script setup lang="ts">
import users from '@/routes/users';
import { RouteQueryOptions } from '@/wayfinder';
import { Link } from '@inertiajs/vue3';
import { capitalize, computed } from 'vue';

defineProps<{
    roles: string[];
    total: number;
    reloadOnly: string[];
}>();

const queryWithoutRole = computed((): RouteQueryOptions => ({ query: { contains: '' } }));
const noRole = true;
const r = '';
</script>

<template>
    <div class="flex gap-2.5 overflow-auto py-1.5 text-sm text-nowrap">
        <Link
            :href="users.index(queryWithoutRole)"
            class="rounded-md px-2 py-1.5"
            :class="{ 'bg-primary text-background pointer-events-none': noRole, 'hover:bg-primary/20 duration-150': !noRole }"
            :only="reloadOnly"
            as="button"
        >
            All
        </Link>
        <Link
            v-for="role in roles"
            :key="role"
            :href="users.index({ mergeQuery: { role: r } })"
            class="rounded-md px-2 py-1.5"
            :class="{
                'bg-primary text-background pointer-events-none': r === role,
                'hover:bg-primary/30 duration-150': r !== role,
            }"
            :only="reloadOnly"
            as="button"
        >
            {{ capitalize(role.replace('_', ' ')) }}s
        </Link>
    </div>
</template>
