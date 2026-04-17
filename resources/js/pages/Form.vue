<script setup>
import { ref, computed } from 'vue'
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3'
import { showError } from '@/lib/swal'

defineOptions({ layout: false })

const current = ref(0)
const showModal = ref(false)

const steps = ['Shaxsiy', 'Akademik', "Ko'rsatkichlar", "Hujjatlar"]

// useForm ishlatamiz - Inertia file upload uchun to'g'ri yo'l
const form = useForm({
    fio: '',
    phone: '',
    email: '',
    faculty: '',
    direction: '',
    course: '',
    group: '',
    gpa: '',
    absences: '',
    lang: '',
    language_certificate: null,
    activity_file: null,
})

const errors = ref({ fio: '', phone: '', email: '' })

const props = defineProps({
    faculties: {
        type: Array,
        default: () => [],
    },
})

const page = usePage()
const faculties = computed(() => page.props.faculties ?? props.faculties ?? [])

const availableDirections = computed(() => {
    const selectedFaculty = faculties.value.find((faculty) => faculty.name === form.faculty)
    return selectedFaculty?.directions ?? []
})

const availableGroups = computed(() => {
    const selectedDirection = availableDirections.value.find((direction) => direction.name === form.direction)
    return selectedDirection?.groups ?? []
})

const langLevels = [
    { value: 'C1', label: 'C1/C2', desc: 'IELTS 7+', score: 30 },
    { value: 'B2', label: 'B2', desc: 'IELTS 5.5–6.5', score: 20 },
    { value: 'B1', label: 'B1', desc: 'IELTS 4–5', score: 10 },
    { value: 'none', label: "Yo'q", desc: 'Sertifikatsiz', score: 0 },
]

const gpaScore = computed(() => {
    const g = parseFloat(form.gpa)
    if (g >= 3.9) return 20
    if (g >= 3.7) return 15
    if (g >= 3.5) return 10
    return 0
})

const attendance = computed(() => {
    const a = parseInt(form.absences)
    if (isNaN(a)) return 0
    if (a === 0) return 10
    if (a <= 3) return 7
    if (a <= 6) return 4
    return 0
})

const langScore = computed(() => {
    return { C1: 30, B2: 20, B1: 10, none: 0 }[form.lang] ?? 0
})

const total = computed(() => gpaScore.value + attendance.value + langScore.value)

function validateStep() {
    errors.value = { fio: '', phone: '', email: '' }
    if (current.value === 0) {
        if (!form.fio.trim()) { errors.value.fio = 'FIO majburiy'; return false }
        if (!form.phone.trim()) { errors.value.phone = 'Telefon majburiy'; return false }
        if (!form.email.trim()) { errors.value.email = 'Email majburiy'; return false }
    }
    return true
}

function handlePdf(e) {
    const file = e.target.files[0]
    if (!file) return
    if (file.type !== 'application/pdf') {
        showError('Faqat PDF fayl yuklang.')
        return
    }
    form.language_certificate = file  // to'g'ridan useForm ichiga
}

function handleWord(e) {
    const file = e.target.files[0]
    if (!file) return
    const lowerName = file.name.toLowerCase()
    const isWord = lowerName.endsWith('.docx')

    if (!isWord) {
        showError('Faqat DOCX formatdagi Word fayl yuklang.')
        return
    }
    form.activity_file = file  // to'g'ridan useForm ichiga
}

function nextStep() {
    if (validateStep()) current.value++
}

function handleFacultyChange() {
    form.direction = ''
    form.group = ''
}

function handleDirectionChange() {
    form.group = ''
}

