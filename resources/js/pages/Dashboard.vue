<template>
  <AdminLayout>
    <Head title="Dashboard" />
    <PageBreadcrumb page-title="Dashboard" />
    <div class="grid grid-cols-12 gap-4 md:gap-6">
      
      <div class="col-span-12 space-y-6 xl:col-span-8">
        <EcommerceMetrics />
      </div>
      <div class="col-span-12 xl:col-span-4">
        <MonthlyTarget />
      </div>

      <div class="col-span-12 xl:col-span-5">
        <CustomerDemographic />
      </div>
      <div class="col-span-12 xl:col-span-7">
        <RecentOrders />
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import AdminLayout from '../components/layout/AdminLayout.vue';
import PageBreadcrumb from '../components/common/PageBreadcrumb.vue';
import CustomerDemographic from '../components/ecommerce/CustomerDemographic.vue';
import EcommerceMetrics from '../components/ecommerce/EcommerceMetrics.vue';
import MonthlyTarget from '../components/ecommerce/MonthlyTarget.vue';
import RecentOrders from '../components/ecommerce/RecentOrders.vue';
</script>
