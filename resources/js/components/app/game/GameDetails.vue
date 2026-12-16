<script setup lang="ts">
import CanInteract from '@/components/app/CanInteract.vue';
import GameActions from '@/components/app/game/GameActions.vue';
import GameInfo from '@/components/app/game/GameInfo.vue';
import LazyAvatar from '@/components/app/LazyAvatar.vue';
import { Skeleton } from '@/components/ui/skeleton';
import { Game } from '@/types';
import { Deferred } from '@inertiajs/vue3';

defineProps<{
    game: Game;
    userLists: { [key: string]: boolean };
}>();
</script>

<template>
    <div class="grid gap-4 lg:grid-cols-[1fr_3.5fr]">
        <div class="grid gap-4 self-start max-lg:grid-cols-[1fr_auto]">
            <LazyAvatar :src="game.thumbnail" :alt="game.title" class="h-100 w-full" />
            <CanInteract>
                <Deferred data="userLists">
                    <template #fallback>
                        <div class="flex flex-col gap-3">
                            <Skeleton class="h-9 w-12" />
                            <Skeleton class="h-9 w-12" />
                        </div>
                    </template>

                    <GameActions :game :lists="userLists" />
                </Deferred>
            </CanInteract>
        </div>

        <GameInfo :game />
    </div>
</template>
