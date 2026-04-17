<script setup>
import AppContent from '@/components/AppContent.vue';
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import { Toaster } from '@/components/ui/sonner';
import { useNotificationsPoll } from '@/composables/useNotificationsPoll';
const props = defineProps({
    breadcrumbs: {
        type: Array,
        default: () => [],
    },
});

useNotificationsPoll();
</script>

<template>
    <AppShell variant="sidebar">
        <AppSidebar />
        <AppContent variant="sidebar" class="overflow-x-hidden">
            <AppSidebarHeader :breadcrumbs="props.breadcrumbs" />
            <slot />
        </AppContent>
        <Toaster />
    </AppShell>
</template>
