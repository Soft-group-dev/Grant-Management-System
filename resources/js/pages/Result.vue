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
    import { showSuccess } from '@/lib/swal'

    defineOptions({
        layout: false
    })

    const page = usePage()
    const application = computed(() => page.props.application)
    const notifications = computed(() => page.props.notifications ?? [])
    const languageCertificateUrl = computed(() => {
        if (!application.value?.id || !application.value?.language_certificate) {
            return null
        }

        return `/grants/${application.value.id}/file/language_certificate`
    })
    const activityFileUrl = computed(() => {
        if (!application.value?.id || !application.value?.activity_file) {
            return null
        }

        return `/grants/${application.value.id}/file/activity_file`
    })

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
        group: '',
        language_certificate: null,
        activity_file: null,
    })

    // OPEN EDIT MODAL
    function editApplication() {
        form.value = {
            ...application.value,
            language_certificate: null,
            activity_file: null,
        }
        showEditModal.value = true
    }

    // UPDATE
    function updateApplication() {
        router.post(`/grant-application/${application.value.id}`, {
            ...form.value,
            _method: 'put',
        }, {
            forceFormData: true,
            onSuccess: () => {
                showEditModal.value = false
            }
        })
    }

    function handleLanguageCertificateUpload(event) {
        const file = event.target.files?.[0]
        if (!file) return

        if (file.type !== 'application/pdf') {
            return
        }

        form.value.language_certificate = file
    }

    function handleActivityFileUpload(event) {
        const file = event.target.files?.[0]
        if (!file) return

        const lowerName = file.name.toLowerCase()

        if (!lowerName.endsWith('.docx')) {
            return
        }

        form.value.activity_file = file
    }

    // DELETE
    function deleteApplication() {
        router.delete(`/grant-application/${application.value.id}`, {
            onSuccess: () => {
                showDeleteModal.value = false
            }
        })
    }

    const estimatedGrantScore = computed(() => {
        if (!application.value) {
            return null
        }

        const score = Number(application.value.grant_score)

        if (!Number.isFinite(score) || score <= 0) {
            return null
        }

        return score.toFixed(2)
    })

    // STATUS
    const status = computed(() => {
        if (!application.value) {
            return {
                label: 'Ko‘rib chiqilmoqda',
                desc: 'Ariza tekshirilmoqda',
                badge: 'PENDING',
                color: 'bg-yellow-100 text-yellow-800'
            }
        }

        const normalize = (value) => String(value ?? '').toLowerCase()
        const regStatus = normalize(application.value.reg_status)
        const adminStatus = normalize(application.value.admin_status)
        const finalStatus = normalize(application.value.final_status)
        const statusList = [regStatus, adminStatus, finalStatus]

        if (statusList.includes('rejected')) {
            return {
                label: 'Rad etildi',
                desc: 'Minimal ballga yetmadingiz',
                badge: 'REJECTED',
                color: 'bg-red-100 text-red-800'
            }
        }

        if (
            statusList.every((item) => ['approved', 'tasdiqlandi'].includes(item))
        ) {
            return {
                label: 'Tasdiqlandi',
                desc: 'Siz grantga tavsiya etildingiz',
                badge: 'APPROVED',
                color: 'bg-green-100 text-green-800'
            }
        }

        if (
            statusList.some((item) => ['jarayonda', 'pending', ''].includes(item))
        ) {
            return {
                label: 'Ko‘rib chiqilmoqda',
                desc: 'Ariza tekshirilmoqda',
                badge: 'PENDING',
                color: 'bg-yellow-100 text-yellow-800'
            }
        }

        return {
            label: 'Jarayonda',
            desc: 'Siz grantga tavsiya etildingiz',
            badge: 'JARAYONDA',
            color: 'bg-green-100 text-green-800'
        }
    })

    function printPage() {
        window.print()
    }

    function clearNotifications() {
        router.delete('/results/notifications', {
            preserveScroll: true,
            onSuccess: () => {
                showSuccess("Bildirishnomalar tozalandi")
            }
        })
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

                <!-- NOTIFICATIONS -->
                <div class="rounded-xl border border-indigo-100 bg-gradient-to-br from-white to-indigo-50/40 p-5">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-base font-bold text-gray-900">Bildirishnomalar</h3>
                        <div class="flex items-center gap-2">
                            <span class="rounded-full bg-indigo-100 px-2.5 py-1 text-xs font-semibold text-indigo-700">
                                {{ notifications.length }} ta
                            </span>
                            <button
                                :disabled="!notifications.length"
                                class="rounded-lg border border-red-200 px-2.5 py-1 text-xs font-semibold text-red-600 transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-50"
                                @click="clearNotifications"
                            >
                                Tozalash
                            </button>
                        </div>
                    </div>

                    <div v-if="notifications.length" class="space-y-3">
                        <div
                            v-for="notification in notifications"
                            :key="notification.id"
                            class="rounded-xl border border-indigo-100 bg-white p-3 shadow-sm transition hover:shadow-md"
                        >
                            <div class="flex items-start gap-3">
                                <div class="mt-0.5 flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 text-indigo-700">
                                    <i class="bi bi-bell-fill text-xs"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-medium leading-5 text-gray-800">{{ notification.message }}</p>
                                    <p class="mt-1 text-xs text-gray-500">{{ notification.created_at }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-else class="rounded-xl border border-dashed border-gray-200 bg-white/70 p-6 text-center">
                        <i class="bi bi-bell-slash mb-2 block text-xl text-gray-400"></i>
                        <p class="text-sm font-medium text-gray-600">Hozircha bildirishnoma yo'q.</p>
                    </div>
                </div>

                <!-- STATUS -->
                <div class="flex flex-col gap-4 rounded-lg border bg-white p-5 sm:flex-row sm:items-center sm:justify-between">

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
                    <div class="flex flex-wrap items-center gap-2">

                        <!-- EDIT -->
                        <button
class="p-2 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition"
                            title="Tahrirlash" @click="editApplication">
                            <Pencil :size="18" />
                        </button>

                        <!-- DELETE -->
                        <button
class="p-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition"
                            title="O'chirish" @click="showDeleteModal = true">
                            <Trash2 :size="18" />
                        </button>

                        <!-- BADGE -->
                        <span class="ml-0 rounded-full px-3 py-1 text-xs font-semibold sm:ml-2" :class="status.color">
                            {{ status . badge }}
                        </span>

                    </div>

                </div>

                <!-- INFO -->
                <div class="bg-white border rounded-lg p-5">

                    <h3 class="font-bold mb-4">Shaxsiy ma'lumotlar</h3>

                    <div class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">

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

                        <div class="text-3xl font-bold text-red-700">
                            {{ estimatedGrantScore ?? 'Ball berilmadi' }}
                        </div>

                        <p class="text-gray-500">Grant bali</p>

                    </div>

                </div>

                <!-- ACTIONS -->
                <div class="flex flex-col gap-3 sm:flex-row">

                    <Link href="/" class="w-full rounded bg-gray-800 px-5 py-2 text-center text-white sm:w-auto">
                    Bosh sahifa
                    </Link>

                    <button class="w-full rounded border px-5 py-2 sm:w-auto" @click="printPage">
                        Chop etish
                    </button>

                </div>

            </div>
        </div>
    </div>
    <!-- EDIT MODAL -->
    <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-3 sm:p-4">

        <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white p-4 shadow-2xl sm:p-6">

            <!-- HEADER -->
            <div class="flex items-center justify-between border-b pb-3 mb-5">
                <h2 class="text-xl font-bold text-gray-800">
                     Arizani tahrirlash
                </h2>

                <button class="text-gray-500 hover:text-red-500 text-xl" @click="showEditModal = false">
                    ✕
                </button>
            </div>

            <!-- FORM GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- FIO -->
                <div>
                    <label class="text-sm text-gray-600">FIO</label>
                    <input
v-model="form.fio"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="To‘liq ism" />
                </div>

                <!-- PHONE -->
                <div>
                    <label class="text-sm text-gray-600">Telefon</label>
                    <input
v-model="form.phone"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="+998..." />
                </div>

                <!-- EMAIL -->
                <div>
                    <label class="text-sm text-gray-600">Email</label>
                    <input
v-model="form.email"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="email@gmail.com" />
                </div>

                <!-- FACULTY -->
                <div>
                    <label class="text-sm text-gray-600">Fakultet</label>
                    <input
v-model="form.faculty"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="Masalan: IT" />
                </div>

                <!-- DIRECTION -->
                <div>
                    <label class="text-sm text-gray-600">Yo‘nalish</label>
                    <input
v-model="form.direction"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="Masalan: Dasturiy injiniring" />
                </div>

                <!-- COURSE -->
                <div>
                    <label class="text-sm text-gray-600">Kurs</label>
                    <input
v-model="form.course"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="1/2/3/4" />
                </div>

                <!-- GPA -->
                <div>
                    <label class="text-sm text-gray-600">GPA</label>
                    <input
v-model="form.gpa" type="number" step="0.01"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="4.5" />
                </div>

                <!-- ABSENCES -->
                <div>
                    <label class="text-sm text-gray-600">Dars qoldirish</label>
                    <input
v-model="form.absences" type="number"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="0" />
                </div>

                <!-- LANG -->
                <div>
                    <label class="text-sm text-gray-600">Til darajasi</label>
                    <input
v-model="form.lang"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="B2 / C1" />
                </div>

                <!-- GROUP -->
                <div>
                    <label class="text-sm text-gray-600">Guruh</label>
                    <input
v-model="form.group"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        placeholder="210-22" />
                </div>

                <!-- LANGUAGE CERTIFICATE -->
                <div>
                    <label class="text-sm text-gray-600">Til sertifikati (PDF)</label>
                    <div v-if="languageCertificateUrl" class="mb-2">
                        <a
                            :href="languageCertificateUrl"
                            target="_blank"
                            class="inline-flex items-center rounded bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"
                        >
                            Mavjud faylni ko'rish
                        </a>
                    </div>
                    <input
                        type="file"
                        accept="application/pdf"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        @change="handleLanguageCertificateUpload"
                    />
                    <p v-if="form.language_certificate" class="mt-1 text-xs text-green-600">
                        Yangi fayl tanlandi: {{ form.language_certificate.name }}
                    </p>
                </div>

                <!-- ACTIVITY FILE -->
                <div>
                    <label class="text-sm text-gray-600">Ijtimoiy faollik (DOCX)</label>
                    <div v-if="activityFileUrl" class="mb-2">
                        <a
                            :href="activityFileUrl"
                            target="_blank"
                            class="inline-flex items-center rounded bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"
                        >
                            Mavjud faylni ko'rish
                        </a>
                    </div>
                    <input
                        type="file"
                        accept=".docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                        class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-400 outline-none"
                        @change="handleActivityFileUpload"
                    />
                    <p v-if="form.activity_file" class="mt-1 text-xs text-green-600">
                        Yangi fayl tanlandi: {{ form.activity_file.name }}
                    </p>
                </div>

            </div>

            <!-- BUTTONS -->
            <div class="mt-6 flex flex-col gap-3 border-t pt-4 sm:flex-row sm:justify-end">

                <button class="w-full rounded-lg border px-5 py-2 hover:bg-gray-100 sm:w-auto" @click="showEditModal = false">
                    Bekor qilish
                </button>

                <button
class="w-full rounded-lg bg-blue-600 px-5 py-2 text-white shadow hover:bg-blue-700 sm:w-auto"
                    @click="updateApplication">
                    Saqlash
                </button>

            </div>

        </div>
    </div>
    <div v-if="showDeleteModal" class="fixed inset-0 flex items-center justify-center bg-black/40 p-3 sm:p-4">

        <div class="w-full max-w-sm space-y-4 rounded-lg bg-white p-6 text-center">

            <Trash2 class="mx-auto text-red-500" :size="40" />

            <h2 class="text-lg font-bold">
                Arizani o‘chirishni tasdiqlaysizmi?
            </h2>

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-center">

                <button class="w-full rounded border px-4 py-2 sm:w-auto" @click="showDeleteModal = false">
                    Yo‘q
                </button>

                <button class="w-full rounded bg-red-600 px-4 py-2 text-white sm:w-auto" @click="deleteApplication">
                    Ha, o‘chirish
                </button>

            </div>

        </div>

    </div>
</template>
    