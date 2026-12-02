import { toUrl } from '@/lib/utils';
import type { InertiaLinkProps } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import type { ComputedRef, DeepReadonly } from 'vue';
import { computed, readonly } from 'vue';

export type UseCurrentUrlReturn = {
    currentUrl: DeepReadonly<ComputedRef<string>>;
    isCurrentUrl: (urlToCheck: NonNullable<InertiaLinkProps['href']>, currentUrl?: string, startsWith?: boolean) => boolean;
};

const page = usePage();
const currentUrlReactive = computed(() => new URL(page.url, typeof window !== 'undefined' ? window.location.origin : 'http://localhost').pathname);

export function useCurrentUrl(): UseCurrentUrlReturn {
    function isCurrentUrl(urlToCheck: NonNullable<InertiaLinkProps['href']>, currentUrl?: string, startsWith: boolean = false) {
        const urlToCompare = currentUrl ?? currentUrlReactive.value;
        const urlString = toUrl(urlToCheck);

        const comparePath = (path: string): boolean => (startsWith ? urlToCompare.startsWith(path) : path === urlToCompare);

        if (!urlString.startsWith('http')) {
            return comparePath(urlString);
        }

        try {
            const absoluteUrl = new URL(urlString);

            return comparePath(absoluteUrl.pathname);
        } catch {
            return false;
        }
    }

    return {
        currentUrl: readonly(currentUrlReactive),
        isCurrentUrl,
    };
}
