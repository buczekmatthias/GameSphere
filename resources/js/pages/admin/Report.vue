<script setup lang="ts">
import Table from '@/components/admin/Table.vue';
import FallbackContentAuthor from '@/components/app/FallbackContentAuthor.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import PaginatedContent from '@/components/app/PaginatedContent.vue';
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
import admin from '@/routes/admin';
import type { Pagination, Report } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { Ban, Circle, CircleX, Ellipsis, Eye, Trash } from 'lucide-vue-next';
import { capitalize } from 'vue';

defineProps<{
    reports: Pagination & { data: Report[] };
}>();

const tableHeaders = [
    { label: 'Reason', is_sortable: true, column: 'reason' },
    { label: 'User', is_sortable: true, column: 'user' },
    { label: 'Entry type' },
    { label: 'Status', is_sortable: true, column: 'status' },
    { label: 'Created at', is_sortable: true, column: 'created_at' },
];

const reloadOnly: string[] = ['reports'];
</script>

<template>
    <Head title="Dashboard" />

    <AdminLayout>
        <MainContainer class="flex flex-col gap-4">
            <PaginatedContent :pagination="reports" :reload-only pagination-position="bottom">
                <Table :reload-only :headers="tableHeaders">
                    <TableRow v-for="report in reports.data" :key="report.slug">
                        <TableCell>{{ report.reason }}</TableCell>
                        <TableCell class="min-w-56">
                            <FallbackContentAuthor :user="report.user" />
                        </TableCell>
                        <TableCell>
                            {{ capitalize(report.reportable_type) }}
                        </TableCell>
                        <TableCell class="capitalize">{{ report.status }}</TableCell>
                        <TableCell>{{ report.created_at }}</TableCell>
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
                                        <Link :href="report.reportable" as="button" class="w-full cursor-pointer">
                                            <Eye class="size-4" />
                                            View
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuSeparator />
                                    <template v-if="report.status !== 'open'">
                                        <DropdownMenuItem as-child>
                                            <Link
                                                :href="admin.reports.update({ report: report.slug })"
                                                :data="{ status: 'open' }"
                                                method="patch"
                                                as="button"
                                                class="w-full cursor-pointer"
                                            >
                                                <Circle class="size-4" />
                                                Open
                                            </Link>
                                        </DropdownMenuItem>
                                        <DropdownMenuItem as-child>
                                            <Link
                                                :href="admin.reports.destroy({ report: report.slug })"
                                                method="delete"
                                                as="button"
                                                class="w-full cursor-pointer"
                                            >
                                                <Trash class="size-4" />
                                                Delete
                                            </Link>
                                        </DropdownMenuItem>
                                    </template>
                                    <template v-else>
                                        <DropdownMenuItem as-child>
                                            <Link
                                                :href="admin.reports.update({ report: report.slug })"
                                                :data="{ status: 'closed' }"
                                                method="patch"
                                                as="button"
                                                class="w-full cursor-pointer"
                                            >
                                                <CircleX class="size-4" />
                                                Close
                                            </Link>
                                        </DropdownMenuItem>
                                        <DropdownMenuItem as-child>
                                            <Link
                                                :href="admin.reports.update({ report: report.slug })"
                                                :data="{ status: 'rejected' }"
                                                method="patch"
                                                as="button"
                                                class="w-full cursor-pointer"
                                            >
                                                <Ban class="size-4" />
                                                Reject
                                            </Link>
                                        </DropdownMenuItem>
                                    </template>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        </TableCell>
                    </TableRow>
                </Table>
            </PaginatedContent>
        </MainContainer>
    </AdminLayout>
</template>
