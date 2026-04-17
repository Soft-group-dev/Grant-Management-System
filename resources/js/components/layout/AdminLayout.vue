<template>
  <ThemeProvider>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-950 xl:flex">
      <app-sidebar />
      <Backdrop />
      <div
        class="flex-1 bg-gray-50 dark:bg-gray-950 transition-all duration-300 ease-in-out"
        :class="[isExpanded || isHovered ? 'lg:ml-[290px]' : 'lg:ml-[90px]']"
      >
        <app-header />
        <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
          <slot></slot>
        </div>
      </div>
    </div>
  </ThemeProvider>
</template>

<script setup>
import AppSidebar from './AppSidebar.vue'
import AppHeader from './AppHeader.vue'
import ThemeProvider from './ThemeProvider.vue'
import { useSidebarProvider } from '@/composables/useSidebar'
import Backdrop from './Backdrop.vue'

// Admin template layout needs to provide sidebar context
// so child components can use useSidebar() safely.
const { isExpanded, isHovered } = useSidebarProvider()
</script>
