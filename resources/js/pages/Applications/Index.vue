<script setup lang="ts">
import { computed, onBeforeUnmount, ref, watch } from 'vue'
import { Head, router, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import { showError, showSuccess } from '@/lib/swal'
import type { AppPageProps } from '@/types'

defineOptions({ name: 'ApplicationsIndex' })

type GrantRow = {
  id: number | string
  reg_status?: string | null
  reg_rejection_reason?: string | null
  admin_status?: string | null
  admin_rejection_reason?: string | null
  final_status?: string | null
  final_rejection_reason?: string | null
  language_certificate?: string | null
  activity_file?: string | null
  language_certificate_url?: string | null
  activity_file_url?: string | null
  [key: string]: unknown
}

type FilePreview = {
  type: string
  url: string
  name: string
  mode: 'pdf' | 'word' | 'fallback'
  downloadUrl: string
}

/* ================= STATE ================= */
const modal = ref(false)
const selected = ref<GrantRow | null>(null)
const edit = ref<Partial<GrantRow>>({})
const filePreview = ref<FilePreview | null>(null)
const activeFileTab = ref<string | null>(null)
let searchDebounceId: ReturnType<typeof setTimeout> | null = null

/* ================= PROPS ================= */
const props = defineProps({
  grants: {
    type: Array,
    default: () => [],
  },
  directions: {
    type: Array,
    default: () => [],
  },
  filters: {
    type: Object,
    default: () => ({}),
  },
})

const search = ref(props.filters?.search ?? '')
const direction = ref(props.filters?.direction ?? '')
const page = usePage<AppPageProps>()
const currentUserRole = computed(() => page.props.auth?.user?.role ?? 'registrator')
const canEditRegistrar = computed(
  () => currentUserRole.value === 'superadmin' || currentUserRole.value === 'registrator',
)
const canEditAdminAndFinal = computed(
  () => currentUserRole.value === 'superadmin' || currentUserRole.value === 'admin',
)

/* ================= MODAL ================= */
const openModal = (g: GrantRow) => {
  const normalizeStatus = (status) => {
    if (!status || status === 'Jarayonda') {
      return 'pending'
    }

    return status
  }

  selected.value = g
  edit.value = {
    ...g,
    reg_status: normalizeStatus(g.reg_status),
    admin_status: normalizeStatus(g.admin_status),
    final_status: normalizeStatus(g.final_status),
  }
  filePreview.value = null
  activeFileTab.value = null
  modal.value = true
}

const closeModal = () => {
  modal.value = false
  selected.value = null
  edit.value = {}
  filePreview.value = null
  activeFileTab.value = null
}

/* ================= STATUS ================= */
const statusClass = (s?: string | null) => {
  if (s === 'approved') return 'text-green-600 font-bold'
  if (s === 'rejected') return 'text-red-600 font-bold'
  return 'text-gray-400'
}

/* ================= FILE PREVIEW ================= */
const resolveStorageUrl = (path: string): string => {
  if (path.startsWith('http://') || path.startsWith('https://')) {
    return path
  }

  if (path.startsWith('/')) {
    return `${window.location.origin}${path}`
  }

  return `${window.location.origin}/${path.replace(/^\/+/, '')}`
}

const openFilePreview = (fileType: 'language_certificate' | 'activity_file') => {
  activeFileTab.value = fileType
  
  const fileField = fileType === 'language_certificate'
    ? (selected.value?.language_certificate_url || selected.value?.language_certificate)
    : (selected.value?.activity_file_url || selected.value?.activity_file)

  if (fileField) {
    const downloadUrl = resolveStorageUrl(fileField)
    const isPdf = fileType === 'language_certificate'
    const isWord = fileType === 'activity_file'
    const previewUrl = `${downloadUrl}${downloadUrl.includes('?') ? '&' : '?'}preview=1`

    filePreview.value = {
      type: fileType,
      url: previewUrl,
      mode: isPdf ? 'pdf' : isWord ? 'word' : 'fallback',
      downloadUrl,
      name: fileType === 'language_certificate' ? 'Til sertifikati (PDF)' : 'Ijtimoiy faollik hujjati (Word)'
    }
  }
}

const closeFilePreview = () => {
  filePreview.value = null
  activeFileTab.value = null
}

/* ================= REQUEST ================= */
const request = (url: string, data: Record<string, unknown>, msg: string) => {
  router.patch(url, data, {
    onSuccess: () => {
      showSuccess(msg)
      router.reload({
        only: ['grants'],
        preserveState: true,
        preserveScroll: true,
      })
    },
    onError: (e: Record<string, string | string[]>) => {
      showError(Object.values(e).flat().join('\n'), 'Saqlashda xatolik')
    }
  })
}

/* ================= SAVE ================= */
const saveRegistrar = () => {
  if (!selected.value || !canEditRegistrar.value) {
    return
  }

  request(`/grants/${selected.value.id}/registrar`, {
    gpa: edit.value.gpa,
    absences: edit.value.absences,
    reg_status: edit.value.reg_status,
    reg_rejection_reason: edit.value.reg_rejection_reason,
  }, 'Registrar ma\'lumotlari saqlandi')
}

const saveAdmin = () => {
  if (!selected.value || !canEditAdminAndFinal.value) {
    return
  }

  request(`/grants/${selected.value.id}/admin`, {
    lang: edit.value.lang,
    admin_status: edit.value.admin_status,
    admin_rejection_reason: edit.value.admin_rejection_reason,
  }, 'Admin ma\'lumotlari saqlandi')
}

const saveDean = () => {
  if (!selected.value || !canEditAdminAndFinal.value) {
    return
  }

  request(`/grants/${selected.value.id}/dean`, {
    grant_score: edit.value.grant_score,
    final_status: edit.value.final_status,
    final_rejection_reason: edit.value.final_rejection_reason,
  }, 'Dekan ma\'lumotlari saqlandi')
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

    router.get('/grant-application', params, {
      preserveScroll: true,
      replace: true,
    })
  }, 300)
})

