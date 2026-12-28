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
import commentsRoutes from '@/routes/comments';
import discussions from '@/routes/discussions';
import type { DiscussionComment, Pagination } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { Ellipsis, Eye, Trash } from 'lucide-vue-next';

interface CommentWithReportsCount extends Omit<DiscussionComment, 'media'> {
    reports_count: number;
    media: number;
}

defineProps<{
    comments: Pagination & { data: CommentWithReportsCount[] };
}>();

const tableHeaders = [
    { label: 'Content', is_sortable: true, column: 'content' },
    { label: 'User', is_sortable: true, column: 'user' },
    { label: 'Discussion' },
    { label: 'Media', is_sortable: true, column: 'media' },
    { label: 'Reports', is_sortable: true, column: 'reports' },
    { label: 'Created at', is_sortable: true, column: 'created_at' },
];

const reloadOnly: string[] = ['comments'];
</script>

<template>
    <Head title="Comments" />

    <AdminLayout>
        <MainContainer>
            <PaginatedContent :pagination="comments" :reload-only pagination-position="bottom">
                <Table :reload-only :headers="tableHeaders">
                    <TableRow v-for="comment in comments.data" :key="comment.slug">
                        <TableCell class="min-w-56">
                            <TooltipProvider>
                                <Tooltip>
                                    <TooltipTrigger as-child class="max-w-60 truncate">
                                        <p>{{ comment.content }}</p>
                                    </TooltipTrigger>
                                    <TooltipContent class="max-w-[75vw]">
                                        <p>{{ comment.content }}</p>
                                    </TooltipContent>
                                </Tooltip>
                            </TooltipProvider>
                        </TableCell>
                        <TableCell class="min-w-56">
                            <FallbackContentAuthor :user="comment.user" />
                        </TableCell>
                        <TableCell>
                            <TextLink :href="discussions.show({ discussion: comment.discussion })">
                                {{ comment.discussion.title }}
                            </TextLink>
                        </TableCell>
                        <TableCell class="text-center">{{ comment.media }}</TableCell>
                        <TableCell class="text-center">{{ comment.reports_count }}</TableCell>
                        <TableCell>{{ comment.created_at }}</TableCell>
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
                                        <Link :href="commentsRoutes.show({ comment })" class="w-full cursor-pointer">
                                            <Eye class="size-4" />
                                            View
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuItem as-child>
                                        <Link
                                            :href="commentsRoutes.destroy({ comment })"
                                            :data="{ return_back: true }"
                                            method="delete"
                                            class="w-full cursor-pointer"
                                        >
                                            <Trash class="size-4" />
                                            Delete
                                        </Link>
                                    </DropdownMenuItem>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="comments.data.length === 0">
                        <TableCell :colspan="7" class="text-center">Nothing to show</TableCell>
                    </TableRow>
                </Table>
            </PaginatedContent>
        </MainContainer>
    </AdminLayout>
</template>