const submit = () => {
    const requiredChecks = [
        { key: 'fio', label: 'FIO', value: form.fio },
        { key: 'phone', label: 'Telefon', value: form.phone },
        { key: 'email', label: 'Email', value: form.email },
        { key: 'faculty', label: 'Fakultet', value: form.faculty },
        { key: 'direction', label: "Yo'nalish", value: form.direction },
        { key: 'course', label: 'Kurs', value: form.course },
        { key: 'group', label: 'Guruh', value: form.group },
        { key: 'gpa', label: 'GPA', value: form.gpa },
        { key: 'absences', label: 'Sababsiz qolishlar', value: form.absences },
        { key: 'lang', label: 'Til darajasi', value: form.lang },
        { key: 'language_certificate', label: 'Til sertifikati (PDF)', value: form.language_certificate },
        { key: 'activity_file', label: 'Ijtimoiy faollik hujjati (Word)', value: form.activity_file },
    ]

    const missingFields = requiredChecks
        .filter((item) => item.value === null || item.value === undefined || String(item.value).trim() === '')
        .map((item) => `- ${item.label}`)

    if (form.faculty && availableDirections.value.length === 0) {
        showError(
            "Tanlangan fakultet uchun yo'nalish topilmadi. Avval ma'lumotlar bo'limida shu fakultetga yo'nalish qo'shing.",
            "Yo'nalish mavjud emas"
        )
        return
    }

    if (form.direction && availableGroups.value.length === 0) {
        showError(
            "Tanlangan yo'nalish uchun guruh topilmadi. Avval ma'lumotlar bo'limida shu yo'nalishga guruh qo'shing.",
            "Guruh mavjud emas"
        )
        return
    }

    if (missingFields.length > 0) {
        showError(`Quyidagi majburiy maydonlarni to'ldiring:\n${missingFields.join('\n')}`, 'Forma to\'liq emas')
        return
    }

    form.post('/grant-application', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            router.visit('/results')
        },

        onError: (errors) => {
            const msg = Object.entries(errors)
                .map(([field, message]) => `${field}: ${message}`)
                .join('\n')

            showError(msg, 'Formada xatolik bor')
        }
    })
}
const nizom = [
    {
        num: 1, title: 'Umumiy qoidalar',
        items: [
            '"Universitet Iftixori" granti har yilgi o\'quv yilida e\'lon qilinadi.',
            'Grant kunduzgi ta\'lim shaklidagi barcha yo\'nalishdagi talabalarga beriladi.',
            'Bir talaba bir o\'quv yilida faqat bir marta ariza topshirishi mumkin.',
        ]
    },
    {
        num: 2, title: 'Talablar',
        items: [
            'GPA ko\'rsatkichi 3.5 dan kam bo\'lmasligi shart.',
            'Akademik qarz va intizomiy jazolar bo\'lmasligi kerak.',
            'Ariza belgilangan muddatda to\'liq hujjatlar bilan topshirilishi shart.',
        ]
    },
    {
        num: 3, title: 'Baholash mezonlari',
        items: [
            'GPA: maksimal 20 ball (3.9–4.0 → 20, 3.7–3.8 → 15, 3.5–3.6 → 10).',
            'Davomad: maksimal 10 ball (0 qolish → 10, 1–3 → 7, 4–6 → 4).',
            'Til darajasi: maksimal 30 ball (C1/C2 → 30, B2 → 20, B1 → 10).',
        ]
    },
    {
        num: 4, title: 'Natijalar e\'lon qilish',
        items: [
            'Natijalar ariza topshirish muddatidan keyin 30 kun ichida e\'lon qilinadi.',
            'Eng ko\'p ball to\'plagan 20 nafar talaba grant oladi.',
            'Natijalar universitetning rasmiy saytida e\'lon qilinadi.',
        ]
    },
]
</script>

<template>

    <Head title="Grant Arizasi" />
    <div class="bg-gray-50 min-h-screen">

        <!-- Page Header -->
        <div class="bg-white border-b border-gray-200">
            <div class="max-w-3xl mx-auto px-4 py-6">
                <div class="flex items-center gap-1 text-xs text-gray-400 mb-3">
                    <Link href="/" class="hover:text-red-800 transition-colors no-underline">Bosh sahifa</Link>
                    <i class="bi bi-chevron-right text-xs"></i>
                    <span class="text-gray-600 font-medium">Grant Arizasi</span>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900" style="font-family:'Playfair Display',serif">
                            Grant Arizasi
                        </h1>
                        <p class="text-sm text-gray-500 mt-1">2025–2026 o'quv yili uchun "Universitet Iftixori" granti
                        </p>
                    </div>
                    <button
