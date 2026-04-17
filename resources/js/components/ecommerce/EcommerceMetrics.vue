<template>
    <div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 md:p-6">
            <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
                <svg
class="fill-gray-800 dark:fill-white/90" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
fill-rule="evenodd" clip-rule="evenodd"
                        d="M8.80443 5.60156C7.59109 5.60156 6.60749 6.58517 6.60749 7.79851C6.60749 9.01185 7.59109 9.99545 8.80443 9.99545C10.0178 9.99545 11.0014 9.01185 11.0014 7.79851C11.0014 6.58517 10.0178 5.60156 8.80443 5.60156ZM5.10749 7.79851C5.10749 5.75674 6.76267 4.10156 8.80443 4.10156C10.8462 4.10156 12.5014 5.75674 12.5014 7.79851C12.5014 9.84027 10.8462 11.4955 8.80443 11.4955C6.76267 11.4955 5.10749 9.84027 5.10749 7.79851ZM4.86252 15.3208C4.08769 16.0881 3.70377 17.0608 3.51705 17.8611C3.48384 18.0034 3.5211 18.1175 3.60712 18.2112C3.70161 18.3141 3.86659 18.3987 4.07591 18.3987H13.4249C13.6343 18.3987 13.7992 18.3141 13.8937 18.2112C13.9797 18.1175 14.017 18.0034 13.9838 17.8611C13.7971 17.0608 13.4132 16.0881 12.6383 15.3208C11.8821 14.572 10.6899 13.955 8.75042 13.955C6.81096 13.955 5.61877 14.572 4.86252 15.3208ZM3.8071 14.2549C4.87163 13.2009 6.45602 12.455 8.75042 12.455C11.0448 12.455 12.6292 13.2009 13.6937 14.2549C14.7397 15.2906 15.2207 16.5607 15.4446 17.5202C15.7658 18.8971 14.6071 19.8987 13.4249 19.8987H4.07591C2.89369 19.8987 1.73504 18.8971 2.05628 17.5202C2.28015 16.5607 2.76117 15.2906 3.8071 14.2549ZM15.3042 11.4955C14.4702 11.4955 13.7006 11.2193 13.0821 10.7533C13.3742 10.3314 13.6054 9.86419 13.7632 9.36432C14.1597 9.75463 14.7039 9.99545 15.3042 9.99545C16.5176 9.99545 17.5012 9.01185 17.5012 7.79851C17.5012 6.58517 16.5176 5.60156 15.3042 5.60156C14.7039 5.60156 14.1597 5.84239 13.7632 6.23271C13.6054 5.73284 13.3741 5.26561 13.082 4.84371C13.7006 4.37777 14.4702 4.10156 15.3042 4.10156C17.346 4.10156 19.0012 5.75674 19.0012 7.79851C19.0012 9.84027 17.346 11.4955 15.3042 11.4955ZM19.9248 19.8987H16.3901C16.7014 19.4736 16.9159 18.969 16.9827 18.3987H19.9248C20.1341 18.3987 20.2991 18.3141 20.3936 18.2112C20.4796 18.1175 20.5169 18.0034 20.4837 17.861C20.2969 17.0607 19.913 16.088 19.1382 15.3208C18.4047 14.5945 17.261 13.9921 15.4231 13.9566C15.2232 13.6945 14.9995 13.437 14.7491 13.1891C14.5144 12.9566 14.262 12.7384 13.9916 12.5362C14.3853 12.4831 14.8044 12.4549 15.2503 12.4549C17.5447 12.4549 19.1291 13.2008 20.1936 14.2549C21.2395 15.2906 21.7206 16.5607 21.9444 17.5202C22.2657 18.8971 21.107 19.8987 19.9248 19.8987Z"
                        fill="" />
                </svg>
            </div>

            <div class="flex items-end justify-between mt-5">
                <div>
                    <span class="text-sm text-gray-500 dark:text-gray-400">Arizalar soni</span>
                    <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">{{ totalApplications }}</h4>
                </div>


            </div>
        </div>

        <div
            class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 md:p-6"
            :class="isSuperadmin ? 'cursor-pointer transition hover:border-indigo-300' : ''"
            @click="openRegistrarModal"
        >
            <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
                <svg
class="fill-gray-800 dark:fill-white/90" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
d="M8 6.5C8 4.567 9.567 3 11.5 3H16.5C18.433 3 20 4.567 20 6.5V11.5C20 13.433 18.433 15 16.5 15H11.5C9.567 15 8 13.433 8 11.5V6.5Z"
                        fill="" />
                    <path
