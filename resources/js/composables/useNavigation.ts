import { userCanAddGame, userHasSpecialPermissions } from '@/composables/useCanInteract';
import { useCurrentUser } from '@/composables/useUser';
import { home } from '@/routes';
import admin from '@/routes/admin';
import discussions from '@/routes/discussions';
import games from '@/routes/games';
import genres from '@/routes/genres';
import users from '@/routes/users';
import { NavItem } from '@/types';
import {
    Blocks,
    ChartNoAxesCombined,
    Gamepad2,
    Home,
    LayoutDashboard,
    MessageCircle,
    MessageCircleWarning,
    Plus,
    Rss,
    Star,
    UserIcon,
} from 'lucide-vue-next';
import { onBeforeMount } from 'vue';

export function getNavigationElements(): { [key: string]: NavItem[] } {
    const currentUser = useCurrentUser();

    const items = {
        app: [
            {
                title: 'Home',
                href: home(),
                icon: Home,
            },
        ],
        games: [
            {
                title: 'List of games',
                href: games.index(),
                icon: Gamepad2,
            },
        ],
        discussions: [
            {
                title: 'List of discussions',
                href: discussions.index(),
                icon: Rss,
            },
        ],
        genres: [
            {
                title: 'List of genres',
                href: genres.index(),
                icon: Blocks,
            },
        ],
        users: [
            {
                title: 'List of users',
                href: users.index(),
                icon: UserIcon,
            },
        ],
    };

    onBeforeMount(() => {
        if (currentUser.value.role !== 'guest') {
            items['app'].push({
                title: 'My reports',
                href: users.reports(),
                icon: MessageCircleWarning,
            });
        }
        if (userHasSpecialPermissions()) {
            items['app'].push({
                title: 'Dashboard',
                href: admin.dashboard(),
                icon: LayoutDashboard,
            });
        }

        if (userCanAddGame()) {
            items['games'].push({
                title: 'Add new game',
                href: games.create(),
                icon: Plus,
            });
        }
    });

    return items;
}

export function getAdminNavigationElements(): NavItem[] {
    return [
        {
            title: 'Dashboard',
            href: admin.dashboard(),
            icon: ChartNoAxesCombined,
        },
        {
            title: 'Games',
            href: admin.games.index(),
            icon: Gamepad2,
            group: 'admin.games',
        },
        {
            title: 'Reviews',
            href: admin.reviews.index(),
            icon: Star,
            group: 'admin.reviews',
        },
        {
            title: 'Discussions',
            href: admin.discussions.index(),
            icon: Rss,
            group: 'admin.discussions',
        },
        {
            title: 'Comments',
            href: admin.comments.index(),
            icon: MessageCircle,
            group: 'admin.comments',
        },
        {
            title: 'Genres',
            href: admin.genres.index(),
            icon: Blocks,
            group: 'admin.genres',
        },
        {
            title: 'Users',
            href: admin.users.index(),
            icon: UserIcon,
            group: 'admin.users',
        },
        {
            title: 'Reports',
            href: admin.reports.index(),
            icon: MessageCircleWarning,
            group: 'admin.reports',
        },
    ];
}
