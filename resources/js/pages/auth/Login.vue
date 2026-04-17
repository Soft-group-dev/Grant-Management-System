<script setup>
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';
import logo from '@/assets/images.jpeg'
defineOptions({
    name: 'LoginPage',
    layout: false,
});

defineProps({
    status: String,
    canResetPassword: Boolean,
    canRegister: Boolean,
});
</script>

<template>
    <Head title="Kirish — Universitet Iftixori Granti" />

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
                    Iftixori Granti
                </h1>
                <p class="text-slate-400 text-sm">Universitetning rasmiy grant dasturi</p>
            </div>

            <!-- Login card -->
            <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl p-8 shadow-2xl">
                <!-- Status message -->
                <div
                    v-if="status"
                    class="mb-6 p-4 bg-green-500/20 border border-green-500/30 rounded-xl text-green-200 text-sm text-center font-medium"
                >
                    {{ status }}
                </div>

                <Form
                    v-slot="{ errors, processing }"
                    v-bind="store.form()"
                    :reset-on-success="['password']"
                    class="space-y-6"
                >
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
                            autofocus
                            :tabindex="1"
                            autocomplete="email"
                            placeholder="email@example.com"
                            class="bg-white/5 border border-white/10 text-white placeholder:text-white/40 focus:border-red-800 focus:bg-white/10 focus:ring-red-800/20 rounded-xl transition-all"
                        />
                        <InputError :message="errors.email" class="text-red-300 text-xs mt-1" />
                    </div>

                    <!-- Password field -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <Label for="password" class="text-white/90 font-semibold text-sm">
                                <span class="flex items-center gap-2">
                                    <i class="bi bi-lock"></i>
                                    Parol
                                </span>
                            </Label>
                            <TextLink
                                v-if="canResetPassword"
                                :href="request()"
                                class="text-red-400 hover:text-red-300 text-xs font-medium transition-colors"
                                :tabindex="5"
                            >
                                Parolni unutdingizmi?
                            </TextLink>
                        </div>
                        <PasswordInput
                            id="password"
                            name="password"
                            required
                            :tabindex="2"
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="bg-white/5 border border-white/10 text-white placeholder:text-white/40 focus:border-red-800 focus:bg-white/10 focus:ring-red-800/20 rounded-xl transition-all"
                        />
                        <InputError :message="errors.password" class="text-red-300 text-xs mt-1" />
                    </div>

                    <!-- Remember me -->
                    <div class="flex items-center space-x-3">
                        <Checkbox
                            id="remember"
                            name="remember"
                            :tabindex="3"
                            class="border-white/20 bg-white/5"
                        />
                        <Label for="remember" class="text-white/70 text-sm font-medium cursor-pointer">
                            Meni eslab qol
                        </Label>
                    </div>

                    <!-- Submit button -->
                    <Button
                        type="submit"
                        class="w-full mt-8 bg-gradient-to-r from-red-800 to-red-900 hover:from-red-900 hover:to-red-950 text-white font-bold py-3 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg shadow-red-800/30 flex items-center justify-center gap-2 text-base"
                        :tabindex="4"
                        :disabled="processing"
                        data-test="login-button"
                    >
                        <Spinner v-if="processing" />
                        <span v-if="!processing"><i class="bi bi-box-arrow-in-right"></i> Kirish</span>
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

                <!-- Register link -->
                <div
                    v-if="canRegister"
                    class="text-center text-white/70 text-sm"
                >
                    <span>Akkauntingiz yo'qmi? </span>
                    <TextLink
                        :href="register()"
                        :tabindex="5"
                        class="text-red-400 hover:text-red-300 font-semibold transition-colors"
                    >
                        Ro'yxatdan o'tish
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

/* Animation for background elements */
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}
</style>