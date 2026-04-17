<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import SecurityController from '@/actions/App/Http/Controllers/Settings/SecurityController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import AdminLayout from '@/components/layout/AdminLayout.vue';
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { send } from '@/routes/verification';

defineOptions({ name: 'ProfileSettingsPage' });

defineProps({
    mustVerifyEmail: Boolean,
    status: {
        type: String,
        default: '',
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <AdminLayout>
<Head title="Profil sozlamalari" />
<PageBreadcrumb page-title="Profil sozlamalari" />

        <h1 class="sr-only">Profil sozlamalari</h1>

        <div class="flex flex-col space-y-6 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 lg:p-6">
            <Heading
                variant="small"
title="Profil ma'lumotlari"
                description="Ism va email manzilingizni yangilang"
            />

            <Form
                v-slot="{ errors, processing }"
                v-bind="ProfileController.update.form()"
                class="space-y-6"
            >
                <div class="grid gap-2">
<Label for="name">Ism</Label>
                    <Input
                        id="name"
                        class="mt-1 block w-full"
                        name="name"
                        :default-value="user.name"
                        required
                        autocomplete="name"
placeholder="To'liq ism"
                    />
                    <InputError class="mt-2" :message="errors.name" />
                </div>

                <div class="grid gap-2">
<Label for="email">Email manzili</Label>
                    <Input
                        id="email"
                        type="email"
                        class="mt-1 block w-full"
                        name="email"
                        :default-value="user.email"
                        required
                        autocomplete="username"
placeholder="email@example.com"
                    />
                    <InputError class="mt-2" :message="errors.email" />
                </div>

                <div v-if="mustVerifyEmail && !user.email_verified_at">
                    <p class="-mt-4 text-sm text-muted-foreground">
                        Email manzilingiz hali tasdiqlanmagan.
                        <Link
                            :href="send()"
                            as="button"
                            class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                        >
                            Tasdiqlash xatini qayta yuborish uchun shu yerga bosing.
                        </Link>
                    </p>

                    <div
                        v-if="status === 'verification-link-sent'"
                        class="mt-2 text-sm font-medium text-green-600"
                    >
                        Email manzilingizga yangi tasdiqlash havolasi yuborildi.
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <Button :disabled="processing" data-test="update-profile-button"
>Saqlash</Button
                    >
                </div>
            </Form>
        </div>

        <div class="flex flex-col space-y-6 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 lg:p-6">
            <Heading
                variant="small"
                title="Parolni yangilash"
                description="Joriy parolingizni yangilang"
            />

            <Form
                v-slot="{ errors, processing }"
                v-bind="SecurityController.update.form()"
                :options="{ preserveScroll: true }"
                reset-on-success
                :reset-on-error="['password', 'password_confirmation', 'current_password']"
                class="space-y-6"
            >
                <div class="grid gap-2">
                    <Label for="current_password">Joriy parol</Label>
                    <PasswordInput
                        id="current_password"
                        name="current_password"
                        class="mt-1 block w-full"
                        autocomplete="current-password"
                        placeholder="Joriy parol"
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
                        placeholder="Yangi parol"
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
                        placeholder="Parolni qayta kiriting"
                    />
                    <InputError :message="errors.password_confirmation" />
                </div>

                <div class="flex items-center gap-4">
                    <Button :disabled="processing" data-test="update-password-button">
                        Parolni saqlash
                    </Button>
                </div>
            </Form>
        </div>
    </AdminLayout>
</template>
