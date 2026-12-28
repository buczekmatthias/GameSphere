<script setup lang="ts">
import Genre from '@/components/app/Genre.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import PaginatedContent from '@/components/app/PaginatedContent.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Skeleton } from '@/components/ui/skeleton';
import AppLayout from '@/layouts/AppLayout.vue';
import genresRoutes from '@/routes/genres';
import type { BreadcrumbItem, Genre as GenreType, Pagination } from '@/types';
import { GenreListSearchData } from '@/types/filters';
import { Deferred, Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    genres?: Pagination & { data: GenreType[] };
    filters: GenreListSearchData;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Genres',
        href: genresRoutes.index(),
    },
];

const name = ref<string>(props.filters.name || '');

const searchByName = () => router.visit(genresRoutes.index(name.value ? { query: { name: name.value } } : {}), { only: ['genres', 'filters'] });
</script>

<template>
    <Head title="Genres" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer class="grid">
            <Deferred data="genres">
                <template #fallback>
                    <div class="flex gap-2">
                        <Skeleton class="h-9 w-[calc(100%-5rem)]"></Skeleton>
                        <Skeleton class="h-9 w-20"></Skeleton>
                    </div>
                    <Skeleton v-for="i in 15" :key="i" class="h-24 w-full" />
                </template>

                <template v-if="genres">
                    <div class="grid grid-cols-[1fr_auto] gap-2">
                        <Input v-model="name" placeholder="Search by name..." @keydown.enter="searchByName" autofocus />
                        <Button @click="searchByName">Search</Button>
                    </div>
                    <PaginatedContent :pagination="genres" pagination-position="bottom" v-if="genres.data.length > 0"">
                        <Genre v-for="genre in genres.data" :key="genre.name" :genre />
                    </PaginatedContent>
                    <p v-else>Nothing to show</p>
                </template>
            </Deferred>
        </MainContainer>
    </AppLayout>
</template>