d="M4 8.5C4 7.119 5.119 6 6.5 6H7V11.5C7 13.985 9.015 16 11.5 16H17V16.5C17 17.881 15.881 19 14.5 19H6.5C5.119 19 4 17.881 4 16.5V8.5Z"
                        fill="" />
                </svg>
            </div>

            <div class="flex items-end justify-between mt-5">
                <div>
                    <span class="text-sm text-gray-500 dark:text-gray-400">
                        Registrator {{ isSuperadmin ? "(bosib ko'ring)" : '' }}
                    </span>
                    <div class="mt-3 grid grid-cols-3 gap-2">
                        <div class="text-center">
                            <p class="inline-flex items-center gap-1 text-[10px] text-red-500">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                Jarayonda
                            </p>
                            <h4 class="font-bold text-red-500 text-title-sm">{{ registrarInProgress }}</h4>
                        </div>
                        <div class="text-center">
                            <p class="inline-flex items-center gap-1 text-[10px] text-green-500">
                                <span class="h-2 w-2 rounded-full bg-green-500"></span>
                                Tasdiqlangan
                            </p>
                            <h4 class="font-bold text-green-500 text-title-sm">{{ registrarApproved }}</h4>
                        </div>
                        <div class="text-center">
                            <p class="inline-flex items-center gap-1 text-[10px] text-blue-500">
                                <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                                Rad etilgan
                            </p>
                            <h4 class="font-bold text-blue-500 text-title-sm">{{ registrarRejected }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div
            class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 md:p-6"
            :class="isSuperadmin ? 'cursor-pointer transition hover:border-indigo-300' : ''"
            @click="openAdminModal"
        >
            <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
                <svg
class="stroke-gray-800 dark:stroke-white/90" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
d="M4 7.5C4 6.672 4.672 6 5.5 6H18.5C19.328 6 20 6.672 20 7.5V16.5C20 17.328 19.328 18 18.5 18H5.5C4.672 18 4 17.328 4 16.5V7.5Z"
                        stroke-width="1.8" />
                    <path d="M8 10H16M8 14H13" stroke-width="1.8" stroke-linecap="round" />
                </svg>
            </div>

            <div>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    Admin {{ isSuperadmin ? "(bosib ko'ring)" : '' }}
                </span>
                <div class="mt-3 grid grid-cols-3 gap-2">
                    <div class="text-center">
                        <p class="inline-flex items-center gap-1 text-[10px] text-red-500">
                            <span class="h-2 w-2 rounded-full bg-red-500"></span>
                            Jarayonda
                        </p>
                        <h4 class="font-bold text-red-500 text-title-sm">{{ adminInProgress }}</h4>
                    </div>
                    <div class="text-center">
                        <p class="inline-flex items-center gap-1 text-[10px] text-green-500">
                            <span class="h-2 w-2 rounded-full bg-green-500"></span>
                            Tasdiqlangan
                        </p>
                        <h4 class="font-bold text-green-500 text-title-sm">{{ adminApproved }}</h4>
                    </div>
                    <div class="text-center">
                        <p class="inline-flex items-center gap-1 text-[10px] text-blue-500">
                            <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                            Rad etilgan
                        </p>
                        <h4 class="font-bold text-blue-500 text-title-sm">{{ adminRejected }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 md:p-6">
            <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
                <svg
class="fill-gray-800 dark:fill-white/90" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M7 5.5C7 4.672 7.672 4 8.5 4H15.5C16.328 4 17 4.672 17 5.5V8H7V5.5Z" fill="" />
                    <path
d="M5 10.5C5 9.672 5.672 9 6.5 9H17.5C18.328 9 19 9.672 19 10.5V18.5C19 19.328 18.328 20 17.5 20H6.5C5.672 20 5 19.328 5 18.5V10.5Z"
                        fill="" />
                    <circle cx="12" cy="14.5" r="2.2" class="fill-white dark:fill-gray-900" />
                </svg>
            </div>

            <div>
                    <span class="text-sm text-gray-500 dark:text-gray-400">Grant ball & final tasdiq</span>
                    <div class="mt-3 grid grid-cols-3 gap-2">
                        <div class="text-center">
                            <p class="inline-flex items-center gap-1 text-[10px] text-red-500">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                Jarayonda
                            </p>
                            <h4 class="font-bold text-red-500 text-title-sm">{{ finalInProgress }}</h4>
                        </div>
                        <div class="text-center">
                            <p class="inline-flex items-center gap-1 text-[10px] text-green-500">
                                <span class="h-2 w-2 rounded-full bg-green-500"></span>
                                Tasdiqlangan
                            </p>
                            <h4 class="font-bold text-green-500 text-title-sm">{{ finalApproved }}</h4>
                        </div>
                        <div class="text-center">
                            <p class="inline-flex items-center gap-1 text-[10px] text-blue-500">
                                <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                                Rad etilgan
                            </p>
                            <h4 class="font-bold text-blue-500 text-title-sm">{{ finalRejected }}</h4>
                        </div>
                    </div>
                </div>
        </div>
        </div>
        <div
            v-if="isSuperadmin && isRegistrarModalOpen"
            class="fixed inset-0 z-[100000] flex items-center justify-center bg-black/50 p-4"
            @click.self="closeRegistrarModal"
        >
            <div class="w-full max-w-xl rounded-2xl border border-gray-200 bg-white p-5 shadow-xl dark:border-gray-800 dark:bg-gray-900">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                        Registratorlar bo'yicha ko'rib chiqilgan arizalar
                    </h3>
                    <button
                        class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800"
                        @click="closeRegistrarModal"
                    >
                        Yopish
                    </button>
                </div>

                <div v-if="sortedRegistrarReviewers.length" class="max-h-80 overflow-auto rounded-xl border border-gray-100 dark:border-gray-800">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-800/70">
                            <tr>
                                <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">#</th>
                                <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Registrator</th>
                                <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Ko'rib chiqilgan ariza</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(reviewer, index) in sortedRegistrarReviewers"
                                :key="reviewer.id"
                                class="border-t border-gray-100 dark:border-gray-800"
                            >
                                <td class="p-3 text-gray-700 dark:text-gray-200">{{ index + 1 }}</td>
                                <td class="p-3 text-gray-700 dark:text-gray-200">{{ reviewer.name }}</td>
                                <td class="p-3 font-semibold text-indigo-600 dark:text-indigo-300">{{ reviewer.reviewed_count }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p v-else class="text-sm text-gray-500 dark:text-gray-400">
                    Registratorlar ro'yxati topilmadi.
                </p>
            </div>
        </div>
        <div
            v-if="isSuperadmin && isAdminModalOpen"
            class="fixed inset-0 z-[100000] flex items-center justify-center bg-black/50 p-4"
            @click.self="closeAdminModal"
        >
            <div class="w-full max-w-xl rounded-2xl border border-gray-200 bg-white p-5 shadow-xl dark:border-gray-800 dark:bg-gray-900">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                        Adminlar bo'yicha ko'rib chiqilgan arizalar
                    </h3>
                    <button
                        class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800"
                        @click="closeAdminModal"
                    >
                        Yopish
                    </button>
                </div>

                <div v-if="sortedAdminReviewers.length" class="max-h-80 overflow-auto rounded-xl border border-gray-100 dark:border-gray-800">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-800/70">
                            <tr>
                                <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">#</th>
                                <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Admin</th>
                                <th class="p-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Ko'rib chiqilgan ariza</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(reviewer, index) in sortedAdminReviewers"
                                :key="reviewer.id"
                                class="border-t border-gray-100 dark:border-gray-800"
                            >
                                <td class="p-3 text-gray-700 dark:text-gray-200">{{ index + 1 }}</td>
                                <td class="p-3 text-gray-700 dark:text-gray-200">{{ reviewer.name }}</td>
                                <td class="p-3 font-semibold text-indigo-600 dark:text-indigo-300">{{ reviewer.reviewed_count }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p v-else class="text-sm text-gray-500 dark:text-gray-400">
                    Adminlar ro'yxati topilmadi.
                </p>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();

const totalApplications = computed(
    () => page.props.dashboardStats?.totalApplications ?? 0,
);
const registrarInProgress = computed(
    () => page.props.dashboardStats?.registrar.inProgress ?? 0,
);
const registrarApproved = computed(
    () => page.props.dashboardStats?.registrar.approved ?? 0,
);
const registrarRejected = computed(
    () => page.props.dashboardStats?.registrar.rejected ?? 0,
);
const adminInProgress = computed(
    () => page.props.dashboardStats?.admin.inProgress ?? 0,
);
const adminApproved = computed(
    () => page.props.dashboardStats?.admin.approved ?? 0,
);
const adminRejected = computed(
    () => page.props.dashboardStats?.admin.rejected ?? 0,
);
const adminReviewers = computed(
    () => page.props.dashboardStats?.admin.reviewers ?? [],
);
const finalInProgress = computed(
    () => page.props.dashboardStats?.final.inProgress ?? 0,
);
const finalApproved = computed(
    () => page.props.dashboardStats?.final.approved ?? 0,
);
const finalRejected = computed(
    () => page.props.dashboardStats?.final.rejected ?? 0,
);
const registrarReviewers = computed(
    () => page.props.dashboardStats?.registrar.reviewers ?? [],
);
const isSuperadmin = computed(
    () => page.props.auth?.user?.role === 'superadmin',
);
const sortedRegistrarReviewers = computed(() => {
    return [...registrarReviewers.value].sort((a, b) => {
        const countDiff = (b.reviewed_count ?? 0) - (a.reviewed_count ?? 0);

        if (countDiff !== 0) {
            return countDiff;
        }

        return String(a.name ?? '').localeCompare(String(b.name ?? ''), 'uz', { sensitivity: 'base' });
    });
});
const sortedAdminReviewers = computed(() => {
    return [...adminReviewers.value].sort((a, b) => {
        const countDiff = (b.reviewed_count ?? 0) - (a.reviewed_count ?? 0);

        if (countDiff !== 0) {
            return countDiff;
        }

        return String(a.name ?? '').localeCompare(String(b.name ?? ''), 'uz', { sensitivity: 'base' });
    });
});

const isRegistrarModalOpen = ref(false);
const isAdminModalOpen = ref(false);

const openRegistrarModal = () => {
    if (!isSuperadmin.value) {
        return;
    }

    isRegistrarModalOpen.value = true;
};

const closeRegistrarModal = () => {
    isRegistrarModalOpen.value = false;
};
const openAdminModal = () => {
    if (!isSuperadmin.value) {
        return;
    }

    isAdminModalOpen.value = true;
};

const closeAdminModal = () => {
    isAdminModalOpen.value = false;
};
</script>
