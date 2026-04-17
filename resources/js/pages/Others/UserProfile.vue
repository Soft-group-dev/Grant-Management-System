<template>
  <AdminLayout>
    <Head title="User Profile" />
    <PageBreadcrumb :page-title="currentPageTitle" />

    <div class="space-y-6 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 lg:p-6">
      <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Profile</h3>

      <div class="rounded-2xl border border-gray-200 p-5 dark:border-gray-800">
        <div class="flex items-center gap-4">
          <div class="flex h-14 w-14 items-center justify-center rounded-full bg-indigo-100 text-lg font-semibold text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300">
            {{ userInitials }}
          </div>
          <div>
            <p class="text-base font-semibold text-gray-800 dark:text-white/90">{{ userName }}</p>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ userEmail }}</p>
          </div>
        </div>
      </div>

      <div class="rounded-2xl border border-gray-200 p-5 dark:border-gray-800">
        <h4 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">Name va Email</h4>

        <Form v-slot="{ errors, processing }" v-bind="ProfileController.update.form()" class="space-y-4">
          <div>
            <Label for="name">Name</Label>
            <Input
              id="name"
              name="name"
              :default-value="userName"
              required
              autocomplete="name"
              class="mt-1"
            />
            <InputError class="mt-2" :message="errors.name" />
          </div>

          <div>
            <Label for="email">Email</Label>
            <Input
              id="email"
              name="email"
              type="email"
              :default-value="userEmail"
              required
              autocomplete="username"
              class="mt-1"
            />
            <InputError class="mt-2" :message="errors.email" />
          </div>

          <Button :disabled="processing">Saqlash</Button>
        </Form>
      </div>

      <div class="rounded-2xl border border-gray-200 p-5 dark:border-gray-800">
        <h4 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">Parolni yangilash</h4>

        <Form
          v-slot="{ errors, processing }"
          v-bind="SecurityController.update.form()"
          :options="{ preserveScroll: true }"
          reset-on-success
          :reset-on-error="['password', 'password_confirmation', 'current_password']"
          class="space-y-4"
        >
          <div>
            <Label for="current_password">Joriy parol</Label>
            <PasswordInput id="current_password" name="current_password" autocomplete="current-password" class="mt-1" />
            <InputError class="mt-2" :message="errors.current_password" />
          </div>

          <div>
            <Label for="password">Yangi parol</Label>
            <PasswordInput id="password" name="password" autocomplete="new-password" class="mt-1" />
            <InputError class="mt-2" :message="errors.password" />
          </div>

          <div>
            <Label for="password_confirmation">Yangi parolni tasdiqlash</Label>
            <PasswordInput id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="mt-1" />
            <InputError class="mt-2" :message="errors.password_confirmation" />
          </div>

          <Button :disabled="processing">Parolni saqlash</Button>
        </Form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { Form, Head, usePage } from '@inertiajs/vue3'
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController'
import SecurityController from '@/actions/App/Http/Controllers/Settings/SecurityController'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import InputError from '@/components/InputError.vue'
import PasswordInput from '@/components/PasswordInput.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'

defineOptions({ name: 'UserProfilePage' })

const currentPageTitle = ref('User Profile')
const page = usePage()

const userName = computed(() => page.props.auth?.user?.name || 'Foydalanuvchi')
const userEmail = computed(() => page.props.auth?.user?.email || '-')
const userInitials = computed(() => {
  const name = String(userName.value).trim()

  if (!name) {
    return 'U'
  }

  return name
    .split(/\s+/)
    .slice(0, 2)
    .map((part) => part.charAt(0).toUpperCase())
    .join('')
})
</script>
