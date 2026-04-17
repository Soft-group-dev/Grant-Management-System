<template>
  <AdminLayout>
    <Head title="Grantlar ro'yxati" />
    <PageBreadcrumb :page-title="currentPageTitle" />
    <div class="space-y-5 sm:space-y-6">
      <ComponentCard title="Avtomatik grant sozlamalari">
        <div class="space-y-4">
          <div class="grid gap-4 md:grid-cols-2">
            <div
              v-for="range in ranges"
              :key="range.type"
              class="rounded-xl border border-indigo-200 bg-indigo-50 p-4 dark:border-indigo-900/60 dark:bg-indigo-500/10"
            >
              <p class="mb-2 text-sm font-semibold text-indigo-700 dark:text-indigo-300">{{ range.type }} grant</p>
              <div class="flex gap-2">
                <input
                  v-model="range.min"
                  type="number"
                  placeholder="Min"
                  class="w-1/2 rounded-lg border border-indigo-200 bg-white p-2 text-sm text-gray-900 dark:border-indigo-800 dark:bg-gray-900 dark:text-gray-100"
                />
                <input
                  v-model="range.max"
                  type="number"
                  placeholder="Max"
                  class="w-1/2 rounded-lg border border-indigo-200 bg-white p-2 text-sm text-gray-900 dark:border-indigo-800 dark:bg-gray-900 dark:text-gray-100"
                />
              </div>
            </div>
          </div>

          <div class="flex flex-wrap gap-3">
            <button
              class="w-full rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700 sm:w-auto"
              @click="saveRanges"
            >
              Save Ranges
            </button>
            <button
              class="w-full rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-rose-700 sm:w-auto"
              @click="assignGrant"
            >
              Auto Grant
            </button>
          </div>
        </div>
      </ComponentCard>

      <ComponentCard title="Grantlar ro'yxati">
        <div class="mb-4">
          <input
            v-model="search"
            type="text"
            placeholder="FIO, fakultet, yo'nalish yoki grant turi bo'yicha qidiring..."
            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 outline-none ring-indigo-200 transition focus:ring dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
          />
        </div>
        <BasicTableOne :grants="grants" />
      </ComponentCard>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, router } from "@inertiajs/vue3";
import { onBeforeUnmount, ref, watch } from "vue";
import PageBreadcrumb from "@/components/common/PageBreadcrumb.vue";
import AdminLayout from "@/components/layout/AdminLayout.vue";
import ComponentCard from "@/components/common/ComponentCard.vue";
import BasicTableOne from "@/components/tables/basic-tables/BasicTableOne.vue";
import { showError, showSuccess, showWarning } from "@/lib/swal";

const props = defineProps({
  grants: {
    type: Array,
    default: () => [],
  },
  filters: {
    type: Object,
    default: () => ({}),
  },
});

const currentPageTitle = ref("Grantlar ro'yxati");
const search = ref(props.filters?.search ?? "");
let searchDebounceId = null;

const ranges = ref([
  { type: "100%", min: "", max: "" },
  { type: "75%", min: "", max: "" },
  { type: "50%", min: "", max: "" },
  { type: "25%", min: "", max: "" },
]);

const saveRanges = () => {
  const cleanRanges = ranges.value.filter((range) => range.min !== "" && range.max !== "");

  if (cleanRanges.length === 0) {
    showWarning("Range kiriting!");
    return;
  }

  router.post("/grant/ranges", { ranges: cleanRanges }, {
    onSuccess: () => showSuccess("Ranges saqlandi"),
    onError: (errors) => {
      showError(Object.values(errors).flat().join("\n"), "Range saqlanmadi");
    },
  });
};

const assignGrant = () => {
  router.post("/grant/assign", {}, {
    onSuccess: () => {
      showSuccess("Grantlar avtomatik berildi");
      router.reload({ only: ["grants"] });
    },
    onError: (errors) => {
      showError(Object.values(errors).flat().join("\n"), "Auto grant xatoligi");
    },
  });
};

watch(search, (value) => {
  if (searchDebounceId) {
    clearTimeout(searchDebounceId);
  }

  searchDebounceId = setTimeout(() => {
    router.get("grant/table", { search: value }, {
      preserveState: true,
      preserveScroll: true,
      replace: true,
      only: ["grants", "filters"],
    });
  }, 300);
});

onBeforeUnmount(() => {
  if (searchDebounceId) {
    clearTimeout(searchDebounceId);
  }
});
</script>
