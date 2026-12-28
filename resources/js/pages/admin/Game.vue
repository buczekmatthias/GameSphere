<script setup lang="ts">
import Table from '@/components/admin/Table.vue';
import FallbackContentAuthor from '@/components/app/FallbackContentAuthor.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import PaginatedContent from '@/components/app/PaginatedContent.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { TableCell, TableRow } from '@/components/ui/table';
import { Tooltip, TooltipContent, TooltipProvider, TooltipTrigger } from '@/components/ui/tooltip';
import AdminLayout from '@/layouts/AdminLayout.vue';
import gamesRoutes from '@/routes/games';
import genres from '@/routes/genres';
import type { Game, Pagination } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { Ellipsis, Eye, Pen, Trash } from 'lucide-vue-next';

defineProps<{
    games: Pagination & { data: Game[] };
}>();

const tableHeaders = [
    { label: 'Title', is_sortable: true, column: 'title' },
    { label: 'Description' },
    { label: 'Media', is_sortable: true, column: 'media' },
    { label: 'Genre', is_sortable: true, column: 'genre' },
    { label: 'Creator', is_sortable: true, column: 'creator' },
    { label: 'Released at', is_sortable: true, column: 'released_at' },
    { label: 'Created at', is_sortable: true, column: 'created_at' },
];

const reloadOnly: string[] = ['games'];
</script>

<template>
    <Head title="Games" />

    <AdminLayout>
        <MainContainer>
            <PaginatedContent :pagination="games" :reload-only pagination-position="bottom">
                <Table :reload-only :headers="tableHeaders">
                    <TableRow v-for="game in games.data" :key="game.slug">
                        <TableCell>{{ game.title }}</TableCell>
                        <TableCell>
                            <TooltipProvider>
                                <Tooltip>
                                    <TooltipTrigger as-child class="max-w-80 truncate">
                                        <p>{{ game.description }}</p>
                                    </TooltipTrigger>
                                    <TooltipContent class="max-w-[70vw] text-wrap lg:max-w-[40vw]">
                                        <p>{{ game.description }}</p>
                                    </TooltipContent>
                                </Tooltip>
                            </TooltipProvider>
                        </TableCell>
                        <TableCell class="text-center">{{ game.media_count }}</TableCell>
                        <TableCell>
                            <TextLink :href="genres.show({ genre: game.genre })" v-if="game.genre"> {{ game.genre.name }} </TextLink>
                            <p class="text-sm italic" v-else>Deleted genre</p>
                        </TableCell>
                        <TableCell class="min-w-56">
                            <FallbackContentAuthor :user="game.creator" />
                        </TableCell>
                        <TableCell>{{ game.released_at }}</TableCell>
                        <TableCell>{{ game.created_at }}</TableCell>
                        <TableCell>
                            <DropdownMenu>
                                <DropdownMenuTrigger as-child>
                                    <Button variant="outline">
                                        <Ellipsis class="size-4" />
                                    </Button>
                                </DropdownMenuTrigger>
                                <DropdownMenuContent class="w-56">
                                    <DropdownMenuLabel>Actions</DropdownMenuLabel>
                                    <DropdownMenuSeparator />
                                    <DropdownMenuItem as-child>
                                        <Link :href="gamesRoutes.show({ game: game.slug })" as="button" class="w-full cursor-pointer">
                                            <Eye class="size-4" />
                                            View
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuItem as-child>
                                        <Link :href="gamesRoutes.edit({ game: game.slug })" as="button" class="w-full cursor-pointer">
                                            <Pen class="size-4" />
                                            Edit
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuItem as-child>
                                        <Link :href="gamesRoutes.destroy({ game: game.slug })" method="delete" class="w-full cursor-pointer">
                                            <Trash class="size-4" />
                                            Delete
                                        </Link>
                                    </DropdownMenuItem>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="games.data.length === 0">
                        <TableCell :colspan="8" class="text-center">Nothing to show</TableCell>
                    </TableRow>
                </Table>
            </PaginatedContent>
        </MainContainer>
    </AdminLayout>
</template>
