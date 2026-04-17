<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { ShieldCheck } from 'lucide-vue-next';
import { onUnmounted, ref } from 'vue';
import SecurityController from '@/actions/App/Http/Controllers/Settings/SecurityController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import AdminLayout from '@/components/layout/AdminLayout.vue';
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TwoFactorRecoveryCodes from '@/components/TwoFactorRecoveryCodes.vue';
import TwoFactorSetupModal from '@/components/TwoFactorSetupModal.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { useTwoFactorAuth } from '@/composables/useTwoFactorAuth';
import { disable, enable } from '@/routes/two-factor';

defineOptions({ name: 'SecuritySettingsPage' });

defineProps({
    canManageTwoFactor: {
        type: Boolean,
        default: false,
    },
    requiresConfirmation: {
        type: Boolean,
        default: false,
    },
    twoFactorEnabled: {
        type: Boolean,
        default: false,
    },
});

const { hasSetupData, clearTwoFactorAuthData } = useTwoFactorAuth();
const showSetupModal = ref(false);

onUnmounted(() => clearTwoFactorAuthData());
</script>

<template>
    <AdminLayout>
<Head title="Xavfsizlik sozlamalari" />
<PageBreadcrumb page-title="Xavfsizlik sozlamalari" />

        <h1 class="sr-only">Xavfsizlik sozlamalari</h1>

        <div class="space-y-6 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 lg:p-6">
        <Heading
            variant="small"
title="Parolni yangilash"
            description="Hisobingiz xavfsizligi uchun uzun va tasodifiy parol ishlating"
        />

        <Form
            v-slot="{ errors, processing }"
            v-bind="SecurityController.update.form()"
            :options="{
                preserveScroll: true,
            }"
            reset-on-success
            :reset-on-error="[
                'password',
                'password_confirmation',
                'current_password',
            ]"
            class="space-y-6"
        >
            <div class="grid gap-2">
<Label for="current_password">Joriy parol</Label>
                <PasswordInput
                    id="current_password"
                    name="current_password"
                    class="mt-1 block w-full"
                    autocomplete="current-password"
placeholder="••••••••"
                />
                <InputError :message="errors.current_password" />
            </div>

            <div class="grid gap-2">
<Label for="password">Yangi parol</Label>
                <PasswordInput
                    id="password"
                    name="password"
                    class="mt-1 block w-full"
                    autocomplete="new-password"
placeholder="••••••••"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
<Label for="password_confirmation">Parolni tasdiqlang</Label>
                <PasswordInput
                    id="password_confirmation"
                    name="password_confirmation"
                    class="mt-1 block w-full"
                    autocomplete="new-password"
placeholder="••••••••"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <div class="flex items-center gap-4">
                <Button
                    :disabled="processing"
                    data-test="update-password-button"
                >
                    Parolni saqlash
                </Button>
            </div>
        </Form>
        </div>

        <div v-if="canManageTwoFactor" class="mt-6 space-y-6 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 lg:p-6">
        <Heading
            variant="small"
title="Ikki faktorli autentifikatsiya"
            description="Ikki faktorli autentifikatsiya sozlamalarini boshqaring"
        />

        <div
            v-if="!twoFactorEnabled"
            class="flex flex-col items-start justify-start space-y-4"
        >
            <p class="text-sm text-muted-foreground">
                Ikki faktorli autentifikatsiyani yoqsangiz, tizimga kirishda
                qo'shimcha xavfsizlik PIN-kodi so'raladi. Ushbu kodni
                telefoningizdagi TOTP qo'llab-quvvatlaydigan ilovadan olasiz.
            </p>

            <div>
                <Button v-if="hasSetupData" @click="showSetupModal = true">
                    <ShieldCheck />Sozlashni davom ettirish
                </Button>
                <Form
                    v-else
                    v-slot="{ processing }"
                    v-bind="enable.form()"
                    @success="showSetupModal = true"
                >
                    <Button type="submit" :disabled="processing">
                        2FA ni yoqing
                    </Button>
                </Form>
            </div>
        </div>

        <div v-else class="flex flex-col items-start justify-start space-y-4">
            <p class="text-sm text-muted-foreground">
                Tizimga kirishda sizdan xavfsiz tasodifiy PIN-kod so'raladi.
                Uni telefoningizdagi TOTP ilovasidan olishingiz mumkin.
            </p>

            <div class="relative inline">
                <Form v-slot="{ processing }" v-bind="disable.form()">
                    <Button
                        variant="destructive"
                        type="submit"
                        :disabled="processing"
                    >
                        2FA ni o'chirish
                    </Button>
                </Form>
            </div>

            <TwoFactorRecoveryCodes />
        </div>

        <TwoFactorSetupModal
            v-model:is-open="showSetupModal"
            :requires-confirmation="requiresConfirmation"
            :two-factor-enabled="twoFactorEnabled"
        />
        </div>
    </AdminLayout>
</template>
