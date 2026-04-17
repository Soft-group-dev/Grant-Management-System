<template>

  <Head title="Bosh sahifa – Universitet Iftixori Granti" />

  <div class="bg-white">


    <!-- Hero Section — oq fon, rasmiy ko'rinish -->
    <section class="bg-white border-b border-gray-200">
      <div class="max-w-6xl mx-auto px-4 py-14 md:py-20">
        <div class="grid md:grid-cols-2 gap-12 items-center">

          <div>
            <div
v-if="isApplicationPeriodActive"
              class="inline-flex items-center gap-2 border border-red-200 bg-red-50 text-red-800 text-xs font-semibold px-3 py-1.5 rounded mb-5">
              <span class="w-2 h-2 bg-red-600 rounded-full animate-pulse"></span>
              2025–2026 o'quv yili uchun ariza qabuli ochiq
            </div>
            <p v-if="authUserName" class="mb-3 text-sm font-semibold text-gray-700">
              {{ authUserName }}
            </p>

            <h1
class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight mb-5"
              style="font-family:'Playfair Display',serif">
              Universitet<br />
              <span class="text-red-800">Iftixori</span> Granti
            </h1>
            <p class="text-gray-500 text-base leading-relaxed mb-8 max-w-md">
              Akademik ko'rsatkichlari yuqori bo'lgan iste'dodli talabalarni aniqlash va ularni moliyaviy
              qo'llab-quvvatlash maqsadidagi rasmiy universitет stipendiya dasturi.
            </p>
            <div class="flex flex-wrap gap-3">
              <Link
v-if="canAccessDashboard" href="/dashboard"
                class="border border-red-200 text-red-800 font-semibold px-6 py-3 rounded text-sm hover:bg-red-50 transition-colors no-underline inline-flex items-center gap-2">
                <i class="bi bi-speedometer2"></i> Dashboard
              </Link>
              <Link
href="/form"
                class="bg-red-800 text-white font-semibold px-6 py-3 rounded text-sm hover:bg-red-900 transition-colors no-underline inline-flex items-center gap-2">
                <i class="bi bi-file-earmark-plus"></i> Ariza topshirish
              </Link>

              <Link
href="/results"
                class="border border-gray-300 text-gray-700 font-semibold px-6 py-3 rounded text-sm hover:bg-gray-50 transition-colors inline-flex items-center gap-2 no-underline">
                <i class="bi bi-check-circle"></i> Natijalar
              </Link>
              <Link
v-if="authUserName" href="/logout" method="post" as="button"
                class="bg-gray-800 text-white font-semibold px-6 py-3 rounded text-sm hover:bg-gray-900 transition-colors no-underline inline-flex items-center gap-2">
                <i class="bi bi-box-arrow-right"></i> Chiqish
              </Link>
              <Link
v-else href="/login"
                class="bg-gray-800 text-white font-semibold px-6 py-3 rounded text-sm hover:bg-gray-900 transition-colors no-underline inline-flex items-center gap-2">
                <i class="bi bi-box-arrow-in-right"></i> Login
              </Link>
            </div>
          </div>


          <div class="grid grid-cols-2 gap-4">
            <div
v-for="stat in stats" :key="stat.label"
              class="bg-gray-50 border border-gray-200 rounded-lg p-5 text-center hover:border-red-200 transition-colors">
              <div class="w-10 h-10 bg-red-800 rounded mx-auto mb-3 flex items-center justify-center">
                <i :class="`bi ${stat.icon} text-white`"></i>
              </div>
              <div
                class="font-bold text-gray-900"
                :class="stat.value === `Ko'rsatilmagan` ? 'text-lg' : 'text-2xl'"
              >
                {{ stat.value }}
              </div>
              <div class="text-xs text-gray-500 mt-1">{{ stat.label }}</div>
            </div>
          </div>
        </div>
      </div>
    </section>


    <!-- About Grant -->
    <section id="about" class="py-16 bg-white">
      <div class="max-w-6xl mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-14 items-start">
          <div>
            <div class="text-red-800 text-xs font-bold uppercase tracking-widest mb-2">Grant haqida</div>
            <h2 class="text-3xl font-bold text-gray-900 mb-5" style="font-family:'Playfair Display',serif">
              "Universitet Iftixori"<br />Grant Dasturi
            </h2>
            <p class="text-gray-500 text-sm leading-relaxed mb-4">
              Ushbu grant dasturi universitetning eng yaxshi talabalarini aniqlash, ular mehnatini taqdirlash va ilmiy
              faoliyatga rag'batlantirish maqsadida tashkil etilgan.
            </p>
            <p class="text-gray-500 text-sm leading-relaxed mb-7">
              Grant summasi talabaning GPA ko'rsatkichi, davomad holati va xorijiy til darajasiga qarab belgilanadi. Eng
              yuqori ball to'plagan 20 nafar talaba grant oluvchi sifatida tanlanadi.
            </p>
            <div class="space-y-3">
              <div v-for="feat in features" :key="feat.text" class="flex items-start gap-3">
                <div class="w-5 h-5 bg-red-800 rounded flex items-center justify-center flex-shrink-0 mt-0.5">
                  <i class="bi bi-check text-white text-xs"></i>
                </div>
                <span class="text-sm text-gray-600">{{ feat.text }}</span>
              </div>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div
