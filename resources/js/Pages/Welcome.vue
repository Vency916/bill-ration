<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Landmark, ArrowRight, ShieldCheck, UserCheck, BarChart3, Receipt } from 'lucide-vue-next';
import { Button } from '@/components/ui/button';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
});
</script>

<template>
    <Head title="Lodge Admin - Smart Contribution Management" />

    <div class="min-h-screen bg-slate-50 dark:bg-zinc-950 font-sans selection:bg-primary/20">
        
        <!-- Background Elements -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px] pointer-events-none z-0"></div>
        <div class="absolute left-1/2 top-0 -z-10 -translate-x-1/2 mt-[-100px] h-[400px] w-[800px] rounded-full bg-primary/20 opacity-30 blur-[120px]"></div>

        <div class="relative z-10 flex flex-col min-h-screen">
            
            <!-- Navbar -->
            <header class="container mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between py-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 sm:h-12 sm:w-12 items-center justify-center rounded-xl bg-primary text-primary-foreground shadow-lg">
                        <Landmark class="h-6 w-6" />
                    </div>
                    <span class="text-xl sm:text-2xl font-bold tracking-tight text-foreground">Lodge Admin</span>
                </div>
                
                <div v-if="canLogin" class="flex items-center gap-3 sm:gap-4">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('admin.dashboard')"
                        class="text-sm font-semibold text-foreground hover:text-primary transition-colors"
                    >
                        Dashboard
                    </Link>

                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="text-sm font-semibold text-foreground hover:text-primary transition-colors hidden sm:block"
                        >
                            Log in
                        </Link>

                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                        >
                            <Button class="rounded-full px-6 shadow-md transition-transform hover:scale-105">
                                Register Lodge
                            </Button>
                        </Link>
                    </template>
                </div>
            </header>

            <!-- Hero Section -->
            <main class="flex-grow flex flex-col justify-center items-center text-center px-4 sm:px-6 lg:px-8 py-20 sm:py-32">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 text-primary text-sm font-semibold mb-8 animate-fade-in-up">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
                    </span>
                    The Modern Way to Manage Lodges
                </div>
                
                <h1 class="text-5xl sm:text-7xl font-extrabold tracking-tight text-foreground max-w-4xl leading-[1.1] mb-6 animate-fade-in-up" style="animation-delay: 100ms;">
                    Simplify your lodge <br class="hidden sm:block" />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-indigo-600">contributions.</span>
                </h1>
                
                <p class="mt-4 text-lg sm:text-xl text-muted-foreground max-w-2xl mx-auto mb-10 leading-relaxed animate-fade-in-up" style="animation-delay: 200ms;">
                    Effortlessly track payments, manage residents, and verify transactions without the headache. Built for lodge executives and landlords who want a seamless digital experience.
                </p>
                
                <div class="flex flex-col sm:flex-row items-center gap-4 animate-fade-in-up" style="animation-delay: 300ms;">
                    <Link :href="route('register')">
                        <Button size="lg" class="h-14 px-8 text-lg rounded-full shadow-xl transition-transform hover:scale-105 w-full sm:w-auto">
                            Get Started Now <ArrowRight class="ml-2 h-5 w-5" />
                        </Button>
                    </Link>
                    <Link :href="route('login')">
                        <Button variant="outline" size="lg" class="h-14 px-8 text-lg rounded-full bg-background/50 backdrop-blur-sm border-border/50 shadow-sm transition-transform hover:scale-105 w-full sm:w-auto mt-4 sm:mt-0">
                            Admin Login
                        </Button>
                    </Link>
                </div>
            </main>

            <!-- Features Section -->
            <section class="bg-white/50 dark:bg-zinc-900/50 backdrop-blur-md border-t border-border/50 py-24 px-4 sm:px-6 lg:px-8">
                <div class="max-w-7xl mx-auto">
                    <div class="text-center mb-16">
                        <h2 class="text-3xl font-bold text-foreground sm:text-4xl">Everything you need to manage funds</h2>
                        <p class="mt-4 text-lg text-muted-foreground max-w-2xl mx-auto">Stop using spreadsheets and paper receipts. Bring your lodge into the digital age.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="bg-background rounded-2xl p-8 shadow-sm border border-border/50 transition-all hover:shadow-md hover:-translate-y-1">
                            <div class="h-12 w-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center mb-6">
                                <ShieldCheck class="h-6 w-6" />
                            </div>
                            <h3 class="text-xl font-semibold text-foreground mb-3">Frictionless Access</h3>
                            <p class="text-muted-foreground leading-relaxed">Residents don't need to create accounts or remember passwords. They log in securely using just their room number and phone digits.</p>
                        </div>

                        <div class="bg-background rounded-2xl p-8 shadow-sm border border-border/50 transition-all hover:shadow-md hover:-translate-y-1">
                            <div class="h-12 w-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center mb-6">
                                <Receipt class="h-6 w-6" />
                            </div>
                            <h3 class="text-xl font-semibold text-foreground mb-3">Easy Proof Submission</h3>
                            <p class="text-muted-foreground leading-relaxed">Occupants can easily submit their payment proofs and transaction references directly through their personalized portal.</p>
                        </div>

                        <div class="bg-background rounded-2xl p-8 shadow-sm border border-border/50 transition-all hover:shadow-md hover:-translate-y-1">
                            <div class="h-12 w-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center mb-6">
                                <BarChart3 class="h-6 w-6" />
                            </div>
                            <h3 class="text-xl font-semibold text-foreground mb-3">Clear Dashboards</h3>
                            <p class="text-muted-foreground leading-relaxed">Admins get a birds-eye view of all contributions. See exactly who has paid, who is pending, and easily verify transactions with one click.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="border-t border-border/50 py-8 text-center bg-background/80 backdrop-blur-md">
                <p class="text-sm text-muted-foreground">
                    &copy; {{ new Date().getFullYear() }} Lodge Admin. All rights reserved.
                </p>
            </footer>

        </div>
    </div>
</template>

<style scoped>
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in-up {
  opacity: 0;
  animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
</style>