type="button" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-xs font-medium text-gray-600 transition-colors hover:border-red-300 hover:bg-gray-50 hover:text-red-800 sm:w-auto sm:whitespace-nowrap"
                        @click="showModal = true">
                        <i class="bi bi-file-text"></i> Grant nizomi
                    </button>
                    
                  
                </div>
            </div>
        </div>

        <div class="max-w-3xl mx-auto px-4 py-8">

            <!-- Step Indicators -->
            <div class="flex items-center mb-8">
                <div v-for="(s, i) in steps" :key="i" class="flex items-center">
                    <div class="flex items-center gap-2">
                        <div
class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all"
                            :class="current > i
                                ? 'bg-green-600 text-white'
                                : current === i
                                    ? 'bg-red-800 text-white ring-4 ring-red-100'
                                    : 'bg-white border-2 border-gray-200 text-gray-400'">
                            <i v-if="current > i" class="bi bi-check text-sm"></i>
                            <span v-else>{{ i + 1 }}</span>
                        </div>
                        <span
class="text-xs font-medium hidden sm:block transition-colors"
                            :class="current >= i ? 'text-gray-800' : 'text-gray-400'">{{ s }}</span>
                    </div>
                    <div
v-if="i < steps.length - 1" class="w-10 h-px mx-3 transition-colors"
                        :class="current > i ? 'bg-green-500' : 'bg-gray-200'"></div>
                </div>
            </div>

            <!-- FORM -->
            <form @submit.prevent="submit">

                <!-- Step 1: Shaxsiy -->
                <div v-show="current === 0">
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden mb-6">
                        <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-100 bg-gray-50">
                            <div class="w-8 h-8 bg-red-800 rounded-lg flex items-center justify-center">
                                <i class="bi bi-person-fill text-white text-sm"></i>
                            </div>
                            <div>
                                <h2 class="font-bold text-gray-900 text-sm">Shaxsiy ma'lumotlar</h2>
                                <p class="text-xs text-gray-400">To'liq ism va aloqa ma'lumotlari</p>
                            </div>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <label class="field-label">To'liq ism-sharif (FIO) <span
                                        class="text-red-600">*</span></label>
                                <input
v-model="form.fio" type="text" placeholder="Familiya Ism Otasining ismi"
                                    class="field-input" :class="{ 'border-red-400 bg-red-50': errors.fio }" />
                                <p v-if="errors.fio" class="text-xs text-red-600 mt-1">
                                    <i class="bi bi-exclamation-circle mr-1"></i>{{ errors.fio }}
                                </p>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="field-label">Telefon raqam <span class="text-red-600">*</span></label>
                                    <input
v-model="form.phone" type="tel" placeholder="90 123 45 67"
                                        class="field-input" :class="{ 'border-red-400 bg-red-50': errors.phone }" />
                                    <p v-if="errors.phone" class="text-xs text-red-600 mt-1">
                                        <i class="bi bi-exclamation-circle mr-1"></i>{{ errors.phone }}
                                    </p>
                                </div>
                                <div>
                                    <label class="field-label">Elektron pochta <span
                                            class="text-red-600">*</span></label>
                                    <input
