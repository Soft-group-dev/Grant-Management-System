<template>
  <aside
    :class="[
      'fixed z-[10000] mt-16 flex h-screen flex-col border-r border-gray-200 bg-white px-5 text-gray-900 transition-all duration-300 ease-in-out dark:border-gray-800 dark:bg-gray-900 lg:mt-0 lg:translate-x-0',
      isExpanded || isMobileOpen || isHovered ? 'lg:w-[290px]' : 'lg:w-[90px]',
      isMobileOpen ? 'translate-x-0 w-[290px]' : '-translate-x-full',
    ]"
    @mouseenter="!isExpanded && (isHovered = true)"
    @mouseleave="isHovered = false"
  >
    <div class="border-b border-gray-200 py-6 dark:border-gray-800">
      <div class="flex justify-center">
        <Link href="/dashboard" class="inline-flex">
          <img :src="'/images.png'" alt="GrantForm logo" class="h-12 w-auto rounded-xl sm:h-14" />
        </Link>
      </div>
    </div>

    <div class="mt-5 flex-1 overflow-y-auto">
      <div v-if="isExpanded || isHovered || isMobileOpen" class="mb-2 px-2">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">
          Navigation
        </p>
      </div>

      <nav class="flex flex-col gap-1.5">
        <Link
          v-for="item in menuItems"
          :key="item.name"
          :href="item.path"
          class="group relative flex items-center rounded-xl px-3 py-2.5 text-sm font-medium transition-colors duration-200"
          :class="
            isActive(item.path)
              ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300'
              : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800/80'
          "
        >
          <span
            class="mr-3 flex size-8 items-center justify-center rounded-lg transition-colors duration-200"
            :class="
              isActive(item.path)
                ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300'
                : 'bg-gray-100 text-gray-500 group-hover:text-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:group-hover:text-gray-200'
            "
          >
            <component :is="item.icon" />
          </span>
          <span v-if="isExpanded || isHovered || isMobileOpen" class="truncate">
            {{ item.name }}
          </span>
          <span
            v-if="item.path === '/grant-application' && (isExpanded || isHovered || isMobileOpen)"
            class="ml-auto inline-flex items-center rounded-md bg-indigo-100 px-1.5 py-0.5 text-[11px] font-semibold text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300"
          >
            {{ missingScoreApplicationCount }}
          </span>
          <span
            v-else-if="item.path === '/grant/table' && (isExpanded || isHovered || isMobileOpen)"
            class="ml-auto inline-flex items-center rounded-md bg-indigo-100 px-1.5 py-0.5 text-[11px] font-semibold text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300"
          >
            {{ missingGrantTypeCount }}
          </span>
          <span
            v-else-if="item.path === '/grant/rejected' && (isExpanded || isHovered || isMobileOpen)"
            class="ml-auto inline-flex items-center rounded-md bg-rose-100 px-1.5 py-0.5 text-[11px] font-semibold text-rose-700 dark:bg-rose-500/20 dark:text-rose-300"
          >
            {{ rejectedApplicationsCount }}
          </span>
          <span
            v-else-if="isActive(item.path) && (isExpanded || isHovered || isMobileOpen)"
            class="ml-auto inline-flex size-2 rounded-full bg-indigo-500"
          ></span>
        </Link>
      </nav>
    </div>

    
  </aside>
</template>

<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { DocsIcon, ErrorIcon, GridIcon, InfoCircleIcon, TableIcon, UserCircleIcon } from '../../icons';
import { useSidebar } from '@/composables/useSidebar';
import type { AppPageProps } from '@/types';

const page = usePage<AppPageProps>();
const { isExpanded, isMobileOpen, isHovered } = useSidebar();

const missingScoreApplicationCount = computed(
  () => page.props.applicationStats?.inProgressCount ?? 0,
);
const missingGrantTypeCount = computed(
  () => page.props.applicationStats?.missingGrantTypeCount ?? 0,
);
const rejectedApplicationsCount = computed(
  () => page.props.applicationStats?.rejectedCount ?? 0,
);

const currentUserRole = computed(
  () => (page.props.auth?.user?.role as string | undefined) ?? 'registrator',
);

const menuItems = computed(() => {
  const commonItems = [
    { name: 'Dashboard', path: '/dashboard', icon: GridIcon },
    {
      name: 'Arizalar',
      path: '/grant-application',
      icon: DocsIcon,
    },
  ];

  if (currentUserRole.value === 'superadmin') {
    return [
      ...commonItems,
      {
        name: 'Grantlar',
        path: '/grant/table',
        icon: TableIcon,
      },
      {
        name: 'Rad etilganlar',
        path: '/grant/rejected',
        icon: ErrorIcon,
      },
      { name: "Ma'lumotlar", path: '/information', icon: InfoCircleIcon },
      { name: 'Adminlar', path: '/users', icon: UserCircleIcon },
      { name: 'Profile', path: '/others/profile', icon: UserCircleIcon },
    ];
  }

  return commonItems;
});

const currentPath = computed(() => page.url.split('?')[0]);
const isActive = (path: string): boolean => currentPath.value === path;
</script>
