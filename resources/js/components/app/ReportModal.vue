<script setup lang="ts">
import CanInteract from '@/components/app/CanInteract.vue';
import FormButton from '@/components/app/FormButton.vue';
import { buttonVariants } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle, DialogTrigger } from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import { RadioGroup, RadioGroupItem } from '@/components/ui/radio-group';
import { ScrollArea } from '@/components/ui/scroll-area';
import reports from '@/routes/reports';
import { ReportableType, SharedData } from '@/types';
import { useForm, usePage } from '@inertiajs/vue3';
import { AlertTriangle } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const reportReasons = computed((): Record<number, string> => usePage<SharedData>().props.report_reasons);

const props = withDefaults(
    defineProps<{
        contentId: string;
        contentType: ReportableType;
        triggerClass?: string;
        showIcon?: boolean;
        showText?: boolean;
        reloadOnly?: string[];
    }>(),
    {
        showIcon: false,
        showText: true,
        triggerClass: () => buttonVariants({ variant: 'destructive' }),
        reloadOnly: () => ['flash'],
    },
);

const reportForm = useForm({
    reason: '',
    id: props.contentId,
    type: props.contentType,
});

const handleSubmit = (e: Event) => {
    e.preventDefault();
    reportForm.submit(reports.store(), {
        preserveScroll: true,
        onFinish: () => {
            reportForm.reset();
            isOpen.value = false;
        },
        only: props.reloadOnly,
    });
};

const isOpen = ref<boolean>(false);
</script>

<template>
    <CanInteract>
        <Dialog :open="isOpen" @update:open="isOpen = $event">
            <DialogTrigger :class="triggerClass">
                <AlertTriangle class="mt-0.5 size-4" v-if="showIcon" />
                <span v-if="showText">Report</span>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Report content</DialogTitle>
                    <DialogDescription>Choose the reason and let us know something's wrong</DialogDescription>
                </DialogHeader>

                <RadioGroup v-model="reportForm.reason">
                    <ScrollArea>
                        <div class="grid max-h-[75vh] justify-items-start gap-3">
                            <div class="flex items-center space-x-2 [&>*]:cursor-pointer" v-for="(reason, i) in reportReasons" :key="reason">
                                <RadioGroupItem :id="`reason_${i}`" :value="reason" />
                                <Label :for="`reason_${i}`">{{ reason }}</Label>
                            </div>
                        </div>
                    </ScrollArea>
                </RadioGroup>

                <DialogFooter>
                    <FormButton
                        variant="destructive"
                        label="Submit report"
                        @click="handleSubmit"
                        :is-processing="reportForm.processing"
                        :disabled="reportForm.reason.length === 0"
                    />
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </CanInteract>
</template>
