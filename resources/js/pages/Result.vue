<script setup>
    import {
        ref,
        computed
    } from 'vue'
    import {
        Head,
        Link,
        usePage,
        router
    } from '@inertiajs/vue3'
    import {
        Pencil,
        Trash2
    } from 'lucide-vue-next'

    defineOptions({
        layout: false
    })

    const page = usePage()
    const application = computed(() => page.props.application)

    // MODAL STATES
    const showEditModal = ref(false)
    const showDeleteModal = ref(false)

    // FORM DATA (edit uchun)
    const form = ref({
        fio: '',
        phone: '',
        email: '',
        faculty: '',
        direction: '',
        course: '',
        absences: 0,
        gpa: 0,
        lang: '',
        group: ''
    })

    // OPEN EDIT MODAL
    function editApplication() {
        form.value = {
            ...application.value
        }
        showEditModal.value = true
    }

    // UPDATE
    function updateApplication() {
        router.put(`/grant-application/${application.value.id}`, form.value, {
            onSuccess: () => {
                showEditModal.value = false
            }
        })
    }

    // DELETE
    function deleteApplication() {
        router.delete(`/grant-application/${application.value.id}`, {
            onSuccess: () => {
                showDeleteModal.value = false
            }
        })
    }

    // SCORE
    const totalScore = computed(() => {
        if (!application.value) return 0

        return Number(application.value.gpa) + Number(application.value.absences)
    })

    // STATUS
    const status = computed(() => {
        const score = totalScore.value

        if (score >= 45) return {
            label: 'Qabul qilindi',
            desc: 'Siz grantga tavsiya etildingiz',
            badge: 'ACCEPTED',
            color: 'bg-green-100 text-green-800'
        }

        if (score >= 30) return {
            label: 'Ko‘rib chiqilmoqda',
            desc: 'Ariza tekshirilmoqda',
            badge: 'PENDING',
            color: 'bg-yellow-100 text-yellow-800'
        }

        return {
            label: 'Rad etildi',
            desc: 'Minimal ballga yetmadingiz',
            badge: 'REJECTED',
            color: 'bg-red-100 text-red-800'
        }
    })

    function printPage() {
        window.print()
    }
</script>



