<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import { showError, showSuccess } from '@/lib/swal'

defineOptions({ name: 'InformationIndexPage' })

type InformationItem = {
  id: number
  application_start_date: string
  application_end_date: string
  allocated_amount: string | number
  grant_winners_count: number | string | null
}

type FacultyItem = {
  id: number
  name: string
  dean_full_name: string
}

type DirectionItem = {
  id: number
  name: string
  deputy_dean_full_name: string
  faculty_id: number
  faculty?: { id: number; name: string }
}

type GroupItem = {
  id: number
  faculty_id: number
  direction_id: number
  name: string
  faculty?: { id: number; name: string }
  direction?: { id: number; name: string }
}

const props = defineProps<{
  informationItems: InformationItem[]
  faculties: FacultyItem[]
  directions: DirectionItem[]
  groups: GroupItem[]
}>()

const pageTitle = ref('Informations')
const modalType = ref<null | 'information' | 'faculty' | 'direction' | 'group'>(null)
const modalMode = ref<'create' | 'edit'>('create')
const showDeleteModal = ref(false)
const deleteEntity = ref<'information' | 'faculty' | 'direction' | 'group' | null>(null)
const selectedId = ref<number | null>(null)

const informationForm = ref({
  application_start_date: '',
  application_end_date: '',
  allocated_amount: '',
  grant_winners_count: '',
})

const facultyForm = ref({
  name: '',
  dean_full_name: '',
})

const directionForm = ref({
  faculty_id: '',
  name: '',
  deputy_dean_full_name: '',
})

const groupForm = ref({
  faculty_id: '',
  direction_id: '',
  name: '',
})

const availableDirectionsForGroup = computed(() => {
  if (!groupForm.value.faculty_id) {
    return []
  }

  const selectedFacultyId = Number(groupForm.value.faculty_id)

  return props.directions.filter((direction) => direction.faculty_id === selectedFacultyId)
})

const selectedLabel = computed(() => {
  if (!selectedId.value) {
    return ''
  }

  if (deleteEntity.value === 'faculty') {
    return props.faculties.find((item) => item.id === selectedId.value)?.name ?? ''
  }

  if (deleteEntity.value === 'direction') {
    return props.directions.find((item) => item.id === selectedId.value)?.name ?? ''
  }

  if (deleteEntity.value === 'group') {
    return props.groups.find((item) => item.id === selectedId.value)?.name ?? ''
  }

  return `#${selectedId.value}`
})

const resetForms = () => {
  informationForm.value = {
    application_start_date: '',
    application_end_date: '',
    allocated_amount: '',
    grant_winners_count: '',
  }
  facultyForm.value = {
    name: '',
    dean_full_name: '',
  }
  directionForm.value = {
    faculty_id: '',
    name: '',
    deputy_dean_full_name: '',
  }
  groupForm.value = {
    faculty_id: '',
    direction_id: '',
    name: '',
  }
}

const openCreate = (type: 'information' | 'faculty' | 'direction' | 'group') => {
  modalType.value = type
  modalMode.value = 'create'
  selectedId.value = null
  resetForms()
}

const openEditInformation = (item: InformationItem) => {
  modalType.value = 'information'
  modalMode.value = 'edit'
  selectedId.value = item.id
  informationForm.value = {
    application_start_date: item.application_start_date,
    application_end_date: item.application_end_date,
    allocated_amount: String(item.allocated_amount),
    grant_winners_count: item.grant_winners_count !== null ? String(item.grant_winners_count) : '',
  }
}

const openEditFaculty = (item: FacultyItem) => {
  modalType.value = 'faculty'
  modalMode.value = 'edit'
  selectedId.value = item.id
  facultyForm.value = {
    name: item.name,
    dean_full_name: item.dean_full_name,
  }
}

const openEditDirection = (item: DirectionItem) => {
  modalType.value = 'direction'
  modalMode.value = 'edit'
  selectedId.value = item.id
  directionForm.value = {
    faculty_id: String(item.faculty_id),
    name: item.name,
    deputy_dean_full_name: item.deputy_dean_full_name,
  }
}

