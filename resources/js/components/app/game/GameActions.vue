<script setup lang="ts">
import ReportModal from '@/components/app/ReportModal.vue';
import Button from '@/components/ui/button/Button.vue';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import games from '@/routes/games';
import { Game } from '@/types';
import { Link } from '@inertiajs/vue3';
import { useMediaQuery } from '@vueuse/core';
import { Check, ListChecks, Pen, Trash } from 'lucide-vue-next';
import { capitalize } from 'vue';

defineProps<{
    game: Game;
    lists: { [key: string]: boolean };
}>();

const isLargeScreen = useMediaQuery('(min-width: 1024px)');
</script>

<template>
    <div class="flex flex-col gap-3">
        <ReportModal :contentId="game.slug" contentType="game" show-icon :showText="isLargeScreen" />
        <DropdownMenu>
            <DropdownMenuTrigger as-child>
                <Button variant="outline">
                    <ListChecks class="size-4" />
                    <template v-if="isLargeScreen">Collections</template>
                </Button>
            </DropdownMenuTrigger>
            <DropdownMenuContent class="w-48" :align="isLargeScreen ? 'center' : 'start'" :side="isLargeScreen ? 'right' : 'left'">
                <DropdownMenuLabel>Games collections</DropdownMenuLabel>
                <DropdownMenuSeparator />
                <DropdownMenuItem as-child v-for="[list, isInCollection] in Object.entries(lists)" :key="list" class="w-full cursor-pointer">
                    <Link :href="games.lists.toggle({ game })" :data="{ list: list }" :only="['userLists']" method="post" as="button">
                        <span>{{ capitalize(list.replaceAll('_', ' ')) }}</span>
                        <Check class="ml-auto size-5" v-if="isInCollection" />
                    </Link>
                </DropdownMenuItem>
            </DropdownMenuContent>
        </DropdownMenu>
        <Button variant="action" as-child>
            <Link :href="games.edit({ game })" as="button" v-if="game.permissions.update">
                <Pen class="size-4" />
                <template v-if="isLargeScreen">Edit</template>
            </Link>
        </Button>
        <Button variant="destructive" as-child>
            <Link :href="games.destroy({ game })" method="delete" v-if="game.permissions.destroy" as="button">
                <Trash class="size-4" />
                <template v-if="isLargeScreen">Delete</template>
            </Link>
        </Button>
    </div>
</template>
