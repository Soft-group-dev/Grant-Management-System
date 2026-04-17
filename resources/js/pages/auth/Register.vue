<script setup>
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';
import logo from '@/assets/images.jpeg'
defineOptions({
    name: 'RegisterPage',
    layout: false,
});
</script>

<template>
    <Head title="Ro'yxatdan o'tish — Universitet Iftixori Granti" />

    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 flex items-center justify-center p-4 relative overflow-hidden">
        <!-- Animated background elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-red-800/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-red-700/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
        </div>

        <!-- Main container -->
        <div class="relative w-full max-w-md">
            <!-- Header with logo -->
            <div class="text-center mb-8">
                <div class="flex justify-center mb-6">
                    <div class="w-20 h-20 bg-gradient-to-br from-red-800 to-red-900 rounded-2xl flex items-center justify-center shadow-lg shadow-red-800/20">
                      <img :src="logo" alt="" style="width: 100%; height: 100%; border-radius: 50px;">
                    </div>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2" style="font-family: 'Playfair Display', serif;">
                    Akkaunt ochish
                </h1>
                <p class="text-slate-400 text-sm">Iftixori Granti dasturiga qo'shiling</p>
            </div>

            <!-- Register card -->
            <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl p-8 shadow-2xl">
                <Form
                    v-slot="{ errors, processing }"
                    v-bind="store.form()"
                    :reset-on-success="['password', 'password_confirmation']"
                    class="space-y-5"
                >
                    <!-- Name field -->
                    <div class="space-y-2">
                        <Label for="name" class="text-white/90 font-semibold text-sm">
                            <span class="flex items-center gap-2">
                                <i class="bi bi-person"></i>
                                To'liq ismi
                            </span>
                        </Label>
                        <Input
                            id="name"
                            type="text"
                            name="name"
                            required
                            autofocus
                            :tabindex="1"
                            autocomplete="name"
                            placeholder="Ismingizni kiriting"
                            class="bg-white/5 border border-white/10 text-white placeholder:text-white/40 focus:border-red-800 focus:bg-white/10 focus:ring-red-800/20 rounded-xl transition-all"
                        />
                        <InputError :message="errors.name" class="text-red-300 text-xs mt-1" />
                    </div>

                    <!-- Email field -->
                    <div class="space-y-2">
                        <Label for="email" class="text-white/90 font-semibold text-sm">
                            <span class="flex items-center gap-2">
                                <i class="bi bi-envelope"></i>
                                Email manzili
                            </span>
                        </Label>
                        <Input
                            id="email"
                            type="email"
                            name="email"
                            required
                            :tabindex="2"
                            autocomplete="email"
                            placeholder="email@example.com"
                            class="bg-white/5 border border-white/10 text-white placeholder:text-white/40 focus:border-red-800 focus:bg-white/10 focus:ring-red-800/20 rounded-xl transition-all"
                        />
                        <InputError :message="errors.email" class="text-red-300 text-xs mt-1" />
                    </div>

                    <!-- Password field -->
                    <div class="space-y-2">
                        <Label for="password" class="text-white/90 font-semibold text-sm">
                            <span class="flex items-center gap-2">
                                <i class="bi bi-lock"></i>
                                Parol
                            </span>
                        </Label>
                        <PasswordInput
                            id="password"
                            name="password"
                            required
                            :tabindex="3"
                            autocomplete="new-password"
                            placeholder="••••••••"
                            class="bg-white/5 border border-white/10 text-white placeholder:text-white/40 focus:border-red-800 focus:bg-white/10 focus:ring-red-800/20 rounded-xl transition-all"
                        />
                        <InputError :message="errors.password" class="text-red-300 text-xs mt-1" />
                    </div>

                    <!-- Confirm password field -->
                    <div class="space-y-2">
                        <Label for="password_confirmation" class="text-white/90 font-semibold text-sm">
                            <span class="flex items-center gap-2">
                                <i class="bi bi-lock-check"></i>
                                Parolni tasdiqlang
                            </span>
                        </Label>
                        <PasswordInput
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            :tabindex="4"
                            autocomplete="new-password"
                            placeholder="••••••••"
                            class="bg-white/5 border border-white/10 text-white placeholder:text-white/40 focus:border-red-800 focus:bg-white/10 focus:ring-red-800/20 rounded-xl transition-all"
                        />
                        <InputError :message="errors.password_confirmation" class="text-red-300 text-xs mt-1" />
                    </div>

                    <!-- Submit button -->
                    <Button
                        type="submit"
                        class="w-full mt-8 bg-gradient-to-r from-red-800 to-red-900 hover:from-red-900 hover:to-red-950 text-white font-bold py-3 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg shadow-red-800/30 flex items-center justify-center gap-2 text-base"
                        :tabindex="5"
                        :disabled="processing"
                        data-test="register-user-button"
                    >
                        <Spinner v-if="processing" />
                        <span v-if="!processing"><i class="bi bi-person-plus"></i> Akkaunt ochish</span>
                        <span v-else>Tekshirilmoqda...</span>
                    </Button>
                </Form>

                <!-- Divider -->
                <div class="relative my-8">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-white/10"></div>
                    </div>
                    <div class="relative flex justify-center text-xs">
                        <span class="px-2 bg-white/10 text-white/50">yoki</span>
                    </div>
                </div>

                <!-- Login link -->
                <div class="text-center text-white/70 text-sm">
                    <span>Allaqachon akkauntingiz bormi? </span>
                    <TextLink
                        :href="login()"
                        :tabindex="6"
                        class="text-red-400 hover:text-red-300 font-semibold transition-colors"
                    >
                        Kirish
                    </TextLink>
                </div>
            </div>

            <!-- Footer text -->
            <p class="text-center text-white/40 text-xs mt-8">
                © 2026 Universitet Iftixori Granti. Barcha huquqlar himoyalangan.
            </p>
        </div>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap');

/* Custom focus styles */
:deep(input:focus) {
    outline: none;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
}
</style>