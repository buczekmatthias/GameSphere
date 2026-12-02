<script setup lang="ts">
import FormActionTap from '@/components/app/FormActionTap.vue';
import DatePicker from '@/components/app/game/DatePicker.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Skeleton } from '@/components/ui/skeleton';
import { transformDate } from '@/composables/useTransformDatePicker';
import games from '@/routes/games';
import { GameListSearchData } from '@/types/filters';
import { Deferred, router } from '@inertiajs/vue3';
import { DateValue, parseDate } from '@internationalized/date';
import { useMediaQuery } from '@vueuse/core';
import { ArrowUpDown } from 'lucide-vue-next';
import { ref, watch } from 'vue';

const isMediumLarge = useMediaQuery('(min-width: 848px)');

const props = defineProps<{
    genres?: string[];
    reloadOnly: string[];
}>();

const model = defineModel<GameListSearchData>();
const openPopover = ref<boolean>(false);

const handleClose = (isOpen: boolean) => {
    openPopover.value = isOpen;

    if (!openPopover.value) {
        if (model.value!.released_after) {
            model.value!.released_after = transformDate(model.value!.released_after);
        }
        if (model.value!.released_before) {
            model.value!.released_before = transformDate(model.value!.released_before);
        }
    }
};

const getMinValue = (date: any): undefined | DateValue => {
    if (!model.value!.released_after) return undefined;

    if (typeof date === 'string') return parseDate(date);

    return date;
};

watch(
    () => model.value!.released_after,
    () => {
        if (model.value!.released_before) {
            const before = new Date(transformDate(model.value!.released_before)).getTime();
            const after = new Date(transformDate(model.value!.released_after)).getTime();
            if (before < after) {
                model.value!.released_before = model.value!.released_after;
            }
        }
    },
);

const searchEntries = () =>
    router.get(games.index().url, Object.fromEntries(Object.entries(model.value!).filter(([, value]) => value !== '' && value != null)), {
        only: props.reloadOnly,
        preserveState: true,
        replace: true,
        onStart: () => (openPopover.value = false),
    });
</script>

<template>
    <div class="ml:grid-cols-[1fr_auto_auto] grid grid-cols-2 gap-2">
        <Input type="text" v-model="model!.title" class="max-ml:col-span-full" placeholder="Game title" @keyup.enter="searchEntries" />
        <Popover @update:open="handleClose" :default-open="openPopover">
            <PopoverTrigger as-child>
                <Button variant="outline">
                    <ArrowUpDown class="mt-0.5 size-4" />
                    Filters
                </Button>
            </PopoverTrigger>
            <PopoverContent :align="isMediumLarge ? 'end' : 'start'" class="flex w-[calc(100vw-3rem)] max-w-[25rem] flex-col gap-4">
                <div class="flex flex-col gap-2">
                    <p>Released after</p>
                    <DatePicker v-model="model!.released_after" trigger-button-class="w-full" />
                    <FormActionTap @click="model!.released_after = undefined" v-if="model!.released_after">Remove</FormActionTap>
                </div>
                <div class="flex flex-col gap-2">
                    <p>Released before</p>
                    <DatePicker v-model="model!.released_before" trigger-button-class="w-full" :min-value="getMinValue(model!.released_after)" />
                    <FormActionTap @click="model!.released_before = undefined" v-if="model!.released_before">Remove</FormActionTap>
                </div>
                <Deferred data="genres">
                    <template #fallback>
                        <Skeleton class="h-6 w-1/2" />
                        <Skeleton class="h-9 w-full" />
                    </template>

                    <div class="flex flex-col gap-2">
                        <p>Genre</p>
                        <Select v-model="model!.genre">
                            <SelectTrigger class="w-full">
                                <SelectValue placeholder="Select a genre" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem :value="null">No genre</SelectItem>
                                <SelectItem v-for="genre in genres" :key="genre" :value="genre">
                                    {{ genre }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <FormActionTap @click="model!.genre = ''" v-if="model!.genre">Remove</FormActionTap>
                    </div>
                </Deferred>
                <TextLink class="self-start" :href="games.index()" v-if="Object.keys({}).length > 0">Remove all filters</TextLink>
            </PopoverContent>
        </Popover>

        <Button type="submit" @click="searchEntries"> Search </Button>
    </div>
</template>