const openEditGroup = (item: GroupItem) => {
  modalType.value = 'group'
  modalMode.value = 'edit'
  selectedId.value = item.id
  groupForm.value = {
    faculty_id: String(item.faculty_id),
    direction_id: String(item.direction_id),
    name: item.name,
  }
}

const closeModals = () => {
  modalType.value = null
  showDeleteModal.value = false
  deleteEntity.value = null
  selectedId.value = null
}

const openDelete = (entity: 'information' | 'faculty' | 'direction' | 'group', id: number) => {
  selectedId.value = id
  deleteEntity.value = entity
  showDeleteModal.value = true
}

const submitModal = () => {
  if (modalType.value === 'information') {
    if (modalMode.value === 'create') {
      router.post('/information', informationForm.value, {
        onSuccess: () => {
          closeModals()
          showSuccess('Information qo\'shildi')
        },
        onError: (errors) => showError(Object.values(errors).flat().join('\n')),
      })
      return
    }

    router.put(`/information/${selectedId.value}`, informationForm.value, {
      onSuccess: () => {
        closeModals()
        showSuccess('Information yangilandi')
      },
      onError: (errors) => showError(Object.values(errors).flat().join('\n')),
    })
    return
  }

  if (modalType.value === 'faculty') {
    if (modalMode.value === 'create') {
      router.post('/information/faculties', facultyForm.value, {
        onSuccess: () => {
          closeModals()
          showSuccess('Fakultet qo\'shildi')
        },
        onError: (errors) => showError(Object.values(errors).flat().join('\n')),
      })
      return
    }

    router.put(`/information/faculties/${selectedId.value}`, facultyForm.value, {
      onSuccess: () => {
        closeModals()
        showSuccess('Fakultet yangilandi')
      },
      onError: (errors) => showError(Object.values(errors).flat().join('\n')),
    })
    return
  }

  if (modalType.value === 'direction') {
    if (modalMode.value === 'create') {
      router.post('/information/directions', directionForm.value, {
        onSuccess: () => {
          closeModals()
          showSuccess('Yo\'nalish qo\'shildi')
        },
        onError: (errors) => showError(Object.values(errors).flat().join('\n')),
      })
      return
    }

    router.put(`/information/directions/${selectedId.value}`, directionForm.value, {
      onSuccess: () => {
        closeModals()
        showSuccess('Yo\'nalish yangilandi')
      },
      onError: (errors) => showError(Object.values(errors).flat().join('\n')),
    })
    return
  }

  if (modalType.value === 'group') {
    if (modalMode.value === 'create') {
      router.post('/information/groups', groupForm.value, {
        onSuccess: () => {
          closeModals()
          showSuccess('Guruh qo\'shildi')
        },
        onError: (errors) => showError(Object.values(errors).flat().join('\n')),
      })
      return
    }

    router.put(`/information/groups/${selectedId.value}`, groupForm.value, {
      onSuccess: () => {
        closeModals()
        showSuccess('Guruh yangilandi')
      },
      onError: (errors) => showError(Object.values(errors).flat().join('\n')),
    })
  }
}

const submitDelete = () => {
  if (!selectedId.value || !deleteEntity.value) {
    return
  }

  const endpointMap = {
    information: `/information/${selectedId.value}`,
    faculty: `/information/faculties/${selectedId.value}`,
    direction: `/information/directions/${selectedId.value}`,
    group: `/information/groups/${selectedId.value}`,
  } as const

  router.delete(endpointMap[deleteEntity.value], {
    onSuccess: () => {
      closeModals()
      showSuccess('O\'chirildi')
    },
    onError: (errors) => showError(Object.values(errors).flat().join('\n')),
  })
}

const formatAllocatedAmount = (value: string | number): string => {
  const amount = Number(value)

  if (Number.isNaN(amount)) {
    return String(value)
  }

  return `${amount} so'm`
}
</script>