v-for="card in aboutCards" :key="card.title"
              class="border border-gray-200 rounded-lg p-5 hover:border-red-200 hover:bg-red-50 transition-colors">
              <i :class="`bi ${card.icon} text-red-800 text-xl mb-3 block`"></i>
              <h3 class="font-bold text-gray-900 text-sm mb-1">{{ card.title }}</h3>
              <p class="text-xs text-gray-500 leading-relaxed">{{ card.desc }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Red CTA Banner -->
    <div class="bg-red-800">
      <div class="max-w-6xl mx-auto px-4 py-7 flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
          <p class="text-white font-bold text-base" style="font-family:'Playfair Display',serif">
            Ariza topshirish muddati: -
          </p>
          <p class="text-red-200 text-sm mt-0.5">Barcha talab qilingan hujjatlarni to'liq topshiring</p>
        </div>
        <Link
href="/form"
          class="bg-white text-red-800 font-bold px-6 py-2.5 rounded text-sm hover:bg-gray-100 transition-colors no-underline whitespace-nowrap inline-flex items-center gap-2">
          Hozir ariza topshiring <i class="bi bi-arrow-right"></i>
        </Link>
      </div>
    </div>

    <!-- Mezonlar -->
    <section class="py-16 bg-gray-50">
      <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-10">
          <div class="text-red-800 text-xs font-bold uppercase tracking-widest mb-2">Baholash tizimi</div>
          <h2 class="text-3xl font-bold text-gray-900" style="font-family:'Playfair Display',serif">Grant Mezonlari</h2>
          <p class="text-gray-400 text-sm mt-2 max-w-lg mx-auto">Har bir talaba quyidagi uch mezon bo'yicha baholanadi.
            Jami maksimal ball — 60.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6 mb-10">
          <div
v-for="criterion in criteria" :key="criterion.title"
            class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-lg flex items-center justify-center" :class="criterion.bg">
                <i :class="`bi ${criterion.icon} text-xl`" :style="`color:${criterion.color}`"></i>
              </div>
              <span class="text-xl font-bold" :style="`color:${criterion.color}`">{{ criterion.max }} ball</span>
            </div>
            <h3 class="font-bold text-gray-900 mb-2 text-sm">{{ criterion.title }}</h3>
            <p class="text-xs text-gray-500 leading-relaxed mb-3">{{ criterion.desc }}</p>
            <div class="border-t border-gray-100 pt-3 space-y-1">
              <div v-for="item in criterion.items" :key="item" class="text-xs text-gray-500 flex items-center gap-2">
                <i class="bi bi-chevron-right text-gray-300 text-xs"></i>{{ item }}
              </div>
            </div>
          </div>
        </div>

        <!-- Score Table -->
        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm">
          <div class="bg-black text-white px-5 py-3 text-sm font-semibold flex items-center gap-2">
            <i class="bi bi-table"></i> Ball to'plash jadvali
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-sm">
              <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                  <th class="text-left px-5 py-3 text-gray-600 font-semibold">Ko'rsatkich</th>
                  <th class="text-center px-5 py-3 text-gray-600 font-semibold">Daraja</th>
                  <th class="text-center px-5 py-3 text-gray-600 font-semibold">Ball</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100">
                <tr
v-for="row in scoreTable" :key="row.indicator + row.level"
                  :class="row.indicator === 'JAMI MAKSIMAL' ? 'bg-red-50 font-bold' : 'hover:bg-gray-50'">
                  <td class="px-5 py-3 text-gray-700">{{ row.indicator }}</td>
                  <td class="px-5 py-3 text-center text-gray-500">{{ row.level }}</td>
                  <td class="px-5 py-3 text-center font-bold text-red-800">{{ row.score }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

    <!-- News -->
    <section class="py-16 bg-white">
      <div class="max-w-6xl mx-auto px-4">
        <div class="flex items-end justify-between mb-10">
          <div>
            <div class="text-red-800 text-xs font-bold uppercase tracking-widest mb-2">So'nggi yangiliklar</div>
            <h2 class="text-3xl font-bold text-gray-900" style="font-family:'Playfair Display',serif">Yangiliklar</h2>
          </div>
          <a
href="#"
            class="text-red-800 text-sm font-semibold hidden md:inline-flex items-center gap-1 no-underline hover:underline">
            Barchasi <i class="bi bi-arrow-right"></i>
          </a>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
          <div
v-for="news in newsItems" :key="news.title"
            class="border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow bg-white">
            <div class="h-1 w-full" :class="news.accent"></div>
            <div class="p-5">
              <div class="flex items-center gap-2 mb-3">
                <span class="text-xs font-semibold px-2 py-0.5 rounded" :class="news.badgeClass">{{ news.category
                  }}</span>
                <span class="text-xs text-gray-400"><i class="bi bi-calendar3 mr-1"></i>{{ news.date }}</span>
              </div>
              <h3 class="font-bold text-gray-900 text-sm mb-2 leading-snug">{{ news.title }}</h3>
              <p class="text-xs text-gray-500 leading-relaxed mb-4">{{ news.desc }}</p>
              <a
href="#"
                class="text-red-800 text-xs font-semibold hover:underline inline-flex items-center gap-1 no-underline">
                Batafsil o'qish <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Bottom CTA -->
    <section class="py-14 bg-gray-50 border-t border-gray-200">
      <div class="max-w-xl mx-auto px-4 text-center">
        <div class="w-14 h-14 bg-red-800 rounded-full flex items-center justify-center mx-auto mb-5">
          <i class="bi bi-mortarboard-fill text-white text-xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-3" style="font-family:'Playfair Display',serif">
          Grant olish imkoniyatini qo'ldan boy bermang
        </h2>
        <p class="text-gray-500 text-sm leading-relaxed mb-7">
          Ariza topshirish jarayoni oddiy va tezkor. GPA, davomad va til sertifikatingizni tayyorlang.
        </p>
        <Link
href="/form"
          class="bg-red-800 text-white px-8 py-3 rounded font-bold text-sm hover:bg-red-900 transition-colors no-underline inline-flex items-center gap-2">
          <i class="bi bi-file-earmark-plus"></i> Ariza topshirish
        </Link>
      </div>
    </section>

  </div>
</template>

<script setup lang="ts">
defineOptions({ name: 'WelcomePage', layout: false })
import { computed } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'

const props = defineProps({
  allocatedAmount: {
    type: [Number, String],
    default: null,
  },
  facultiesCount: {
    type: Number,
    default: 0,
  },
  grantWinnersCount: {
    type: Number,
    default: 0,
  },
  applicationStartDate: {
    type: String,
    default: null,
  },
  applicationEndDate: {
    type: String,
    default: null,
  },
})

const page = usePage()
const authUserName = computed(() => page.props.auth?.user?.name ?? '')
const canAccessDashboard = computed(() => {
  const role = page.props.auth?.user?.role

  return ['superadmin', 'registrator', 'admin'].includes(role)
})

const todayDate = computed(() => {
  const now = new Date()
  const year = now.getFullYear()
  const month = String(now.getMonth() + 1).padStart(2, '0')
  const day = String(now.getDate()).padStart(2, '0')

  return `${year}-${month}-${day}`
})

const isApplicationPeriodActive = computed(() => {
  if (!props.applicationStartDate || !props.applicationEndDate) {
    return false
  }

  return (
    todayDate.value >= props.applicationStartDate
    && todayDate.value <= props.applicationEndDate
  )
})









const isUnlimitedAllocatedAmount = computed(() => {
  if (props.allocatedAmount === null || props.allocatedAmount === '') {
    return true
  }

  return false
})

const allocatedAmountDisplay = computed(() => {
  if (isUnlimitedAllocatedAmount.value) {
    return null
  }

  const amount = Number(props.allocatedAmount)

  if (Number.isNaN(amount)) {
    return String(props.allocatedAmount)
  }

  const fixedAmount = amount.toFixed(2)
  const [integerPart, decimalPart] = fixedAmount.split('.')
  const groupedInteger = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.')
  const trimmedDecimal = decimalPart.replace(/0+$/, '')

  if (!trimmedDecimal) {
    return groupedInteger
  }

  return `${groupedInteger}.${trimmedDecimal}`
})

const stats = computed(() => [
  { value: String(props.grantWinnersCount ?? 0), label: 'Grant sovrindorlari', icon: 'bi-award' },
  {
    value: isUnlimitedAllocatedAmount.value ? "Ko'rsatilmagan" : allocatedAmountDisplay.value,
    label: "Ajratilgan summa (so'm)",
    icon: isUnlimitedAllocatedAmount.value ? 'bi-infinity' : 'bi-cash-coin',
  },
  { value: String(props.facultiesCount), label: 'Fakultet', icon: 'bi-building' },
  { value: '3.5+', label: 'Minimal GPA talabi', icon: 'bi-bar-chart-line' },
])

const features = [

  { text: "Har bir o'quv yilida yangi ariza qabul qilinadi" },
  { text: "Natijalar 30 kun ichida e'lon qilinadi" },
]

const aboutCards = [
  { icon: 'bi-calendar-check', title: 'Muddati', desc: "31 yanvar 2026 gacha ariza topshirish mumkin" },
  { icon: 'bi-people', title: 'Tanlash', desc: "Grantlar soni chelanmagan" },
  { icon: 'bi-cash-coin', title: 'Miqdori', desc: "Joriy kontrakt summasining 25% dan boshlanadi" },
  { icon: 'bi-patch-check', title: 'Talab', desc: "GPA 3.5 dan kam bo'lmasligi shart" },
]

const criteria = [
  {
    title: "Akademik ko'rsatkich (GPA)",
    desc: "Talabaning o'quv yili davomidagi o'rtacha baho ko'rsatkichi asosida hisoblanadi.",
    icon: 'bi-bar-chart-line', bg: 'bg-red-50', color: '#a50e0e', max: 20,
    items: ['GPA 3.9–4.0 → 20 ball', 'GPA 3.7–3.8 → 15 ball', 'GPA 3.5–3.6 → 10 ball'],
  },
  {
    title: 'Davomad',
    desc: "Barcha dars mashg'ulotlariga muntazam qatnashish ko'rsatkichi.",
    icon: 'bi-person-check', bg: 'bg-red-50', color: '#a50e0e', max: 10,
    items: ['0 ta sababsiz qolish → 10 ball', '1–3 ta qolish → 7 ball', '4–6 ta qolish → 4 ball'],
  },
  {
    title: 'Xorijiy til darajasi',
    desc: "Xalqaro e'tirof etilgan sertifikatlar asosida baholanadi.",
    icon: 'bi-translate', bg: 'bg-red-50', color: '#a50e0e', max: 30,
    items: ['C1/C2 (IELTS 7+) → 30 ball', 'B2 (IELTS 5.5–6.5) → 20 ball', 'B1 (IELTS 4–5) → 10 ball'],
  },
]

const scoreTable = [
  { indicator: 'GPA', level: '3.9 – 4.0', score: 20 },
  { indicator: 'GPA', level: '3.7 – 3.8', score: 15 },
  { indicator: 'GPA', level: '3.5 – 3.6', score: 10 },
  { indicator: 'Davomad', level: '0 sababsiz qolish', score: 10 },
  { indicator: 'Davomad', level: '1–3 sababsiz qolish', score: 7 },
  { indicator: 'Davomad', level: '4–6 sababsiz qolish', score: 4 },
  { indicator: 'Til darajasi', level: 'C1 / C2', score: 30 },
  { indicator: 'Til darajasi', level: 'B2', score: 20 },
  { indicator: 'Til darajasi', level: 'B1', score: 10 },
  { indicator: 'JAMI MAKSIMAL', level: '—', score: 60 },
]

const newsItems = [
  {
    category: "E'lon", badgeClass: 'bg-red-100 text-red-800', accent: 'bg-red-800',
    date: '15 yanvar 2026',
    title: "2025–2026 o'quv yili uchun grant arizalari qabul boshlandi",
    desc: "Barcha kunduzgi ta'lim shaklidagi talabalar ariza topshirishi mumkin. Ariza qabuli 31 yanvargacha davom etadi.",
  },
  {
    category: 'Yangilik', badgeClass: 'bg-red-100 text-red-800', accent: 'bg-red-700',
    date: '10 yanvar 2026',
    title: "Grant summasi 20% ga oshirildi — Rektor qarori",
    desc: "Universitet rektori 2026 yildan boshlab grant miqdorini oshirish to'g'risidagi qarorni imzoladi.",
  },
  {
    category: 'Natija', badgeClass: 'bg-red-100 text-red-800', accent: 'bg-red-700',
    date: '5 yanvar 2026',
    title: "2024–2025 yil sovrindorlari e'lon qilindi",
    desc: "20 nafar talabaning ismi-sharifi va grant natijalari rasmiy veb-saytda e'lon qilindi.",
  },
]
</script>
