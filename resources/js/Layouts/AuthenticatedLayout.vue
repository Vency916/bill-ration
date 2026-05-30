<script setup>
import { ref, watch, onMounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuLabel,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { LayoutDashboard, Users, Receipt, CreditCard, LogOut, User, Menu, X, Landmark, Sun, Moon } from 'lucide-vue-next';

const page = usePage();
const mobileMenuOpen = ref(false);

// Dark Mode Logic
const getInitialTheme = () => {
    if (typeof window !== 'undefined' && window.localStorage) {
        const storedPref = window.localStorage.getItem('theme');
        if (storedPref === 'dark') {
            return true;
        }
        if (storedPref === 'light') {
            return false;
        }
        return window.matchMedia('(prefers-color-scheme: dark)').matches;
    }
    return false;
};

const isDark = ref(getInitialTheme());

watch(isDark, (val) => {
    if (typeof document !== 'undefined') {
        if (val) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
    }
}, { immediate: true });

const toggleTheme = () => {
    isDark.value = !isDark.value;
};
</script>

<template>
  <div class="flex min-h-screen w-full flex-col bg-muted/40 md:flex-row">
    <!-- Desktop Sidebar -->
    <aside class="hidden w-64 flex-col border-r bg-background md:flex">
      <div class="flex h-16 items-center border-b px-6">
        <Link :href="route('admin.dashboard')" class="flex items-center gap-2 font-semibold">
          <Landmark class="h-6 w-6 text-primary" />
          <span class="text-lg">Lodge Admin</span>
        </Link>
      </div>
      <nav class="flex-1 space-y-2 px-4 py-6 text-sm font-medium">
        <Link :href="route('admin.dashboard')" class="flex items-center gap-3 rounded-lg px-3 py-2 transition-all hover:text-primary" :class="route().current('admin.dashboard') ? 'bg-muted text-primary' : 'text-muted-foreground'">
          <LayoutDashboard class="h-4 w-4" />
          Dashboard
        </Link>
        <Link :href="route('admin.residents.index')" class="flex items-center gap-3 rounded-lg px-3 py-2 transition-all hover:text-primary" :class="route().current('admin.residents.index') ? 'bg-muted text-primary' : 'text-muted-foreground'">
          <Users class="h-4 w-4" />
          Residents
        </Link>
        <Link :href="route('admin.contributions.index')" class="flex items-center gap-3 rounded-lg px-3 py-2 transition-all hover:text-primary" :class="route().current('admin.contributions.index') ? 'bg-muted text-primary' : 'text-muted-foreground'">
          <Receipt class="h-4 w-4" />
          Contributions
        </Link>
        <Link :href="route('admin.payments.index')" class="flex items-center gap-3 rounded-lg px-3 py-2 transition-all hover:text-primary" :class="route().current('admin.payments.index') ? 'bg-muted text-primary' : 'text-muted-foreground'">
          <CreditCard class="h-4 w-4" />
          Payments
        </Link>
      </nav>
      <div class="border-t p-4 flex items-center justify-between">
        <DropdownMenu>
          <DropdownMenuTrigger as-child>
            <Button variant="ghost" class="w-[80%] justify-start gap-3">
              <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-primary-foreground">
                <User class="h-4 w-4" />
              </div>
              <div class="flex flex-col items-start text-left truncate">
                <span class="text-sm font-medium leading-none truncate">{{ $page.props.auth.user.name }}</span>
              </div>
            </Button>
          </DropdownMenuTrigger>
          <DropdownMenuContent align="end" class="w-56">
            <DropdownMenuLabel class="text-xs text-muted-foreground">{{ $page.props.auth.user.email }}</DropdownMenuLabel>
            <DropdownMenuItem as-child>
              <Link :href="route('profile.edit')" class="w-full cursor-pointer flex items-center">
                <User class="mr-2 h-4 w-4" /> Profile
              </Link>
            </DropdownMenuItem>
            <DropdownMenuSeparator />
            <DropdownMenuItem as-child>
              <Link :href="route('logout')" method="post" as="button" class="w-full cursor-pointer flex items-center text-red-600">
                <LogOut class="mr-2 h-4 w-4" /> Log out
              </Link>
            </DropdownMenuItem>
          </DropdownMenuContent>
        </DropdownMenu>

        <Button variant="ghost" size="icon" @click="toggleTheme" class="h-10 w-10 shrink-0 rounded-full">
            <Sun v-if="isDark" class="h-5 w-5" />
            <Moon v-else class="h-5 w-5" />
        </Button>
      </div>
    </aside>

    <!-- Mobile Topbar & Main Content -->
    <div class="flex flex-1 flex-col sm:gap-4 sm:py-4">
      <header class="sticky top-0 z-30 flex h-14 items-center gap-4 border-b bg-background px-4 sm:static sm:h-auto sm:border-0 sm:bg-transparent sm:px-6 md:hidden justify-between w-full">
        <div class="flex items-center gap-4">
            <Button variant="outline" size="icon" class="sm:hidden" @click="mobileMenuOpen = true">
            <Menu class="h-5 w-5" />
            <span class="sr-only">Toggle Menu</span>
            </Button>
            <Link :href="route('admin.dashboard')" class="flex items-center gap-2 font-semibold md:hidden">
            <Landmark class="h-5 w-5 text-primary" />
            <span>Lodge Admin</span>
            </Link>
        </div>
        <Button variant="ghost" size="icon" @click="toggleTheme" class="h-9 w-9 shrink-0 rounded-full md:hidden">
            <Sun v-if="isDark" class="h-5 w-5" />
            <Moon v-else class="h-5 w-5" />
        </Button>
      </header>

      <!-- Mobile Sidebar Overlay -->
      <div v-if="mobileMenuOpen" class="fixed inset-0 z-50 bg-background/80 backdrop-blur-sm md:hidden" @click="mobileMenuOpen = false"></div>
      <aside v-if="mobileMenuOpen" class="fixed inset-y-0 left-0 z-50 w-64 border-r bg-background shadow-lg transition-transform md:hidden">
        <div class="flex h-14 items-center justify-between border-b px-4">
          <Link :href="route('admin.dashboard')" class="flex items-center gap-2 font-semibold">
            <Landmark class="h-5 w-5 text-primary" />
            <span>Lodge Admin</span>
          </Link>
          <Button variant="ghost" size="icon" @click="mobileMenuOpen = false">
            <X class="h-5 w-5" />
          </Button>
        </div>
        <nav class="grid gap-2 p-4 text-sm font-medium">
          <Link :href="route('admin.dashboard')" class="flex items-center gap-3 rounded-lg px-3 py-2" :class="route().current('admin.dashboard') ? 'bg-muted text-primary' : 'text-muted-foreground'" @click="mobileMenuOpen = false">
            <LayoutDashboard class="h-5 w-5" />
            Dashboard
          </Link>
          <Link :href="route('admin.residents.index')" class="flex items-center gap-3 rounded-lg px-3 py-2" :class="route().current('admin.residents.index') ? 'bg-muted text-primary' : 'text-muted-foreground'" @click="mobileMenuOpen = false">
            <Users class="h-5 w-5" />
            Residents
          </Link>
          <Link :href="route('admin.contributions.index')" class="flex items-center gap-3 rounded-lg px-3 py-2" :class="route().current('admin.contributions.index') ? 'bg-muted text-primary' : 'text-muted-foreground'" @click="mobileMenuOpen = false">
            <Receipt class="h-5 w-5" />
            Contributions
          </Link>
          <Link :href="route('admin.payments.index')" class="flex items-center gap-3 rounded-lg px-3 py-2" :class="route().current('admin.payments.index') ? 'bg-muted text-primary' : 'text-muted-foreground'" @click="mobileMenuOpen = false">
            <CreditCard class="h-5 w-5" />
            Payments
          </Link>
        </nav>
        <div class="absolute bottom-0 w-full border-t p-4 flex flex-col gap-2">
          <div class="flex items-center justify-between mb-2 px-2 text-sm text-muted-foreground">
            <span>Theme</span>
            <Button variant="outline" size="sm" @click="toggleTheme" class="h-8 rounded-full">
                <Sun v-if="isDark" class="h-4 w-4 mr-2" />
                <Moon v-else class="h-4 w-4 mr-2" />
                {{ isDark ? 'Light' : 'Dark' }}
            </Button>
          </div>
          <Link :href="route('logout')" method="post" as="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-red-600 hover:bg-muted" @click="mobileMenuOpen = false">
            <LogOut class="h-5 w-5" />
            Log out
          </Link>
        </div>
      </aside>

      <!-- Page Content -->
      <main class="flex-1 p-4 sm:px-6 sm:py-0 md:gap-8">
        <slot />
      </main>
    </div>
  </div>
</template>
