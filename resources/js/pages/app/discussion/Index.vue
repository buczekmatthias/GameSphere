<script setup lang="ts">
import Discussion from '@/components/app/Discussion.vue';
import MainContainer from '@/components/app/MainContainer.vue';
import PaginatedContent from '@/components/app/PaginatedContent.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Skeleton } from '@/components/ui/skeleton';
import AppLayout from '@/layouts/AppLayout.vue';
import discussionsRoutes from '@/routes/discussions';
import type { BreadcrumbItem, Discussion as DiscussionType, Pagination } from '@/types';
import { DiscussionListSearchData } from '@/types/filters';
import { Deferred, Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    discussions?: Pagination & { data: DiscussionType[] };
    filters: DiscussionListSearchData;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Discussions',
        href: '',
    },
];

const title = ref<string>(props.filters.title || '');

const searchByTitle = () =>
    router.visit(discussionsRoutes.index(title.value ? { query: { title: title.value } } : {}), { only: ['discussions', 'filters'] });
</script>

<template>
    <Head title="Discussions" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainContainer>
            <Deferred data="discussions">
                <template #fallback>
                    <div class="flex gap-2">
                        <Skeleton class="h-9 w-[calc(100%-5rem)]"></Skeleton>
                        <Skeleton class="h-9 w-20"></Skeleton>
                    </div>
                    <Skeleton v-for="i in 10" :key="i" class="h-24 w-full" />
                </template>

                <template v-if="discussions">
                    <div class="grid grid-cols-[1fr_auto] gap-2">
                        <Input v-model="title" placeholder="Search by title..." @keydown.enter="searchByTitle" />
                        <Button @click="searchByTitle">Search</Button>
                    </div>
                    <PaginatedContent :pagination="discussions" pagination-position="bottom" v-if="discussions.data.length > 0">
                        <Discussion :discussion v-for="discussion in discussions.data" :key="discussion.slug" />
                    </PaginatedContent>
                    <p v-else>Nothing to show</p>
                </template>
            </Deferred>
        </MainContainer>
    </AppLayout>
</template>
