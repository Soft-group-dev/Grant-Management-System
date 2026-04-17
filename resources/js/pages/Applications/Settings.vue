<template>
  <Head title="Tizim sozlamalari" />
  <MainLayout>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <div class="bg-white p-6 rounded-xl shadow-sm border">
        <h3 class="font-bold text-lg mb-4">Grant chegaralari</h3>
        <div class="space-y-6">
          <div>
            <div class="flex justify-between mb-2">
              <label class="text-sm font-medium">50% grant uchun minimal ball</label>
              <span class="text-blue-600 font-bold">{{ form.threshold_50 }}%</span>
            </div>
            <input v-model="form.threshold_50" type="range" min="50" max="100" class="w-full" />
          </div>
          <div>
            <div class="flex justify-between mb-2">
              <label class="text-sm font-medium">25% grant uchun minimal ball</label>
              <span class="text-blue-600 font-bold">{{ form.threshold_25 }}%</span>
            </div>
            <input v-model="form.threshold_25" type="range" min="30" max="70" class="w-full" />
          </div>
        </div>
      </div>

      <div class="bg-white p-6 rounded-xl shadow-sm border">
        <h3 class="font-bold text-lg mb-4">Ariza topshirish muddati</h3>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Boshlanish sanasi</label>
            <input v-model="form.start_date" type="date" class="w-full rounded-lg border-gray-200" />
          </div>
          <div>
            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Yakuniy muddat</label>
            <input v-model="form.end_date" type="date" class="w-full rounded-lg border-gray-200" />
          </div>
        </div>
      </div>
    </div>

    <div class="mt-8 bg-white rounded-xl shadow-sm border overflow-hidden">
      <div class="p-4 bg-gray-50 border-b font-bold">Baholash mezonlari og'irligi</div>
      <table class="w-full text-left">
        <tr v-for="rule in rules" :key="rule.name" class="border-b last:border-0">
          <td class="px-6 py-4 font-medium">{{ rule.name }}</td>
          <td class="px-6 py-4 text-gray-500 text-sm">{{ rule.description }}</td>
          <td class="px-6 py-4 text-right font-bold text-blue-600">{{ rule.weight }}%</td>
        </tr>
      </table>
    </div>
  </MainLayout>
</template>

<script setup>
import { reactive } from 'vue';
import { Head } from '@inertiajs/vue3';
import MainLayout from '@/components/layout/AdminLayout.vue';

const form = reactive({
  threshold_50: 85,
  threshold_25: 70,
  start_date: '2026-04-01',
  end_date: '2026-05-30'
});

const rules = [
  { name: 'GPA', description: "Umumiy akademik ko'rsatkich", weight: 40 },
  { name: 'Til', description: 'IELTS / CEFR sertifikatlari', weight: 20 },
  { name: 'Ilmiy ishlar', description: "Chop etilgan maqola yoki tadqiqotlar", weight: 20 },
  { name: 'Universitet faolligi', description: 'Tadbirlardagi ishtirok', weight: 20 }
];
</script>