<template>
  <AdminLayout>
    <Head title="Rad etilgan arizalar" />
    <PageBreadcrumb page-title="Rad etilgan arizalar" />

    <ComponentCard
      title="Rad etilgan arizalar"
      desc="Bu yerda registrator yoki admin tomonidan rad etilgan arizalar va kim rad etgani ko'rinadi."
    >
      <div class="mb-4 grid gap-3 md:grid-cols-2">
        <input
          v-model="search"
          type="text"
          placeholder="FIO, fakultet yoki reviewer bo'yicha qidiring..."
          class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 outline-none ring-indigo-200 transition focus:ring dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
        />
        <select
          v-model="direction"
          class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 outline-none ring-indigo-200 transition focus:ring dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
        >
          <option value="">Barcha yo'nalishlar</option>
          <option v-for="item in directions" :key="item" :value="item">{{ item }}</option>
        </select>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-[1560px] w-full text-sm">
          <thead class="bg-gray-50 dark:bg-gray-800/70">
            <tr>
              <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">#</th>
              <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">FIO</th>
              <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Fakultet</th>
              <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Yo'nalish</th>
              <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Registrator status</th>
              <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Registrator sababi</th>
              <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Admin status</th>
              <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Admin sababi</th>
              <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Yakuniy status</th>
              <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Yakuniy sabab</th>
              <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Rad etilgan bosqich</th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="grant in grants"
              :key="grant.id"
              class="border-t border-gray-100 dark:border-gray-800"
            >
              <td class="p-3 text-gray-700 dark:text-gray-200">{{ grant.id }}</td>
              <td class="p-3 font-medium text-gray-700 dark:text-gray-200">{{ grant.fio }}</td>
              <td class="p-3 text-gray-700 dark:text-gray-200">{{ grant.faculty }}</td>
              <td class="p-3 text-gray-700 dark:text-gray-200">{{ grant.direction }}</td>
              <td class="p-3" :class="statusClass(grant.reg_status)">{{ formatStatus(grant.reg_status) }}</td>
              <td class="p-3 text-gray-700 dark:text-gray-200">{{ grant.reg_rejection_reason }}</td>
              <td class="p-3" :class="statusClass(grant.admin_status)">{{ formatStatus(grant.admin_status) }}</td>
              <td class="p-3 text-gray-700 dark:text-gray-200">{{ grant.admin_rejection_reason }}</td>
              <td class="p-3" :class="statusClass(grant.final_status)">{{ formatStatus(grant.final_status) }}</td>
              <td class="p-3 text-gray-700 dark:text-gray-200">{{ grant.final_rejection_reason }}</td>
              <td class="p-3">
                <span class="rounded-full bg-rose-100 px-2.5 py-1 text-xs font-semibold text-rose-700 dark:bg-rose-500/20 dark:text-rose-300">
                  {{ grant.rejected_stage }}
                </span>
              </td>
            </tr>

            <tr v-if="grants.length === 0">
              <td colspan="10" class="p-6 text-center text-sm text-gray-500 dark:text-gray-400">
                Rad etilgan arizalar topilmadi.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </ComponentCard>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import { onBeforeUnmount, ref, watch } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'

type RejectedGrant = {
  id: number
  fio: string
  faculty: string | null
  direction: string | null
  reg_status: string | null
  reg_rejection_reason: string
  admin_status: string | null
  admin_rejection_reason: string
  final_status: string | null
  final_rejection_reason: string
  rejected_stage: string
}

const props = defineProps<{
  grants: RejectedGrant[]
  directions?: string[]
  filters?: {
    search?: string
    direction?: string
  }
}>()

const search = ref(props.filters?.search ?? '')
const direction = ref(props.filters?.direction ?? '')
let searchDebounceId: ReturnType<typeof setTimeout> | null = null

const statusClass = (status: string | null | undefined): string => {
  const normalized = (status ?? '').toLowerCase()

  if (normalized === 'approved') return 'text-emerald-600 font-semibold'
  if (normalized === 'rejected') return 'text-rose-600 font-semibold'

  return 'text-slate-500'
}

const formatStatus = (status: string | null | undefined): string => {
  if (!status) return '-'
  if (status.toLowerCase() === 'rejected') return 'Rad etildi'
  if (status.toLowerCase() === 'approved') return 'Tasdiqlangan'

  return status
}

watch([search, direction], ([searchValue, directionValue]) => {
  if (searchDebounceId) {
    clearTimeout(searchDebounceId)
  }

  searchDebounceId = setTimeout(() => {
    const params: Record<string, string> = {}

    if (searchValue) {
      params.search = searchValue
    }

    if (directionValue) {
      params.direction = directionValue
    }

    router.get('/grant/rejected', params, {
      preserveState: true,
      preserveScroll: true,
      replace: true,
      only: ['grants', 'directions', 'filters'],
    })
  }, 300)
})

onBeforeUnmount(() => {
  if (searchDebounceId) {
    clearTimeout(searchDebounceId)
  }
})
</script>
