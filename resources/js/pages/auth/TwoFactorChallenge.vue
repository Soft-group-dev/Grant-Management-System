<script setup>
import { Form, Head, setLayoutProps } from '@inertiajs/vue3';
import { computed, ref, watchEffect } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    InputOTP,
    InputOTPGroup,
    InputOTPSlot,
} from '@/components/ui/input-otp';
import { store } from '@/routes/two-factor/login';

const authConfigContent = computed(() => {
    if (showRecoveryInput.value) {
        return {
            title: 'Tiklash kodi',
            description:
                'Hisobingizga kirishni tasdiqlash uchun favqulodda tiklash kodlaridan birini kiriting.',
            buttonText: 'autentifikatsiya kodi orqali kirish',
        };
    }

    return {
        title: 'Autentifikatsiya kodi',
        description:
            'Autentifikator ilovangiz bergan kodni kiriting.',
        buttonText: 'tiklash kodi orqali kirish',
    };
});

watchEffect(() => {
    setLayoutProps({
        title: authConfigContent.value.title,
        description: authConfigContent.value.description,
    });
});

const showRecoveryInput = ref(false);

const toggleRecoveryMode = (clearErrors) => {
    showRecoveryInput.value = !showRecoveryInput.value;
    clearErrors();
    code.value = '';
};

const code = ref('');
</script>

<template>
    <Head title="Ikki faktorli tasdiqlash" />

    <div class="space-y-6">
        <template v-if="!showRecoveryInput">
            <Form
                v-slot="{ errors, processing, clearErrors }"
                v-bind="store.form()"
                class="space-y-4"
                reset-on-error
                @error="code = ''"
            >
                <input type="hidden" name="code" :value="code" />
                <div
                    class="flex flex-col items-center justify-center space-y-3 text-center"
                >
                    <div class="flex w-full items-center justify-center">
                        <InputOTP
                            id="otp"
                            v-model="code"
                            :maxlength="6"
                            :disabled="processing"
                            autofocus
                        >
                            <InputOTPGroup>
                                <InputOTPSlot
                                    v-for="index in 6"
                                    :key="index"
                                    :index="index - 1"
                                />
                            </InputOTPGroup>
                        </InputOTP>
                    </div>
                    <InputError :message="errors.code" />
                </div>
                <Button type="submit" class="w-full" :disabled="processing"
                    >Davom etish</Button
                >
                <div class="text-center text-sm text-muted-foreground">
                    <span>yoki </span>
                    <button
                        type="button"
                        class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                        @click="() => toggleRecoveryMode(clearErrors)"
                    >
                        {{ authConfigContent.buttonText }}
                    </button>
                </div>
            </Form>
        </template>

        <template v-else>
            <Form
                v-slot="{ errors, processing, clearErrors }"
                v-bind="store.form()"
                class="space-y-4"
                reset-on-error
            >
                <Input
                    name="recovery_code"
                    type="text"
                    placeholder="Tiklash kodini kiriting"
                    :autofocus="showRecoveryInput"
                    required
                />
                <InputError :message="errors.recovery_code" />
                <Button type="submit" class="w-full" :disabled="processing"
                    >Davom etish</Button
                >

                <div class="text-center text-sm text-muted-foreground">
                    <span>yoki </span>
                    <button
                        type="button"
                        class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                        @click="() => toggleRecoveryMode(clearErrors)"
                    >
                        {{ authConfigContent.buttonText }}
                    </button>
                </div>
            </Form>
        </template>
    </div>
</template>
