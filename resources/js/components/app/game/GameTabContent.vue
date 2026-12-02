<script setup lang="ts">
import CanInteract from '@/components/app/CanInteract.vue';
import FormActionTap from '@/components/app/FormActionTap.vue';
import PaginatedContent from '@/components/app/PaginatedContent.vue';
import { Discussion, Pagination, Review } from '@/types';
import { RouteDefinition } from '@/wayfinder';
import { Link } from '@inertiajs/vue3';
import { Plus } from 'lucide-vue-next';
import { capitalize } from 'vue';

defineProps<{
    data: 'review' | 'discussion';
    actionHref: RouteDefinition<any>;
    pagination?: Pagination & { data: Review[] | Discussion[] };
}>();
</script>

<template>
    <div class="mb-4 flex w-full items-center justify-between gap-4 border-y py-3">
        <p class="text-xl">{{ capitalize(data) }}s</p>
        <CanInteract>
            <Link :href="actionHref.url">
                <FormActionTap>
                    <Plus class="size-4" />
                    Create {{ data }}
                </FormActionTap>
            </Link>
        </CanInteract>
    </div>

    <PaginatedContent v-if="pagination!.data.length > 0" :page-name="`${data}s_page`" :pagination="pagination!">
        <slot />
    </PaginatedContent>
    <p v-else>Nothing to show</p>
</template>
