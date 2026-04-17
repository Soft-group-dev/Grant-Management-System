<script setup>
import AppContent from '@/components/AppContent.vue';
import AppHeader from '@/components/AppHeader.vue';
import AppShell from '@/components/AppShell.vue';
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
    <AppShell variant="header">
        <AppHeader :breadcrumbs="props.breadcrumbs" />
        <AppContent variant="header">
            <slot />
        </AppContent>
        <Toaster />
    </AppShell>
</template>
