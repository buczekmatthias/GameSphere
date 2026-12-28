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
import AdminLayout from '@/layouts/AdminLayout.vue';
import games from '@/routes/games';
import reviewsRoutes from '@/routes/reviews';
import type { Pagination, Review, ReviewRatings } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { Ellipsis, Eye, Trash } from 'lucide-vue-next';

interface ReviewsWithReportsCount extends Review {
    reports_count: number;
}

defineProps<{
    reviews: Pagination & { data: ReviewsWithReportsCount[] };
}>();

const tableHeaders = [
    { label: 'Content', is_sortable: true, column: 'content' },
    { label: 'Game', is_sortable: true, column: 'game' },
    { label: 'User', is_sortable: true, column: 'user' },
    { label: 'Reports', is_sortable: true, column: 'reports' },
    { label: 'Score' },
    { label: 'Created at', is_sortable: true, column: 'created_at' },
];

const reloadOnly: string[] = ['reviews'];

const getScore = (ratings: ReviewRatings) => {
    const sum = Object.values(ratings).reduce((a, b) => a + b, 0);

    return (sum / Object.keys(ratings).length).toFixed(2);
};
</script>

<template>
    <Head title="Reviews" />

    <AdminLayout>
        <MainContainer>
            <PaginatedContent :pagination="reviews" :reload-only pagination-position="bottom">
                <Table :reload-only :headers="tableHeaders">
                    <TableRow v-for="review in reviews.data" :key="review.slug">
                        <TableCell>{{ review.content }}</TableCell>
                        <TableCell>
                            <TextLink :href="games.show({ game: review.game.slug })">{{ review.game.title }}</TextLink>
                        </TableCell>
                        <TableCell class="min-w-56">
                            <FallbackContentAuthor :user="review.user" />
                        </TableCell>
                        <TableCell>{{ review.reports_count }}</TableCell>
                        <TableCell>{{ getScore(review.ratings) }}</TableCell>
                        <TableCell>{{ review.created_at }}</TableCell>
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
                                        <Link :href="reviewsRoutes.show({ review })" as="button" class="w-full cursor-pointer">
                                            <Eye class="size-4" />
                                            View
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuItem as-child>
                                        <Link :href="reviewsRoutes.destroy({ review })" method="delete" class="w-full cursor-pointer">
                                            <Trash class="size-4" />
                                            Delete
                                        </Link>
                                    </DropdownMenuItem>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="reviews.data.length === 0">
                        <TableCell :colspan="7" class="text-center">Nothing to show</TableCell>
                    </TableRow>
                </Table>
            </PaginatedContent>
        </MainContainer>
    </AdminLayout>
</template>
