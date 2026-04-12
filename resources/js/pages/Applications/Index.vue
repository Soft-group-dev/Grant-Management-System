<script setup>
import { ref, computed } from 'vue'
import { Head, router } from '@inertiajs/vue3'

/* ================= STATE ================= */
const search = ref('')
const modal = ref(false)
const selected = ref(null)
const edit = ref({})

/* ================= GRANT RANGE ================= */
const ranges = ref([
  { type: '100%', min: '', max: '' },
  { type: '75%', min: '', max: '' },
  { type: '50%', min: '', max: '' },
  { type: '25%', min: '', max: '' },
])

/* ================= PROPS ================= */
const props = defineProps({
  grants: Array
})

/* ================= FILTER ================= */
const filteredGrants = computed(() => {
  const q = search.value.toLowerCase()

  return (props.grants || []).filter(g =>
    (g.fio || '').toLowerCase().includes(q) ||
    (g.email || '').toLowerCase().includes(q) ||
    (g.phone || '').toLowerCase().includes(q) ||
    (g.faculty || '').toLowerCase().includes(q)
  )
})

/* ================= MODAL ================= */
const openModal = (g) => {
  selected.value = g
  edit.value = { ...g }
  modal.value = true
}

const closeModal = () => {
  modal.value = false
  selected.value = null
  edit.value = {}
}

/* ================= STATUS ================= */
const statusClass = (s) => {
  if (s === 'approved') return 'text-green-600 font-bold'
  if (s === 'rejected') return 'text-red-600 font-bold'
  return 'text-gray-400'
}

/* ================= REQUEST ================= */
const request = (url, data, msg) => {
  router.patch(url, data, {
    onSuccess: () => {
      alert(msg)
      router.reload({ only: ['grants'] })
      closeModal()
    },
    onError: (e) => {
      alert(Object.values(e).flat().join('\n'))
    }
  })
}

/* ================= SAVE ================= */
const saveRegistrar = () => {
  request(`/grants/${selected.value.id}/registrar`, {
    gpa: edit.value.gpa,
    absences: edit.value.absences,
    reg_status: edit.value.reg_status,
  }, 'Registrar updated')
}

const saveAdmin = () => {
  request(`/grants/${selected.value.id}/admin`, {
    lang: edit.value.lang,
    admin_status: edit.value.admin_status,
  }, 'Admin updated')
}

const saveDean = () => {
  request(`/grants/${selected.value.id}/dean`, {
    grant_score: edit.value.grant_score,
    dean_status: edit.value.dean_status,
  }, 'Dean updated')
}

/* ================= RANGE SAVE ================= */
const saveRanges = () => {

  const clean = ranges.value.filter(r => r.min !== '' && r.max !== '')

  if (clean.length === 0) {
    alert('Range kiriting!')
    return
  }

  router.post('/grant/ranges', { ranges: clean }, {
    onSuccess: () => alert('Ranges saqlandi')
  })
}

/* ================= AUTO ASSIGN ================= */
const assignGrant = () => {
  router.post('/grant/assign', {}, {
    onSuccess: () => {
      alert('Grantlar avtomatik berildi')
      router.reload({ only: ['grants'] })
    }
  })
}
</script>

<template>

  <Head title="Grant Management" />

  <div class="min-h-screen bg-gray-100 p-6 space-y-6">

    <!-- ================= RANGE SETTINGS ================= -->
    <div class="grid md:grid-cols-2 gap-4">
      <div v-for="r in ranges" :key="r.type" class="bg-blue-500 text-white p-4 rounded-xl">
        <h3 class="font-bold mb-2">{{ r.type }} grant</h3>

        <div class="flex gap-2">
          <input v-model="r.min" placeholder="Min" type="number" class="p-2 rounded text-black w-1/2" />
          <input v-model="r.max" placeholder="Max" type="number" class="p-2 rounded text-black w-1/2" />
        </div>
      </div>
    </div>

    <div class="flex gap-3">
      <button @click="saveRanges" class="bg-green-600 text-white px-4 py-2 rounded">
        Save Ranges
      </button>

      <button @click="assignGrant" class="bg-red-600 text-white px-4 py-2 rounded">
        Auto Grant
      </button>
    </div>

    <!-- ================= SEARCH ================= -->
    <div class="bg-white p-4 rounded-xl border">
      <input v-model="search" placeholder="Search..." class="w-full md:w-1/3 border p-2 rounded-lg" />
    </div>

    <!-- ================= TABLE ================= -->
    <div class="bg-white rounded-xl border overflow-x-auto">
      <table class="w-full text-sm">

        <thead class="bg-gray-50">
          <tr>
            <th class="p-3">#</th>
            <th>FIO</th>
            <th>Faculty</th>
            <th>Score</th>
            <th>Grant</th>
            <th>Reg</th>
            <th>Admin</th>
            <th>Dean</th>
            <th>Action</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="g in filteredGrants" :key="g.id" class="border-t">
            <td class="p-3">{{ g.id }}</td>
            <td>{{ g.fio }}</td>
            <td>{{ g.faculty }}</td>
            <td>{{ g.grant_score }}</td>
            <td class="font-bold text-blue-600">{{ g.grant_type }}</td>

            <td :class="statusClass(g.reg_status)">
              {{ g.reg_status ?? 'pending' }}
            </td>

            <td :class="statusClass(g.admin_status)">
              {{ g.admin_status ?? 'pending' }}
            </td>

            <td :class="statusClass(g.dean_status)">
              {{ g.dean_status ?? 'pending' }}
            </td>

            <td>
              <button @click="openModal(g)" class="px-3 py-1 bg-gray-200 rounded">
                Edit
              </button>
            </td>
          </tr>
        </tbody>

      </table>
    </div>

    <!-- ================= MODAL ================= -->
    <div v-if="modal" class="fixed inset-0 bg-black/50 flex items-center justify-center" @click.self="closeModal">
      <div class="bg-white w-full max-w-3xl p-6 rounded-xl space-y-4">

        <h2 class="text-xl font-bold">{{ selected?.fio }}</h2>

        <!-- Registrar -->
        <input v-model="edit.gpa" placeholder="GPA" class="border p-2 w-full" />
        <input v-model="edit.absences" placeholder="Absences" class="border p-2 w-full" />

        <select v-model="edit.reg_status" class="border p-2 w-full">
          <option value="">Pending</option>
          <option value="approved">Approved</option>
          <option value="rejected">Rejected</option>
        </select>

        <button @click="saveRegistrar" class="bg-blue-600 text-white w-full py-2">
          Save Registrar
        </button>

        <!-- Admin -->
        <input v-model="edit.lang" placeholder="Lang" class="border p-2 w-full" />

        <select v-model="edit.admin_status" class="border p-2 w-full">
          <option value="">Pending</option>
          <option value="approved">Approved</option>
          <option value="rejected">Rejected</option>
        </select>

        <button @click="saveAdmin" class="bg-green-600 text-white w-full py-2">
          Save Admin
        </button>

        <!-- Dean -->
        <input v-model="edit.grant_score" placeholder="Score" class="border p-2 w-full" />

        <select v-model="edit.dean_status" class="border p-2 w-full">
          <option value="">Pending</option>
          <option value="approved">Approved</option>
          <option value="rejected">Rejected</option>
        </select>

        <button @click="saveDean" class="bg-purple-600 text-white w-full py-2">
          Save Dean
        </button>

        <button @click="closeModal" class="bg-gray-300 w-full py-2">
          Close
        </button>

      </div>
    </div>

  </div>
</template>