<template>
  <AdminLayout>
    <Head title="Informations" />
    <PageBreadcrumb :page-title="pageTitle" />

    <div class="space-y-6">
      <div class="rounded-2xl border border-gray-200 bg-white p-4">
        <div class="flex flex-wrap gap-2">
          <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white" @click="openCreate('information')">+ Ma'lumot.</button>
          <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white" @click="openCreate('faculty')">+ Fakultet.</button>
          <button class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white" @click="openCreate('direction')">+ Yo'nalish</button>
          <button class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white" @click="openCreate('group')">+ Guruh</button>
        </div>
      </div>

      <div class="grid gap-6 xl:grid-cols-4">
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm xl:col-span-1">
          <div class="overflow-x-auto">
          <table class="min-w-[760px] w-full text-sm">
            <thead class="bg-gray-50">
              <tr>
                <th class="p-3 text-left">Boshlanish</th>
                <th class="p-3 text-left">Tugash</th>
                <th class="p-3 text-left">Ajratilgan summa (so'm)</th>
                <th class="p-3 text-left">Grant sovrindorlari soni</th>
                <th class="p-3 text-left">Amal</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in informationItems" :key="item.id" class="border-t border-gray-100">
                <td class="p-3">{{ item.application_start_date }}</td>
                <td class="p-3">{{ item.application_end_date }}</td>
                <td class="p-3">{{ formatAllocatedAmount(item.allocated_amount) }}</td>
                <td class="p-3">{{ item.grant_winners_count ?? '-' }}</td>
                <td class="p-3">
                  <div class="flex gap-1 whitespace-nowrap">
                    <button class="rounded bg-amber-500 px-2 py-1 text-xs text-white" @click="openEditInformation(item)">Edit</button>
                    <button class="rounded bg-rose-600 px-2 py-1 text-xs text-white" @click="openDelete('information', item.id)">Del</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
          </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm xl:col-span-1">
          <div class="overflow-x-auto">
          <table class="min-w-[420px] w-full text-sm">
            <thead class="bg-gray-50">
              <tr>
                <th class="p-3 text-left">Fakultet</th>
                <th class="p-3 text-left">Dekan</th>
                <th class="p-3 text-left">Amal</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="faculty in faculties" :key="faculty.id" class="border-t border-gray-100">
                <td class="p-3">{{ faculty.name }}</td>
                <td class="p-3">{{ faculty.dean_full_name }}</td>
                <td class="p-3">
                  <div class="flex flex-wrap gap-1 whitespace-nowrap">
                    <button class="rounded bg-amber-500 px-2 py-1 text-xs text-white" @click="openEditFaculty(faculty)">Edit</button>
                    <button class="rounded bg-rose-600 px-2 py-1 text-xs text-white" @click="openDelete('faculty', faculty.id)">Del</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
          </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm xl:col-span-1">
          <div class="overflow-x-auto">
          <table class="min-w-[560px] w-full text-sm">
            <thead class="bg-gray-50">
              <tr>
                <th class="p-3 text-left">Yo'nalish</th>
                <th class="p-3 text-left">Fakultet</th>
                <th class="p-3 text-left">Zamdekan</th>
                <th class="p-3 text-left">Amal</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="direction in directions" :key="direction.id" class="border-t border-gray-100">
                <td class="p-3">{{ direction.name }}</td>
                <td class="p-3">{{ direction.faculty?.name }}</td>
                <td class="p-3">{{ direction.deputy_dean_full_name }}</td>
                <td class="p-3">
                  <div class="flex flex-wrap gap-1 whitespace-nowrap">
                    <button class="rounded bg-amber-500 px-2 py-1 text-xs text-white" @click="openEditDirection(direction)">Edit</button>
                    <button class="rounded bg-rose-600 px-2 py-1 text-xs text-white" @click="openDelete('direction', direction.id)">Del</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
          </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm xl:col-span-1">
          <div class="overflow-x-auto">
          <table class="min-w-[560px] w-full text-sm">
            <thead class="bg-gray-50">
              <tr>
                <th class="p-3 text-left">Guruh</th>
                <th class="p-3 text-left">Fakultet</th>
                <th class="p-3 text-left">Yo'nalish</th>
                <th class="p-3 text-left">Amal</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="group in groups" :key="group.id" class="border-t border-gray-100">
                <td class="p-3">{{ group.name }}</td>
                <td class="p-3">{{ group.faculty?.name }}</td>
                <td class="p-3">{{ group.direction?.name }}</td>
                <td class="p-3">
                  <div class="flex flex-wrap gap-1 whitespace-nowrap">
                    <button class="rounded bg-amber-500 px-2 py-1 text-xs text-white" @click="openEditGroup(group)">Edit</button>
                    <button class="rounded bg-rose-600 px-2 py-1 text-xs text-white" @click="openDelete('group', group.id)">Del</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
          </div>
        </div>
      </div>
    </div>

    <div v-if="modalType" class="fixed inset-0 z-[100001] flex items-center justify-center bg-black/40 p-3">
      <div class="w-full max-w-lg rounded-xl bg-white p-5">
        <h3 class="mb-4 text-lg font-semibold text-gray-900">
          {{ modalMode === 'create' ? "Yangi ma'lumot" : "Tahrirlash" }}
        </h3>

        <div v-if="modalType === 'information'" class="space-y-3">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Ariza boshlanish sanasi</label>
            <input v-model="informationForm.application_start_date" type="date" class="w-full rounded-lg border border-gray-300 px-3 py-2" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Ariza tugash sanasi</label>
            <input v-model="informationForm.application_end_date" type="date" class="w-full rounded-lg border border-gray-300 px-3 py-2" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Ajratilgan summa (so'm)</label>
            <input v-model="informationForm.allocated_amount" type="number" min="0" class="w-full rounded-lg border border-gray-300 px-3 py-2" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Grant sovrindorlari soni</label>
            <input v-model="informationForm.grant_winners_count" type="number" min="0" class="w-full rounded-lg border border-gray-300 px-3 py-2" />
          </div>
        </div>

        <div v-else-if="modalType === 'faculty'" class="space-y-3">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Fakultet nomi</label>
            <input v-model="facultyForm.name" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Dekan ismi-familyasi</label>
            <input v-model="facultyForm.dean_full_name" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2" />
          </div>
        </div>

        <div v-else-if="modalType === 'direction'" class="space-y-3">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Fakultet</label>
            <select v-model="directionForm.faculty_id" class="w-full rounded-lg border border-gray-300 px-3 py-2">
              <option value="">Fakultetni tanlang</option>
              <option v-for="faculty in faculties" :key="faculty.id" :value="String(faculty.id)">
                {{ faculty.name }}
              </option>
            </select>
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Yo'nalish nomi</label>
            <input v-model="directionForm.name" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Yo'nalish zamdekanining ismi</label>
            <input v-model="directionForm.deputy_dean_full_name" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2" />
          </div>
        </div>

        <div v-else class="space-y-3">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Fakultet</label>
            <select
              v-model="groupForm.faculty_id"
              class="w-full rounded-lg border border-gray-300 px-3 py-2"
              @change="groupForm.direction_id = ''"
            >
              <option value="">Fakultetni tanlang</option>
              <option v-for="faculty in faculties" :key="faculty.id" :value="String(faculty.id)">
                {{ faculty.name }}
              </option>
            </select>
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Yo'nalish</label>
            <select
              v-model="groupForm.direction_id"
              class="w-full rounded-lg border border-gray-300 px-3 py-2"
              :disabled="!groupForm.faculty_id"
            >
              <option value="">Yo'nalishni tanlang</option>
              <option
                v-for="direction in availableDirectionsForGroup"
                :key="direction.id"
                :value="String(direction.id)"
              >
                {{ direction.name }}
              </option>
            </select>
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Guruh nomi</label>
            <input v-model="groupForm.name" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2" />
          </div>
        </div>

        <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:justify-end">
          <button class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50 sm:w-auto" @click="closeModals">Bekor qilish</button>
          <button class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 sm:w-auto" @click="submitModal">Saqlash</button>
        </div>
      </div>
    </div>

    <div v-if="showDeleteModal" class="fixed inset-0 z-[100001] flex items-center justify-center bg-black/40 p-3">
      <div class="w-full max-w-sm rounded-xl bg-white p-5 text-center">
        <h3 class="text-lg font-semibold text-gray-900">O'chirishni tasdiqlang</h3>
        <p class="mt-2 text-sm text-gray-500">{{ selectedLabel }} ni o'chirmoqchimisiz?</p>
        <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:justify-center">
          <button class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50 sm:w-auto" @click="closeModals">Yo'q</button>
          <button class="w-full rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700 sm:w-auto" @click="submitDelete">Ha, o'chirish</button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