<template>

    <Head title="Ariza Natijasi" />

    <div class="min-h-screen bg-gray-50 py-10">

        <!-- HEADER -->

        <div class="bg-white border-b mb-8">
            <div class="max-w-5xl mx-auto px-6 py-6">
                <h1 class="text-2xl font-bold">Ariza Natijasi</h1>
                <div class="flex items-center gap-1 text-xs text-gray-400 mb-3">
                    <Link href="/" class="hover:text-red-800 transition-colors no-underline">Bosh sahifa</Link>
                    <i class="bi bi-chevron-right text-xs"></i>
                    <span class="text-gray-600 font-medium">Grant Arizasi</span>
                </div>
            </div>
        </div>


        <div class="max-w-3xl mx-auto px-6">

            <!-- EMPTY -->
            <div v-if="!application" class="bg-white p-10 text-center border rounded-lg">
                <h2 class="text-xl font-bold text-gray-700">
                    Ariza topilmadi
                </h2>

                <p class="text-gray-500 mt-2">
                    Siz hali ariza topshirmagansiz
                </p>

                <Link href="/form" class="inline-block mt-5 bg-red-700 text-white px-5 py-2 rounded">
                Ariza topshirish
                </Link>
            </div>

            <!-- RESULT -->
            <div v-else class="space-y-6">

                <!-- STATUS -->
                <div class="bg-white border rounded-lg p-5 flex items-center justify-between">

                    <!-- LEFT -->
                    <div>
                        <h2 class="text-lg font-bold">
                            {{ status . label }}
                        </h2>

                        <p class="text-sm text-gray-500">
                            {{ status . desc }}
                        </p>
                    </div>

                    <!-- RIGHT ACTIONS -->
                    <div class="flex items-center gap-2">

                        <!-- EDIT -->
                        <button @click="editApplication"
                            class="p-2 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition" title="Edit">
                            <Pencil :size="18" />
                        </button>

                        <!-- DELETE -->
                        <button @click="showDeleteModal = true"
                            class="p-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition" title="Delete">
                            <Trash2 :size="18" />
                        </button>

                        <!-- BADGE -->
                        <span class="px-3 py-1 text-xs font-semibold rounded-full ml-2" :class="status.color">
                            {{ status . badge }}
                        </span>

                    </div>

                </div>

                <!-- INFO -->
                <div class="bg-white border rounded-lg p-5">

                    <h3 class="font-bold mb-4">Shaxsiy ma'lumotlar</h3>

                    <div class="grid grid-cols-2 gap-3 text-sm">

                        <p><b>FIO:</b> {{ application . fio }}</p>
                        <p><b>Telefon:</b> {{ application . phone }}</p>
                        <p><b>Email:</b> {{ application . email }}</p>
                        <p><b>Fakultet:</b> {{ application . faculty }}</p>
                        <p><b>Yo‘nalish:</b> {{ application . direction }}</p>
                        <p><b>Kurs:</b> {{ application . course }}</p>
                        <p><b>GPA:</b> {{ application . gpa }}</p>
                        <p><b>Qoldirilgan dars:</b> {{ application . absences }}</p>
                        <p><b>Til:</b> {{ application . lang }}</p>

                    </div>

                </div>

                <!-- SCORE -->
                <div class="bg-white border rounded-lg p-5">

                    <h3 class="font-bold mb-4">Tahminiy ball natijasi</h3>

                    <div class="text-center">

                        <div class="text-5xl font-bold text-red-700">
                            {{ totalScore }}
                        </div>

                        <p class="text-gray-500">Jami ball</p>

                    </div>

                </div>

                <!-- ACTIONS -->
                <div class="flex gap-3">

                    <Link href="/" class="bg-gray-800 text-white px-5 py-2 rounded">
                    Bosh sahifa
                    </Link>

                    <button @click="printPage" class="border px-5 py-2 rounded">
                        Chop etish
                    </button>

                </div>

            </div>
        </div>
    </div>
    <!-- EDIT MODAL -->
    <div v-if="showEditModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">

        <div class="bg-white w-[700px] max-h-[90vh] overflow-y-auto rounded-2xl shadow-2xl p-6">

            <!-- HEADER -->
            <div class="flex items-center justify-between border-b pb-3 mb-5">
                <h2 class="text-xl font-bold text-gray-800">
                     Arizani tahrirlash
                </h2>

                <button @click="showEditModal = false" class="text-gray-500 hover:text-red-500 text-xl">
                    ✕
                </button>
            </div>

            <!-- FORM GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- FIO -->
                <div>
                    <label class="text-sm text-gray-600">FIO</label>
                    <input v-model="form.fio"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="To‘liq ism" />
                </div>

                <!-- PHONE -->
                <div>
                    <label class="text-sm text-gray-600">Telefon</label>
                    <input v-model="form.phone"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="+998..." />
                </div>

                <!-- EMAIL -->
                <div>
                    <label class="text-sm text-gray-600">Email</label>
                    <input v-model="form.email"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="email@gmail.com" />
                </div>

                <!-- FACULTY -->
                <div>
                    <label class="text-sm text-gray-600">Fakultet</label>
                    <input v-model="form.faculty"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="Masalan: IT" />
                </div>

                <!-- DIRECTION -->
                <div>
                    <label class="text-sm text-gray-600">Yo‘nalish</label>
                    <input v-model="form.direction"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="Software Engineering" />
                </div>

                <!-- COURSE -->
                <div>
                    <label class="text-sm text-gray-600">Kurs</label>
                    <input v-model="form.course"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="1/2/3/4" />
                </div>

                <!-- GPA -->
                <div>
                    <label class="text-sm text-gray-600">GPA</label>
                    <input v-model="form.gpa" type="number" step="0.01"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="4.5" />
                </div>

                <!-- ABSENCES -->
                <div>
                    <label class="text-sm text-gray-600">Dars qoldirish</label>
                    <input v-model="form.absences" type="number"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="0" />
                </div>

                <!-- LANG -->
                <div>
                    <label class="text-sm text-gray-600">Til darajasi</label>
                    <input v-model="form.lang"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="B2 / C1" />
                </div>

                <!-- GROUP -->
                <div>
                    <label class="text-sm text-gray-600">Guruh</label>
                    <input v-model="form.group"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="210-22" />
                </div>

            </div>

            <!-- BUTTONS -->
            <div class="flex justify-end gap-3 mt-6 border-t pt-4">

                <button @click="showEditModal = false" class="px-5 py-2 rounded-lg border hover:bg-gray-100">
                    Bekor qilish
                </button>

                <button @click="updateApplication"
                    class="px-5 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 shadow">
                    Saqlash
                </button>

            </div>

        </div>
    </div>
    <div v-if="showDeleteModal" class="fixed inset-0 bg-black/40 flex items-center justify-center">

        <div class="bg-white w-[400px] p-6 rounded-lg text-center space-y-4">

            <Trash2 class="mx-auto text-red-500" :size="40" />

            <h2 class="text-lg font-bold">
                Arizani o‘chirishni tasdiqlaysizmi?
            </h2>

            <div class="flex justify-center gap-3">

                <button @click="showDeleteModal = false" class="px-4 py-2 border rounded">
                    Yo‘q
                </button>

                <button @click="deleteApplication" class="px-4 py-2 bg-red-600 text-white rounded">
                    Ha, o‘chirish
                </button>

            </div>

        </div>

    </div>
</template>
    