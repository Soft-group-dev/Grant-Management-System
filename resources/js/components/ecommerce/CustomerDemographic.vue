<template>
  <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">
    <div>
      <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Fakultetlar taqsimoti</h3>
      <p class="mt-1 text-gray-500 text-theme-sm dark:text-gray-400">
        Eng ko'p ariza kelgan fakultetlar (dekan va arizalar soni bilan)
      </p>
    </div>

    <div class="mt-5 space-y-3">
      <div
        v-for="faculty in facultyDistribution"
        :key="faculty.faculty_name"
        class="rounded-xl border border-gray-200 p-3 dark:border-gray-800"
      >
        <div class="flex items-start justify-between gap-3">
          <div class="min-w-0">
            <p class="truncate font-semibold text-gray-800 text-theme-sm dark:text-white/90">{{ faculty.faculty_name }}</p>
            <p class="mt-0.5 truncate text-xs text-gray-500 dark:text-gray-400">Dekan: {{ faculty.dean_full_name }}</p>
          </div>
          <p class="shrink-0 font-bold text-indigo-600 text-theme-sm dark:text-indigo-300">{{ faculty.applications_count }} ta</p>
        </div>
        <div class="mt-2 h-2 rounded bg-gray-200 dark:bg-gray-800">
          <div
            class="h-full rounded bg-indigo-500"
            :style="{ width: `${facultySharePercent(faculty.applications_count)}%` }"
          ></div>
        </div>
      </div>

      <div v-if="!facultyDistribution.length" class="rounded-xl border border-dashed border-gray-300 p-4 text-sm text-gray-500 dark:border-gray-700 dark:text-gray-400">
        Hozircha fakultetlar bo'yicha ariza ma'lumoti yo'q.
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'

const page = usePage()

const facultyDistribution = computed(
  () => page.props.dashboardStats?.facultyDistribution ?? [],
)

const maxApplicationsCount = computed(() => {
  if (!facultyDistribution.value.length) {
    return 1
  }

  return Math.max(...facultyDistribution.value.map((item) => item.applications_count), 1)
})

const facultySharePercent = (count) => {
  return Number(((count / maxApplicationsCount.value) * 100).toFixed(2))
}
</script>
