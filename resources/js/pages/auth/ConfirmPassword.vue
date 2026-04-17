<script setup>
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/password/confirm';

defineOptions({
    layout: {
        title: 'Parolni tasdiqlang',
        description:
            "Bu ilovaning himoyalangan bo'limi. Davom etishdan oldin parolingizni tasdiqlang.",
    },
});
</script>

<template>
    <Head title="Parolni tasdiqlash" />

    <Form
        v-slot="{ errors, processing }"
        v-bind="store.form()"
        reset-on-success
    >
        <div class="space-y-6">
            <div class="grid gap-2">
                <Label html-for="password">Parol</Label>
                <PasswordInput
                    id="password"
                    name="password"
                    class="mt-1 block w-full"
                    required
                    autocomplete="current-password"
                    autofocus
                />

                <InputError :message="errors.password" />
            </div>

            <div class="flex items-center">
                <Button
                    class="w-full"
                    :disabled="processing"
                    data-test="confirm-password-button"
                >
                    <Spinner v-if="processing" />
                    Parolni tasdiqlash
                </Button>
            </div>
        </div>
    </Form>
</template>
