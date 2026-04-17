<template>
  <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900 sm:p-6">
    <div class="flex items-center justify-between">
      <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Javob berilgan arizalar</h3>
      <DropdownMenu :menu-items="menuItems">
        <template #icon>
          <svg
            width="20"
            height="20"
            viewBox="0 0 24 24"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            class="text-gray-400"
          >
            <path
              fillRule="evenodd"
              clipRule="evenodd"
              d="M10.2441 6C10.2441 5.0335 11.0276 4.25 11.9941 4.25H12.0041C12.9706 4.25 13.7541 5.0335 13.7541 6C13.7541 6.9665 12.9706 7.75 12.0041 7.75H11.9941C11.0276 7.75 10.2441 6.9665 10.2441 6ZM10.2441 18C10.2441 17.0335 11.0276 16.25 11.9941 16.25H12.0041C12.9706 16.25 13.7541 17.0335 13.7541 18C13.7541 18.9665 12.9706 19.75 12.0041 19.75H11.9941C11.0276 19.75 10.2441 18.9665 10.2441 18ZM11.9941 10.25C11.0276 10.25 10.2441 11.0335 10.2441 12C10.2441 12.9665 11.0276 13.75 11.9941 13.75H12.0041C12.9706 13.75 13.7541 12.9665 13.7541 12C13.7541 11.0335 12.9706 10.25 12.0041 10.25H11.9941Z"
              fill="currentColor"
            />
          </svg>
        </template>
      </DropdownMenu>
    </div>

    <p class="mt-3 text-center text-sm text-gray-500 dark:text-gray-400">
      Ko'rib chiqilgan arizalar:
      <span class="font-semibold text-gray-800 dark:text-gray-200">{{ reviewedApplications }}</span>
      ta
    </p>

    <div class="relative mt-2">
      <div id="chartTwo" class="h-full">
        <div class="radial-bar-chart">
          <VueApexCharts type="radialBar" height="300" :options="chartOptions" :series="series" />
        </div>
      </div>
    </div>

    <p class="mx-auto mt-3 max-w-[320px] text-center text-sm text-gray-500 dark:text-gray-400">
      Bugun ko'rib chiqilgan:
      <span class="font-semibold text-emerald-600 dark:text-emerald-400">{{ reviewedToday }}</span>
      ta
      <span class="text-xs text-gray-400">({{ reviewedTodayPercent }}%)</span>
    </p>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import DropdownMenu from '../common/DropdownMenu.vue'
import VueApexCharts from 'vue3-apexcharts'

const page = usePage()

const menuItems = [
  { label: 'View More', onClick: () => console.log('View More clicked') },
  { label: 'Delete', onClick: () => console.log('Delete clicked') },
]
const totalApplications = computed(() => page.props.dashboardStats?.totalApplications ?? 0)
const reviewedApplications = computed(() => page.props.dashboardStats?.reviewedApplications ?? 0)
const reviewedToday = computed(() => page.props.dashboardStats?.reviewedToday ?? 0)
const reviewedPercent = computed(() => {
  if (totalApplications.value <= 0) {
    return 0
  }

  return Number(((reviewedApplications.value / totalApplications.value) * 100).toFixed(2))
})
const reviewedTodayPercent = computed(() => {
  if (totalApplications.value <= 0) {
    return 0
  }

  return Number(((reviewedToday.value / totalApplications.value) * 100).toFixed(2))
})

const series = computed(() => [reviewedPercent.value])

const chartOptions = {
  colors: ['#465FFF'],
  chart: {
    fontFamily: 'Outfit, sans-serif',
    sparkline: {
      enabled: true,
    },
  },
  plotOptions: {
    radialBar: {
      startAngle: -90,
      endAngle: 90,
      hollow: {
        size: '80%',
      },
      track: {
        background: '#E4E7EC',
        strokeWidth: '100%',
        margin: 5,
      },
      dataLabels: {
        name: {
          show: false,
        },
        value: {
          fontSize: '36px',
          fontWeight: '600',
          offsetY: 18,
          color: '#1D2939',
          formatter: function (val) {
            return val.toFixed(2) + '%'
          },
        },
      },
    },
  },
  fill: {
    type: 'solid',
    colors: ['#465FFF'],
  },
  stroke: {
    lineCap: 'round',
  },
  labels: ['Progress'],
}
</script>

<style scoped>
.radial-bar-chart {
  width: 100%;
  max-width: 330px;
  margin: 0 auto;
}
</style>