v-model="form.email" type="email" placeholder="talaba@university.uz"
                                        class="field-input" :class="{ 'border-red-400 bg-red-50': errors.email }" />
                                    <p v-if="errors.email" class="text-xs text-red-600 mt-1">
                                        <i class="bi bi-exclamation-circle mr-1"></i>{{ errors.email }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Akademik -->
                <div v-show="current === 1">
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden mb-6">
                        <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-100 bg-gray-50">
                            <div class="w-8 h-8 bg-red-800 rounded-lg flex items-center justify-center">
                                <i class="bi bi-building text-white text-sm"></i>
                            </div>
                            <div>
                                <h2 class="font-bold text-gray-900 text-sm">Akademik ma'lumotlar</h2>
                                <p class="text-xs text-gray-400">Fakultet, yo'nalish va guruh</p>
                            </div>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <label class="field-label">Fakultet <span class="text-red-600">*</span></label>
                                <select v-model="form.faculty" class="field-input" @change="handleFacultyChange">
                                    <option value="">Fakultetni tanlang</option>
                                    <option v-for="faculty in faculties" :key="faculty.id" :value="faculty.name">{{ faculty.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="field-label">Ta'lim yo'nalishi <span class="text-red-600">*</span></label>
                                <select v-model="form.direction" class="field-input" :disabled="!form.faculty" @change="handleDirectionChange">
                                    <option value="">Yo'nalishni tanlang</option>
                                    <option v-for="direction in availableDirections" :key="direction.id" :value="direction.name">{{ direction.name }}</option>
                                </select>
                                <p v-if="form.faculty && !availableDirections.length" class="mt-1 text-xs text-amber-700">
                                    Bu fakultetga hali yo'nalish biriktirilmagan.
                                </p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="field-label">Kurs <span class="text-red-600">*</span></label>
                                    <select v-model="form.course" class="field-input">
                                        <option value="">Kursni tanlang</option>
                                        <option value="1">1-kurs</option>
                                        <option value="2">2-kurs</option>
                                        <option value="3">3-kurs</option>
                                        <option value="4">4-kurs</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="field-label">Guruh <span class="text-red-600">*</span></label>
                                    <select v-model="form.group" class="field-input" :disabled="!form.direction">
                                        <option value="">Guruhni tanlang</option>
                                        <option v-for="group in availableGroups" :key="group.id" :value="group.name">{{ group.name }}</option>
                                    </select>
                                    <p v-if="form.direction && !availableGroups.length" class="mt-1 text-xs text-amber-700">
                                        Bu yo'nalishga hali guruh biriktirilmagan.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Ko'rsatkichlar -->
                <div v-show="current === 2">
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden mb-6">
                        <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-100 bg-gray-50">
                            <div class="w-8 h-8 bg-red-800 rounded-lg flex items-center justify-center">
                                <i class="bi bi-bar-chart-fill text-white text-sm"></i>
                            </div>
                            <div>
                                <h2 class="font-bold text-gray-900 text-sm">Ko'rsatkichlar</h2>
                                <p class="text-xs text-gray-400">GPA, davomad va til darajasi</p>
                            </div>
                        </div>
                        <div class="p-6 space-y-5">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="field-label">
                                        GPA <span class="text-red-600">*</span>
                                        <span class="text-gray-400 font-normal ml-1">(3.5 – 5.00)</span>
                                    </label>
                                    <input
v-model.number="form.gpa" type="number" step="0.01" min="0" max="5"
                                        placeholder="3.75" class="field-input" />
                                    <div class="flex justify-between mt-1">
                                        <p class="text-xs text-gray-400">Joriy semestr</p>
                                        <span class="text-xs font-bold text-blue-700">{{ gpaScore }} / 20 ball</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="field-label">
                                        Sababsiz qolishlar <span class="text-red-600">*</span>
                                        <span class="text-gray-400 font-normal ml-1">(ta)</span>
                                    </label>
                                    <input
v-model.number="form.absences" type="number" min="0" placeholder="0"
                                        class="field-input" />
                                    <div class="flex justify-between mt-1">
                                        <p class="text-xs text-gray-400">Semestr davomida</p>
                                        <span class="text-xs font-bold text-green-700">{{ attendance }} / 10 ball</span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="field-label">Xorijiy til darajasi <span
                                        class="text-red-600">*</span></label>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-2">
                                    <label
v-for="lv in langLevels" :key="lv.value"
                                        class="relative cursor-pointer border-2 rounded-xl p-3 text-center transition-all select-none"
                                        :class="form.lang === lv.value
                                            ? 'border-red-800 bg-red-50'
                                            : 'border-gray-200 hover:border-gray-300 bg-white'">
                                        <input v-model="form.lang" type="radio" :value="lv.value" class="sr-only" />
                                        <div class="font-bold text-sm text-gray-900">{{ lv.label }}</div>
                                        <div class="text-xs text-gray-400 mt-0.5">{{ lv.desc }}</div>
                                        <div
class="text-xs font-bold mt-1"
                                            :class="form.lang === lv.value ? 'text-red-800' : 'text-gray-300'">
                                            {{ lv.score }} ball
                                        </div>
                                        <div
v-if="form.lang === lv.value"
                                            class="absolute top-1.5 right-1.5 w-4 h-4 bg-red-800 rounded-full flex items-center justify-center">
                                            <i class="bi bi-check text-white text-xs"></i>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div
v-if="form.gpa || form.absences || form.lang"
                                class="border border-gray-200 rounded-xl overflow-hidden">
                                <div
                                    class="bg-red-800 px-4 py-2.5 text-xs font-semibold text-white flex items-center gap-2">
                                    <i class="bi bi-calculator"></i> Ball hisobi
                                </div>
                                <div class="p-4">
                                    <div class="grid grid-cols-3 gap-3 mb-4">
                                        <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 text-center">
                                            <div class="text-xs text-blue-500 font-semibold mb-1">GPA</div>
                                            <div class="text-2xl font-bold text-blue-700">{{ gpaScore }}</div>
                                            <div class="text-xs text-gray-400">/ 20</div>
                                        </div>
                                        <div class="bg-green-50 border border-green-100 rounded-lg p-3 text-center">
                                            <div class="text-xs text-green-500 font-semibold mb-1">Davomad</div>
                                            <div class="text-2xl font-bold text-green-700">{{ attendance }}</div>
                                            <div class="text-xs text-gray-400">/ 10</div>
                                        </div>
                                        <div class="bg-red-50 border border-red-100 rounded-lg p-3 text-center">
                                            <div class="text-xs text-red-500 font-semibold mb-1">Til</div>
                                            <div class="text-2xl font-bold text-red-700">{{ langScore }}</div>
                                            <div class="text-xs text-gray-400">/ 30</div>
                                        </div>
                                    </div>
                                    <div class="bg-red-900 rounded-lg px-4 py-3 flex items-center justify-between">
                                        <span class="text-sm text-gray-300 font-medium">Jami ball</span>
                                        <div class="flex items-center gap-3">
                                            <div class="w-28 h-2 bg-white/10 rounded-full overflow-hidden">
                                                <div
class="h-full rounded-full transition-all duration-500"
                                                    :class="total >= 45 ? 'bg-green-400' : total >= 30 ? 'bg-yellow-400' : 'bg-red-400'"
                                                    :style="`width:${(total / 60) * 100}%`"></div>
                                            </div>
                                            <span class="text-xl font-bold text-white">
                                                {{ total }}<span class="text-xs text-gray-400 ml-0.5">/ 60</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Hujjatlar -->
                <div v-show="current === 3">
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden mb-6">
                        <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-100 bg-gray-50">
                            <div class="w-8 h-8 bg-red-800 rounded-lg flex items-center justify-center">
                                <i class="bi bi-folder-fill text-white text-sm"></i>
                            </div>
                            <div>
                                <h2 class="font-bold text-gray-900 text-sm">Hujjatlar</h2>
                                <p class="text-xs text-gray-400">PDF va Word fayllarni yuklang</p>
                            </div>
                        </div>
                        <div class="p-6 space-y-6">
                            <div>
                                <label class="field-label">
                                    Til sertifikati (PDF) <span class="text-red-600">*</span>
                                </label>
                                <input type="file" accept="application/pdf" class="field-input" @change="handlePdf" />
                                <p v-if="form.language_certificate" class="text-xs text-green-600 mt-2">
                                    ✔ Fayl yuklandi: {{ form.language_certificate.name }}
                                </p>
                            </div>
                            <div>
                                <label class="field-label">
                                    Ijtimoiy faollik (Word DOCX) <span class="text-red-600">*</span>
                                </label>
                                <input
type="file" accept=".docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document" class="field-input"
                                    @change="handleWord" />
                                <p v-if="form.activity_file" class="text-xs text-green-600 mt-2">
                                    ✔ Fayl yuklandi: {{ form.activity_file.name }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Upload progress -->
                    <div v-if="form.progress" class="bg-white border border-gray-200 rounded-xl p-4 mb-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs text-gray-500">Yuklanmoqda...</span>
                            <span class="text-xs font-bold text-red-800">{{ form.progress.percentage }}%</span>
                        </div>
                        <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div
class="h-full bg-red-800 rounded-full transition-all duration-300"
                                :style="`width: ${form.progress.percentage}%`"></div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <button
v-if="current > 0" type="button" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-50 sm:w-auto"
                        @click="current--">
                        <i class="bi bi-arrow-left"></i> Orqaga
                    </button>
                    <div v-else></div>

                    <div class="flex w-full flex-col items-stretch gap-3 sm:w-auto sm:flex-row sm:items-center">
                        <span class="text-center text-xs text-gray-400 sm:text-left">{{ current + 1 }} / {{ steps.length }}</span>
                        <button
v-if="current < steps.length - 1" type="button" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-red-800 px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-red-900 sm:w-auto"
                            @click="nextStep">
                            Keyingi <i class="bi bi-arrow-right"></i>
                        </button>
                        <button
v-else type="submit" :disabled="form.processing"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-red-800 px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-red-900 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto">
                            <i v-if="form.processing" class="bi bi-hourglass-split animate-spin"></i>
                            <i v-else class="bi bi-send"></i>
                            {{ form.processing ? 'Yuborilmoqda...' : 'Arizani yuborish' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Grant Nizomi Modal -->
        <div
v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
            @click.self="showModal = false">
            <div class="bg-white rounded-xl shadow-2xl max-w-xl w-full max-h-[80vh] overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <div class="flex items-center gap-2">
                        <i class="bi bi-file-text text-red-800"></i>
                        <h3 class="font-bold text-gray-900 text-sm" style="font-family:'Playfair Display',serif">
                            Grant Nizomi
                        </h3>
                    </div>
                    <button class="text-gray-400 hover:text-gray-700 transition-colors" @click="showModal = false">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div class="p-6 overflow-y-auto max-h-[60vh] space-y-5">
                    <div v-for="sec in nizom" :key="sec.title">
                        <div class="flex items-center gap-2 mb-2">
                            <span
                                class="w-5 h-5 bg-red-800 text-white rounded text-xs flex items-center justify-center font-bold flex-shrink-0">
                                {{ sec.num }}
                            </span>
                            <h4 class="font-bold text-gray-900 text-sm">{{ sec.title }}</h4>
                        </div>
                        <ul class="space-y-1 pl-7">
                            <li
v-for="item in sec.items" :key="item"
                                class="text-xs text-gray-600 flex items-start gap-2">
                                <i class="bi bi-dot text-red-400 flex-shrink-0 mt-0.5"></i>{{ item }}
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-100 bg-gray-50 px-6 py-4 text-right">
                    <button
class="w-full rounded-lg bg-red-800 px-5 py-2 text-sm font-semibold text-white transition-colors hover:bg-red-900 sm:w-auto"
                        @click="showModal = false">
                        Yopish
                    </button>
                </div>
            </div>
        </div>

    </div>
</template>

<style scoped>
.field-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 5px;
}

.field-input {
    width: 100%;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 14px;
    color: #1f2937;
    background: #fff;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
    font-family: inherit;
}

.field-input:focus {
    border-color: #a50e0e;
    box-shadow: 0 0 0 3px rgba(165, 14, 14, 0.08);
}
</style>