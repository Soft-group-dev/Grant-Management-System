<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import { showError, showSuccess } from '@/lib/swal'

defineOptions({ name: 'AdminsIndexPage' })

type RoleType = 'superadmin' | 'registrator' | 'admin'
type ManageableRole = 'registrator' | 'admin'

type UserItem = {
  id: number
  name: string
  email: string
  role: RoleType
  created_at: string
}

defineProps<{
  users: UserItem[]
}>()

const modalOpen = ref(false)
const mode = ref<'create' | 'edit'>('create')
const editingId = ref<number | null>(null)

const form = ref({
  name: '',
  email: '',
  role: 'registrator' as ManageableRole,
  password: '',
  password_confirmation: '',
})

const roleLabelMap: Record<RoleType, string> = {
  superadmin: 'Super Admin',
  registrator: 'Registrator',
  admin: 'Admin',
}

const pageTitle = computed(() => 'Adminlar')

const resetForm = () => {
  form.value = {
    name: '',
    email: '',
    role: 'registrator',
    password: '',
    password_confirmation: '',
  }
  editingId.value = null
}

const openCreate = (role: ManageableRole) => {
  mode.value = 'create'
  resetForm()
  form.value.role = role
  modalOpen.value = true
}

const openEdit = (user: UserItem) => {
  mode.value = 'edit'
  editingId.value = user.id
  form.value = {
    name: user.name,
    email: user.email,
    role: user.role === 'admin' ? 'admin' : 'registrator',
    password: '',
    password_confirmation: '',
  }
  modalOpen.value = true
}

const closeModal = () => {
  modalOpen.value = false
  resetForm()
}

const submit = () => {
  const payload = { ...form.value }

  if (mode.value === 'create') {
    router.post('/users', payload, {
      onSuccess: () => {
        closeModal()
        showSuccess('User yaratildi')
      },
      onError: (errors) => showError(Object.values(errors).flat().join('\n')),
    })
    return
  }

  router.put(`/users/${editingId.value}`, payload, {
    onSuccess: () => {
      closeModal()
      showSuccess('User yangilandi')
    },
    onError: (errors) => showError(Object.values(errors).flat().join('\n')),
  })
}

const removeUser = (id: number) => {
  router.delete(`/users/${id}`, {
    onSuccess: () => showSuccess('User o\'chirildi'),
    onError: (errors) => showError(Object.values(errors).flat().join('\n')),
  })
}
</script>

<template>
  <AdminLayout>
    <Head title="Adminlar" />
    <PageBreadcrumb :page-title="pageTitle" />

    <div class="space-y-6">
      <div class="rounded-2xl border border-gray-200 bg-white p-4">
        <div class="flex flex-wrap gap-2">
          <button class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white" @click="openCreate('registrator')">
            + Registrator qo'shish
          </button>
          <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white" @click="openCreate('admin')">
            + Admin qo'shish
          </button>
        </div>
      </div>

      <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
        <table class="min-w-[640px] w-full text-sm">
          <thead class="bg-gray-50">
            <tr>
              <th class="p-3 text-left">ID</th>
              <th class="p-3 text-left">Ism</th>
              <th class="p-3 text-left">Email</th>
              <th class="p-3 text-left">Role</th>
              <th class="p-3 text-left">Amal</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="user in users" :key="user.id" class="border-t border-gray-100">
              <td class="p-3">{{ user.id }}</td>
              <td class="p-3">{{ user.name }}</td>
              <td class="p-3">{{ user.email }}</td>
              <td class="p-3">
                <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">
                  {{ roleLabelMap[user.role] ?? user.role }}
                </span>
              </td>
              <td class="p-3">
                <div class="flex flex-wrap gap-2 whitespace-nowrap">
                  <button class="rounded bg-amber-500 px-2 py-1 text-xs font-semibold text-white" @click="openEdit(user)">Edit</button>
                  <button class="rounded bg-rose-600 px-2 py-1 text-xs font-semibold text-white" @click="removeUser(user.id)">Del</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        </div>
      </div>
    </div>

    <div v-if="modalOpen" class="fixed inset-0 z-[100000] bg-black/40 p-4">
      <div class="mx-auto mt-10 w-full max-w-lg rounded-2xl border border-gray-200 bg-white p-5 shadow-xl">
        <h3 class="mb-4 text-lg font-semibold text-slate-900">
          {{ mode === 'create' ? 'Yangi admin' : 'Adminni tahrirlash' }}
        </h3>

        <div class="space-y-3">
          <div>
            <label class="mb-1 block text-sm text-slate-700">Ism</label>
            <input v-model="form.name" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2" />
          </div>

          <div>
            <label class="mb-1 block text-sm text-slate-700">Email</label>
            <input v-model="form.email" type="email" class="w-full rounded-lg border border-gray-300 px-3 py-2" />
          </div>

          <div>
            <label class="mb-1 block text-sm text-slate-700">Role</label>
            <select v-model="form.role" class="w-full rounded-lg border border-gray-300 px-3 py-2">
              <option value="registrator">Registrator</option>
              <option value="admin">Admin</option>
            </select>
          </div>

          <div>
            <label class="mb-1 block text-sm text-slate-700">Parol {{ mode === 'edit' ? '(ixtiyoriy)' : '' }}</label>
            <input v-model="form.password" type="password" class="w-full rounded-lg border border-gray-300 px-3 py-2" />
          </div>

          <div>
            <label class="mb-1 block text-sm text-slate-700">Parol tasdiq</label>
            <input v-model="form.password_confirmation" type="password" class="w-full rounded-lg border border-gray-300 px-3 py-2" />
          </div>
        </div>

        <div class="mt-5 flex justify-end gap-2">
          <button class="rounded-lg border border-gray-300 px-4 py-2 text-sm" @click="closeModal">Bekor qilish</button>
          <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white" @click="submit">Saqlash</button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
