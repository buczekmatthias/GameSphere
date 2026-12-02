<script setup lang="ts">
import { SidebarGroup, SidebarGroupLabel, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import { capitalize } from 'vue';

defineProps<{
    items: { [key: string]: NavItem[] };
}>();

const { isCurrentUrl } = useCurrentUrl();
</script>

<template>
    <SidebarGroup class="px-2 py-0" v-for="[group, i] in Object.entries(items)" :key="group">
        <SidebarGroupLabel>{{ capitalize(group) }}</SidebarGroupLabel>
        <SidebarMenu>
            <SidebarMenuItem v-for="item in i" :key="item.title">
                <SidebarMenuButton
                    as-child
                    :is-active="isCurrentUrl(item.href)"
                    :class="{ 'pointer-events-none': isCurrentUrl(item.href) }"
                    :tooltip="item.title"
                >
                    <Link :href="item.href" as="button">
                        <component :is="item.icon" />
                        <span>{{ item.title }}</span>
                    </Link>
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarGroup>
</template>
