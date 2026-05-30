<script setup>
import { Link } from '@inertiajs/vue3';
import { Landmark } from 'lucide-vue-next';
</script>

<template>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-50 dark:bg-zinc-950 relative overflow-hidden">
        
        <!-- Elegant Background pattern -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>
        <div class="absolute left-0 right-0 top-0 -z-10 m-auto h-[310px] w-[310px] rounded-full bg-primary/20 opacity-20 blur-[100px]"></div>

        <div class="relative z-10 mb-8 mt-12 sm:mt-0">
            <Link href="/" class="flex flex-col items-center gap-3 group">
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-primary text-primary-foreground shadow-xl transition-transform duration-300 group-hover:scale-105">
                    <Landmark class="h-8 w-8" />
                </div>
                <span class="text-2xl font-bold tracking-tight text-foreground">Lodge Admin</span>
            </Link>
        </div>

        <div class="relative z-10 w-full sm:max-w-md px-4 sm:px-0">
            <slot />
        </div>
    </div>
</template>
