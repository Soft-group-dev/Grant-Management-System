<template>
  <Head title="System Settings" />
  <MainLayout>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <div class="bg-white p-6 rounded-xl shadow-sm border">
        <h3 class="font-bold text-lg mb-4">Grant Thresholds</h3>
        <div class="space-y-6">
          <div>
            <div class="flex justify-between mb-2">
              <label class="text-sm font-medium">50% Grant Minimum Score</label>
              <span class="text-blue-600 font-bold">{{ form.threshold_50 }}%</span>
            </div>
            <input type="range" v-model="form.threshold_50" min="50" max="100" class="w-full" />
          </div>
          <div>
            <div class="flex justify-between mb-2">
              <label class="text-sm font-medium">25% Grant Minimum Score</label>
              <span class="text-blue-600 font-bold">{{ form.threshold_25 }}%</span>
            </div>
            <input type="range" v-model="form.threshold_25" min="30" max="70" class="w-full" />
          </div>
        </div>
      </div>

      <div class="bg-white p-6 rounded-xl shadow-sm border">
        <h3 class="font-bold text-lg mb-4">Application Window</h3>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Start Date</label>
            <input type="date" v-model="form.start_date" class="w-full rounded-lg border-gray-200" />
          </div>
          <div>
            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Deadline</label>
            <input type="date" v-model="form.end_date" class="w-full rounded-lg border-gray-200" />
          </div>
        </div>
      </div>
    </div>

    <div class="mt-8 bg-white rounded-xl shadow-sm border overflow-hidden">
      <div class="p-4 bg-gray-50 border-b font-bold">Scoring Weight Criteria</div>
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
import MainLayout from '@/Layouts/MainLayout.vue';

const form = reactive({
  threshold_50: 85,
  threshold_25: 70,
  start_date: '2026-04-01',
  end_date: '2026-05-30'
});

const rules = [
  { name: 'GPA', description: 'Overall academic performance', weight: 40 },
  { name: 'Language', description: 'IELTS / CEFR certificates', weight: 20 },
  { name: 'Scientific Works', description: 'Published articles or research', weight: 20 },
  { name: 'University Activity', description: 'Participation in events', weight: 20 }
];
</script>