onBeforeUnmount(() => {
  if (searchDebounceId) {
    clearTimeout(searchDebounceId)
  }
})

</script>

<template>
  <AdminLayout>
    <Head title="Grant boshqaruvi" />
    <PageBreadcrumb page-title="Arizalar" />

    <div class="min-h-screen space-y-6 bg-gray-50 p-4 dark:bg-gray-950 md:p-6">

    <!-- ================= SEARCH ================= -->
    <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900 md:flex md:items-center md:gap-3">
      <input v-model="search" placeholder="Qidirish..." class="w-full rounded-lg border border-gray-200 bg-white p-2.5 text-sm text-gray-900 outline-none ring-indigo-200 transition focus:ring dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100 md:w-1/3" />
      <select v-model="direction" class="mt-3 w-full rounded-lg border border-gray-200 bg-white p-2.5 text-sm text-gray-900 outline-none ring-indigo-200 transition focus:ring dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100 md:mt-0 md:w-1/3">
        <option value="">Barcha yo'nalishlar</option>
        <option v-for="item in directions" :key="item" :value="item">{{ item }}</option>
      </select>
    </div>

    <!-- ================= TABLE ================= -->
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
      <table class="w-full text-sm">

        <thead class="bg-gray-50 dark:bg-gray-800/70">
          <tr>
            <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">#</th>
            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">FIO</th>
            <th class="hidden xl:table-cell text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Telefon</th>
            <th class="hidden xl:table-cell text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Email</th>
            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Fakultet</th>
            <th class="hidden lg:table-cell text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Yo'nalish</th>
            <th class="hidden xl:table-cell text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Kurs</th>
            <th class="hidden xl:table-cell text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Guruh</th>
            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Ball</th>
            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Grant</th>
            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Reg</th>
            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Admin</th>
            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Final</th>
            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Amal</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="g in grants" :key="g.id" class="border-t border-gray-100 dark:border-gray-800">
            <td class="p-3 text-gray-700 dark:text-gray-200">{{ g.id }}</td>
            <td class="text-gray-700 dark:text-gray-200">{{ g.fio }}</td>
            <td class="hidden xl:table-cell text-gray-700 dark:text-gray-200">{{ g.phone }}</td>
            <td class="hidden xl:table-cell text-gray-700 dark:text-gray-200">{{ g.email }}</td>
            <td class="text-gray-700 dark:text-gray-200">{{ g.faculty }}</td>
            <td class="hidden lg:table-cell text-gray-700 dark:text-gray-200">{{ g.direction }}</td>
            <td class="hidden xl:table-cell text-gray-700 dark:text-gray-200">{{ g.course }}</td>
            <td class="hidden xl:table-cell text-gray-700 dark:text-gray-200">{{ g.group }}</td>
            <td class="text-gray-700 dark:text-gray-200">{{ g.grant_score }}</td>
            <td class="font-bold text-blue-600">{{ g.grant_type }}</td>

            <td :class="statusClass(g.reg_status)">
              {{ g.reg_status ?? 'Jarayonda' }}
            </td>

            <td :class="statusClass(g.admin_status)">
              {{ g.admin_status ?? 'Jarayonda' }}
            </td>

            <td :class="statusClass(g.final_status)">
              {{ g.final_status ?? 'Jarajonda' }}
            </td>

            <td>
              <button class="rounded-lg bg-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-100 dark:hover:bg-gray-600" @click="openModal(g)">
                Tahrirlash
              </button>
            </td>
          </tr>
        </tbody>

      </table>
    </div>

    <!-- ================= EDIT MODAL  ================= -->
    <div v-if="modal" class="fixed inset-0 z-100000 bg-slate-950/65 p-4 md:p-6">
      <div class="mx-auto flex h-[92vh] max-w-6xl flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl dark:border-slate-800 dark:bg-slate-900">
        <header class="border-b border-slate-200 bg-white px-5 py-4 dark:border-slate-800 dark:bg-slate-900">
          <div class="flex flex-col items-start justify-between gap-4 sm:flex-row">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">Ariza tafsilotlari</p>
              <h2 class="mt-1 text-xl font-semibold text-slate-900 dark:text-white">{{ selected?.fio }}</h2>
              <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">ID: {{ selected?.id }} | Fakultet: {{ selected?.faculty }}</p>
            </div>
            <button class="w-full rounded-lg border border-slate-200 px-3 py-1.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800 sm:w-auto" @click="closeModal">
              Yopish
            </button>
          </div>
        </header>

        <div class="flex-1 overflow-y-auto bg-slate-50 p-4 md:p-6 dark:bg-slate-950/40">
          <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
            <div class="space-y-5 xl:col-span-8">


             <!-- ================= Registrator MODAL  ================= -->
              <section v-if="canEditRegistrar" class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-4 flex items-center justify-between">
                  <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Registrar</h3>
                  <span class="rounded-full bg-indigo-100 px-2.5 py-1 text-xs font-semibold text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300">{{ edit.reg_status }}</span>
                </div>
                <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                  <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">GPA</label>
                    <input v-model="edit.gpa" type="number" min="0" max="5" step="0.01" class="w-full rounded-lg border border-slate-200 bg-white p-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-indigo-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" />
                  </div>
                  <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">Qoldirilgan darslar</label>
                    <input v-model="edit.absences" type="number" class="w-full rounded-lg border border-slate-200 bg-white p-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-indigo-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" />
                  </div>
                  <div class="md:col-span-2">
                    <label class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">Holat</label>
                    <select v-model="edit.reg_status" class="w-full rounded-lg border border-slate-200 bg-white p-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-indigo-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                      <option value="pending">Jarayonda</option>
                      <option value="approved">Tasdiqlandi</option>
                      <option value="rejected">Rad etildi</option>
                    </select>
                  </div>
                  <div v-if="edit.reg_status === 'rejected'" class="md:col-span-2">
                    <label class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">Rad etish sababi</label>
                    <textarea v-model="edit.reg_rejection_reason" rows="3" class="w-full rounded-lg border border-slate-200 bg-white p-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-indigo-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" placeholder="Rad etish sababini yozing"></textarea>
                  </div>
                </div>
                <button class="mt-4 w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700 sm:w-auto" @click="saveRegistrar">
                  Registrar bo'limini saqlash
                </button>
              </section>
  <!-- ================= Registrator MODAL END ================= -->


    <!-- ================= Admin MODAL  ================= -->
              <section v-if="canEditAdminAndFinal" class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-4 flex items-center justify-between">
                  <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Admin</h3>
                  <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">{{ edit.admin_status }}</span>
                </div>
                <div class="space-y-3">
                  <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">Til darajasi</label>
                    <input v-model="edit.lang" class="w-full rounded-lg border border-slate-200 bg-white p-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-emerald-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" />
                  </div>
                  <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">Holat</label>
                    <select v-model="edit.admin_status" class="w-full rounded-lg border border-slate-200 bg-white p-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-emerald-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                      <option value="pending">Jarayonda</option>
                      <option value="approved">Tasdiqlandi</option>
                      <option value="rejected">Rad etildi</option>
                    </select>
                  </div>
                  <div v-if="edit.admin_status === 'rejected'">
                    <label class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">Rad etish sababi</label>
                    <textarea v-model="edit.admin_rejection_reason" rows="3" class="w-full rounded-lg border border-slate-200 bg-white p-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-emerald-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" placeholder="Rad etish sababini yozing"></textarea>
                  </div>
                  <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                    <button
                      v-if="selected?.language_certificate"
                      class="rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 dark:border-indigo-900/60 dark:bg-indigo-500/10 dark:text-indigo-300"
                      @click="openFilePreview('language_certificate')"
                    >
                      Til sertifikati (PDF)
                    </button>
                    <button
                      v-if="selected?.activity_file"
                      class="rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 dark:border-indigo-900/60 dark:bg-indigo-500/10 dark:text-indigo-300"
                      @click="openFilePreview('activity_file')"
                    >
                      Ijtimoiy faollik (DOCX)
                    </button>
                  </div>
                </div>
                <button class="mt-4 w-full rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700 sm:w-auto" @click="saveAdmin">
                  Admin bo'limini saqlash
                </button>
              </section>
  

    
              <section v-if="canEditAdminAndFinal" class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-4 flex items-center justify-between">
                  <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Final </h3>
                  <span class="rounded-full bg-violet-100 px-2.5 py-1 text-xs font-semibold text-violet-700 dark:bg-violet-500/20 dark:text-violet-300">{{ edit.final_status }}</span>
                </div>
                <div class="space-y-3">
                  <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">Grant bali</label>
                    <input v-model="edit.grant_score" type="number" step="0.01" class="w-full rounded-lg border border-slate-200 bg-white p-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-violet-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" />
                  </div>
                  <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">Holat</label>
                    <select v-model="edit.final_status" class="w-full rounded-lg border border-slate-200 bg-white p-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-violet-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                      <option value="pending">Jarayonda</option>
                      <option value="approved">Tasdiqlandi</option>
                      <option value="rejected">Rad etildi</option>
                    </select>
                  </div>
                  <div v-if="edit.final_status === 'rejected'">
                    <label class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">Rad etish sababi</label>
                    <textarea v-model="edit.final_rejection_reason" rows="3" class="w-full rounded-lg border border-slate-200 bg-white p-2.5 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-violet-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" placeholder="Rad etish sababini yozing"></textarea>
                  </div>
                </div>
                <button class="mt-4 w-full rounded-lg bg-violet-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-violet-700 sm:w-auto" @click="saveDean">
                  Final bo'limini saqlash
                </button>
              </section>
              <!-- ================= Admin MODAL END ================= -->
            </div>

            <aside class="xl:col-span-4">
              <section class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <h4 class="text-sm font-semibold text-slate-900 dark:text-white">Jonli xulosa</h4>
                <div class="mt-4 space-y-2 text-sm">
                  <div class="flex justify-between"><span class="text-slate-500 dark:text-slate-400">GPA</span><span class="font-semibold text-slate-900 dark:text-white">{{ edit.gpa || '-' }}</span></div>
                  <div class="flex justify-between"><span class="text-slate-500 dark:text-slate-400">Qoldirilgan darslar</span><span class="font-semibold text-slate-900 dark:text-white">{{ edit.absences || '-' }}</span></div>
                  <div class="flex justify-between"><span class="text-slate-500 dark:text-slate-400">Til</span><span class="font-semibold text-slate-900 dark:text-white">{{ edit.lang || '-' }}</span></div>
                  <div class="flex justify-between"><span class="text-slate-500 dark:text-slate-400">Grant bali</span><span class="font-semibold text-slate-900 dark:text-white">{{ edit.grant_score || '-' }}</span></div>
                </div>
              </section>
            </aside>
          </div>
        </div>

        <!-- ================= FILE PREVIEW SECOND MODAL ================= -->
        <div v-if="filePreview" class="absolute inset-0 z-100000 flex items-center justify-center bg-slate-950/70 p-4">
          <div class="flex h-[82vh] w-full max-w-5xl flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl dark:border-slate-800 dark:bg-slate-900">
            <header class="flex items-center justify-between border-b border-slate-200 px-4 py-3 dark:border-slate-800">
              <h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ filePreview.name }}</h3>
              <button class="rounded-lg border border-slate-200 px-2.5 py-1 text-sm font-semibold text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800" @click="closeFilePreview">
                Yopish
              </button>
            </header>
            <div class="flex-1 overflow-auto bg-slate-100 p-3 dark:bg-slate-950">
              <iframe
                v-if="filePreview.url && (filePreview.mode === 'pdf' || filePreview.mode === 'word')"
                :src="filePreview.url"
                class="h-full min-h-[540px] w-full rounded-lg border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900"
              ></iframe>
              <div
                v-else-if="filePreview.mode === 'fallback'"
                class="flex min-h-[540px] items-center justify-center rounded-lg border border-dashed border-slate-300 p-6 text-center text-slate-500 dark:border-slate-700 dark:text-slate-400"
              >
                Bu formatni oynada ko'rsatib bo'lmadi. "Yuklab olish" orqali oching.
              </div>
              <div v-else class="flex min-h-[540px] items-center justify-center rounded-lg border border-dashed border-slate-300 text-slate-500 dark:border-slate-700 dark:text-slate-400">
                Fayl yuklanmadi
              </div>
            </div>
            <footer class="flex flex-col gap-3 border-t border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900 sm:flex-row sm:justify-end">
              <a :href="filePreview.downloadUrl" target="_blank" class="w-full rounded-lg bg-blue-600 px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-blue-700 sm:w-auto">
                Yuklab olish
              </a>
              <button class="w-full rounded-lg bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-300 dark:bg-slate-700 dark:text-slate-100 dark:hover:bg-slate-600 sm:w-auto" @click="closeFilePreview">
                Yopish
              </button>
            </footer>
          </div>
        </div>
      </div>
    </div>

    </div>
  </AdminLayout>
</template>
