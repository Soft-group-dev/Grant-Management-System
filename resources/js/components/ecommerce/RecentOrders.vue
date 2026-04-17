<template>
  <div
    class="overflow-hidden rounded-2xl border border-gray-200 bg-white px-4 pb-3 pt-4 dark:border-gray-800 dark:bg-white/[0.03] sm:px-6"
  >
    <div class="flex flex-col gap-2 mb-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Fakultetelar taqsimodi</h3>
      </div>

      <div class="flex items-center gap-3">
       
      </div>
    </div>

    <div class="max-w-full overflow-x-auto custom-scrollbar">
      <table class="min-w-full">
        <thead>
          <tr class="border-t border-gray-100 dark:border-gray-800">
            <th class="py-3 text-left">
              <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400">Fakultet</p>
            </th>
            <th class="py-3 text-left">
              <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400">Dekan</p>
            </th>
            <th class="py-3 text-left">
              <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400">Arizalar soni</p>
            </th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="faculty in facultyRows"
            :key="faculty.faculty_name"
            class="border-t border-gray-100 dark:border-gray-800"
          >
            <td class="py-3 whitespace-nowrap">
              <div>
                <p class="font-medium text-gray-800 text-theme-sm dark:text-white/90">
                  {{ faculty.faculty_name }}
                </p>
              </div>
            </td>
            <td class="py-3 whitespace-nowrap">
              <p class="text-gray-500 text-theme-sm dark:text-gray-400">{{ faculty.dean_full_name }}</p>
            </td>
            <td class="py-3 whitespace-nowrap">
              <p class="font-semibold text-gray-700 text-theme-sm dark:text-gray-200">{{ faculty.applications_count }} ta</p>
            </td>
          </tr>
          <tr v-if="facultyRows.length === 0" class="border-t border-gray-100 dark:border-gray-800">
            <td colspan="3" class="py-4 text-center text-sm text-gray-500 dark:text-gray-400">
              Hozircha fakultetlar bo'yicha ariza ma'lumoti yo'q.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'

const page = usePage()

const facultyRows = computed(() => {
  const rows = page.props.dashboardStats?.facultyDistribution ?? []

  return [...rows].sort((a, b) => b.applications_count - a.applications_count)
})

</script>
