<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover';
import { RangeCalendar } from '@/components/ui/range-calendar';
import { cn } from '@/lib/utils';
import { CalendarDate, getLocalTimeZone, parseDate, today } from '@internationalized/date';
import { CalendarIcon } from 'lucide-vue-next';
import { DateRange, DateValue } from 'reka-ui';
import { onBeforeMount, Ref, ref, watch } from 'vue';

type PresetValue = string | CalendarDate;

defineProps<{
    triggerButtonClass?: string;
    minValue?: DateValue;
    preset?: (PresetValue | PresetValue[])[];
}>();

const releasedAfterModel = defineModel<any>('released_after');
const releasedBeforeModel = defineModel<any>('released_before');

const start = releasedAfterModel.value || today(getLocalTimeZone());
const end = releasedBeforeModel.value || start.add({ days: 5 });

const dateRange = ref({
    start,
    end,
}) as Ref<DateRange>;

onBeforeMount(() => {
    if (typeof releasedAfterModel.value === 'string') {
        releasedAfterModel.value = parseDate(releasedAfterModel.value);
    }
    if (typeof releasedBeforeModel.value === 'string') {
        releasedBeforeModel.value = parseDate(releasedBeforeModel.value);
    }
});

watch(
    dateRange,
    () => {
        releasedAfterModel.value = dateRange.value.start;
        releasedBeforeModel.value = dateRange.value.end;
    },
    { deep: true },
);
</script>

<template>
    <Popover>
        <PopoverTrigger as-child>
            <Button variant="outline" :class="cn('w-full justify-start py-[24.75px] text-left font-normal', triggerButtonClass)">
                <CalendarIcon class="mr-2 h-4 w-4" />
                {{ `${dateRange.start} - ${dateRange.end}` || 'Pick a date' }}
            </Button>
        </PopoverTrigger>
        <PopoverContent class="w-auto p-0">
            <RangeCalendar
                v-model="dateRange"
                :number-of-months="2"
                disable-days-outside-current-view
                class="rounded-md border shadow-sm"
                :prevent-deselect="true"
                :week-starts-on="1"
                :paged-navigation="true"
            />
        </PopoverContent>
    </Popover>
</template>
