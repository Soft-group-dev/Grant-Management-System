<template>
  <Head title="Dashboard" />
  <AppLayout>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
      <div v-for="stat in stats" :key="stat.label" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500 font-medium">{{ stat.label }}</p>
        <p class="text-2xl font-bold mt-1 text-gray-800">{{ stat.value }}</p>
      </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
      <div class="p-5 border-b border-gray-100 flex justify-between items-center">
        <h3 class="font-bold text-gray-700">Recent Applications</h3>
        <Link href="/applications" class="text-blue-600 text-sm font-medium hover:underline">View All</Link>
      </div>
      <table class="w-full text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
          <tr>
            <th class="px-6 py-4">Student</th>
            <th class="px-6 py-4">GPA</th>
            <th class="px-6 py-4">Current Stage</th>
            <th class="px-6 py-4 text-right">Date</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="app in recentApps" :key="app.id" class="hover:bg-gray-50 transition">
            <td class="px-6 py-4 font-medium">{{ app.student_name }}</td>
            <td class="px-6 py-4">{{ app.gpa }}</td>
            <td class="px-6 py-4">
              <StatusBadge :status="app.current_stage" />
            </td>
            <td class="px-6 py-4 text-right text-gray-400 text-sm">{{ app.created_at }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </AppLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';



defineProps({ stats: Array, recentApps: Array });
</script>