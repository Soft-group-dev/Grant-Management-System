<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppearanceTabs from '@/components/AppearanceTabs.vue';
import Heading from '@/components/Heading.vue';
import AdminLayout from '@/components/layout/AdminLayout.vue';
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue';

defineOptions({ name: 'AppearanceSettingsPage' });
</script>

<template>
    <AdminLayout>
        <Head title="Appearance settings" />
        <PageBreadcrumb page-title="Appearance settings" />

        <h1 class="sr-only">Appearance settings</h1>

        <div class="space-y-6 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 lg:p-6">
            <Heading
                variant="small"
                title="Appearance settings"
                description="Update your account's appearance settings"
            />
            <AppearanceTabs />
        </div>
    </AdminLayout>
</template>
