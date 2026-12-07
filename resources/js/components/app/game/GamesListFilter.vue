<script setup lang="ts">
import FormActionTap from '@/components/app/FormActionTap.vue';
import DateRangePicker from '@/components/app/game/DateRangePicker.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import {
    Combobox,
    ComboboxAnchor,
    ComboboxEmpty,
    ComboboxGroup,
    ComboboxInput,
    ComboboxItem,
    ComboboxList,
    ComboboxTrigger,
} from '@/components/ui/combobox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Skeleton } from '@/components/ui/skeleton';
import { transformDate } from '@/composables/useTransformDatePicker';
import games from '@/routes/games';
import { GameListSearchData } from '@/types/filters';
import { Deferred, Link, router, usePage } from '@inertiajs/vue3';
import { ChevronsUpDown } from '@lucide/vue';
import { computed } from 'vue';

const props = defineProps<{
    genres?: string[];
    reloadOnly: string[];
    isQueried: boolean;
}>();

const model = defineModel<GameListSearchData>();

const searchEntries = () => {
    const data = Object.fromEntries(Object.entries(model.value!).filter(([, value]) => value !== '' && value != null));

    if (data.released_after) data.released_after = transformDate(data.released_after);
    if (data.released_before) data.released_before = transformDate(data.released_before);

    console.log(model.value);
    console.log(data);

    router.get(games.index().url, data, {
        only: props.reloadOnly,
        preserveState: true,
        replace: true,
    });
};

const pageErrors = computed(() => usePage().props.errors);
</script>

<template>
    <div class="flex flex-col gap-4">
        <div class="grid grid-cols-[1fr_auto] items-baseline gap-2">
            <Heading title="Filters" />
            <Link :href="games.index()" v-if="isQueried" :only="reloadOnly">
                <FormActionTap>Remove all filters</FormActionTap>
            </Link>
        </div>
    </div>
    <div class="grid grid-cols-1 gap-3 lg:grid-cols-2 xl:grid-cols-[2fr_2fr_1fr]">
        <div class="flex flex-col gap-2 xl:col-span-full">
            <Label for="title" class="text-sm">Game title</Label>
            <Input type="text" v-model="model!.title" id="title" class="max-ml:col-span-full" placeholder="Game title" @keyup.enter="searchEntries" />
        </div>
        <Deferred data="genres">
            <template #fallback>
                <div class="flex flex-col gap-2">
                    <Skeleton class="h-6 w-1/2" />
                    <Skeleton class="h-9 w-full" />
                </div>
            </template>

            <div class="flex flex-col gap-2">
                <Label class="text-sm" for="genre">Genre</Label>
                <Combobox v-model="model!.genre">
                    <ComboboxAnchor class="w-full">
                        <div class="relative w-full items-center">
                            <ComboboxInput
                                id="genre"
                                placeholder="Search genre..."
                                :default-value="model!.genre || 'Select genre...'"
                                class="xl:h-12"
                            />
                            <ComboboxTrigger class="absolute inset-y-0 end-0 flex items-center justify-center px-3">
                                <ChevronsUpDown class="text-muted-foreground z-10 size-4" />
                            </ComboboxTrigger>
                        </div>
                    </ComboboxAnchor>

                    <ComboboxList align="start">
                        <ComboboxEmpty>No genres found.</ComboboxEmpty>
                        <ComboboxGroup class="max-h-[260px] w-60 overflow-auto">
                            <ComboboxItem :value="null">No genre</ComboboxItem>
                            <ComboboxItem v-for="genre in genres" :key="genre" :value="genre">
                                {{ genre }}
                            </ComboboxItem>
                        </ComboboxGroup>
                    </ComboboxList>
                </Combobox>
            </div>
        </Deferred>

        <div class="flex flex-col gap-2">
            <p class="text-sm">Released between</p>
            <DateRangePicker v-model:released_after="model!.released_after" v-model:released_before="model!.released_before" />
        </div>

        <Button type="submit" @click="searchEntries" class="lg:mt-7.5 lg:h-12">Search</Button>
    </div>

    <ul v-if="pageErrors">
        <li v-for="(value, key) in Object.values(pageErrors)" :key class="text-destructive">
            {{ value }}
        </li>
    </ul>
</template>
