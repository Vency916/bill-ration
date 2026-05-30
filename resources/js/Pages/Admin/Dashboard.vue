<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Card, CardHeader, CardTitle, CardContent, CardDescription } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Users, Home, Activity, CheckCircle, ArrowRight, Wallet, Receipt, ChevronRight } from 'lucide-vue-next';

defineProps({
    stats: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="Admin Dashboard" />

    <AuthenticatedLayout>
        <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h2 class="text-3xl font-extrabold tracking-tight text-foreground">
                    Welcome back, {{ $page.props.auth.user.name }}! 👋
                </h2>
                <p class="text-muted-foreground mt-1 text-lg">
                    Here's an overview of what's happening at <span class="font-semibold text-primary">{{ $page.props.auth.user.lodge_name }}</span> today.
                </p>
            </div>
            
            <Button as-child v-if="stats.pending_verifications > 0" class="bg-amber-500 hover:bg-amber-600 text-white shadow-md shadow-amber-500/20 w-full md:w-auto">
                <Link :href="route('admin.payments.index')">
                    <CheckCircle class="mr-2 h-4 w-4" />
                    Review {{ stats.pending_verifications }} pending {{ stats.pending_verifications === 1 ? 'payment' : 'payments' }}
                </Link>
            </Button>
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-2 gap-4 md:gap-6 lg:grid-cols-4 mb-8">
            <Card class="border-border/50 shadow-sm transition-all hover:shadow-md hover:-translate-y-1">
                <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                    <CardTitle class="text-xs sm:text-sm font-medium text-muted-foreground truncate">Total Rooms</CardTitle>
                    <div class="h-8 w-8 rounded-full bg-blue-500/10 flex items-center justify-center">
                        <Home class="h-4 w-4 text-blue-600 dark:text-blue-400" />
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="text-3xl font-bold text-foreground">{{ stats.total_rooms }}</div>
                    <p class="text-xs text-muted-foreground mt-1">Registered in the system</p>
                </CardContent>
            </Card>
            
            <Card class="border-border/50 shadow-sm transition-all hover:shadow-md hover:-translate-y-1">
                <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                    <CardTitle class="text-xs sm:text-sm font-medium text-muted-foreground truncate">Total Residents</CardTitle>
                    <div class="h-8 w-8 rounded-full bg-emerald-500/10 flex items-center justify-center">
                        <Users class="h-4 w-4 text-emerald-600 dark:text-emerald-400" />
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="text-3xl font-bold text-foreground">{{ stats.total_residents }}</div>
                    <p class="text-xs text-muted-foreground mt-1">Occupying available rooms</p>
                </CardContent>
            </Card>

            <Card class="border-border/50 shadow-sm transition-all hover:shadow-md hover:-translate-y-1">
                <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                    <CardTitle class="text-xs sm:text-sm font-medium text-muted-foreground truncate">Active Contributions</CardTitle>
                    <div class="h-8 w-8 rounded-full bg-purple-500/10 flex items-center justify-center">
                        <Activity class="h-4 w-4 text-purple-600 dark:text-purple-400" />
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="text-3xl font-bold text-foreground">{{ stats.active_contributions }}</div>
                    <p class="text-xs text-muted-foreground mt-1">Ongoing collections</p>
                </CardContent>
            </Card>

            <Card :class="[
                'transition-all hover:shadow-md hover:-translate-y-1',
                stats.pending_verifications > 0 
                    ? 'border-amber-500/50 shadow-sm shadow-amber-500/10 bg-amber-50/30 dark:bg-amber-950/20' 
                    : 'border-border/50 shadow-sm'
            ]">
                <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                    <CardTitle class="text-xs sm:text-sm font-medium text-muted-foreground truncate">Pending Verifications</CardTitle>
                    <div :class="[
                        'h-8 w-8 rounded-full flex items-center justify-center',
                        stats.pending_verifications > 0 ? 'bg-amber-500/20' : 'bg-gray-500/10'
                    ]">
                        <CheckCircle :class="[
                            'h-4 w-4',
                            stats.pending_verifications > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-gray-500'
                        ]" />
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="text-3xl font-bold text-foreground">{{ stats.pending_verifications }}</div>
                    <p class="text-xs mt-1" :class="stats.pending_verifications > 0 ? 'text-amber-600 dark:text-amber-400 font-medium' : 'text-muted-foreground'">
                        {{ stats.pending_verifications > 0 ? 'Action required' : 'All caught up!' }}
                    </p>
                </CardContent>
            </Card>
        </div>

        <!-- Quick Actions & Tasks -->
        <div class="grid gap-6 md:grid-cols-2">
            <Card class="border-border/50 shadow-sm">
                <CardHeader>
                    <CardTitle>Management Hub</CardTitle>
                    <CardDescription>Quick links to essential lodge management tasks.</CardDescription>
                </CardHeader>
                <CardContent class="grid gap-4">
                    <Link :href="route('admin.residents.index')" class="flex items-center justify-between p-4 rounded-xl border border-border/50 bg-muted/20 hover:bg-muted/50 transition-colors group">
                        <div class="flex items-center gap-4">
                            <div class="h-10 w-10 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                                <Users class="h-5 w-5 text-emerald-600 dark:text-emerald-400" />
                            </div>
                            <div>
                                <h4 class="font-semibold text-foreground">Manage Residents</h4>
                                <p class="text-sm text-muted-foreground">Add new occupants or update room numbers.</p>
                            </div>
                        </div>
                        <ChevronRight class="h-5 w-5 text-muted-foreground group-hover:text-foreground transition-colors" />
                    </Link>

                    <Link :href="route('admin.contributions.index')" class="flex items-center justify-between p-4 rounded-xl border border-border/50 bg-muted/20 hover:bg-muted/50 transition-colors group">
                        <div class="flex items-center gap-4">
                            <div class="h-10 w-10 rounded-lg bg-purple-500/10 flex items-center justify-center">
                                <Wallet class="h-5 w-5 text-purple-600 dark:text-purple-400" />
                            </div>
                            <div>
                                <h4 class="font-semibold text-foreground">Contributions</h4>
                                <p class="text-sm text-muted-foreground">Create new bills or view collection progress.</p>
                            </div>
                        </div>
                        <ChevronRight class="h-5 w-5 text-muted-foreground group-hover:text-foreground transition-colors" />
                    </Link>
                </CardContent>
            </Card>

            <Card class="border-border/50 shadow-sm">
                <CardHeader>
                    <CardTitle>Recent Activity Focus</CardTitle>
                    <CardDescription>Areas requiring your immediate attention.</CardDescription>
                </CardHeader>
                <CardContent>
                    <div v-if="stats.pending_verifications > 0" class="flex flex-col items-center justify-center text-center p-6 border border-amber-200 dark:border-amber-900/50 bg-amber-50 dark:bg-amber-950/20 rounded-xl space-y-4">
                        <div class="h-12 w-12 rounded-full bg-amber-100 dark:bg-amber-900/50 flex items-center justify-center">
                            <Receipt class="h-6 w-6 text-amber-600 dark:text-amber-400" />
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-amber-800 dark:text-amber-300">Payments Awaiting Review</h3>
                            <p class="text-amber-600 dark:text-amber-400/80 mt-1 max-w-sm mx-auto">You have {{ stats.pending_verifications }} unverified {{ stats.pending_verifications === 1 ? 'payment' : 'payments' }} submitted by residents. Please review them.</p>
                        </div>
                        <Button as-child class="bg-amber-500 hover:bg-amber-600 text-white shadow-sm mt-2">
                            <Link :href="route('admin.payments.index')">Verify Now</Link>
                        </Button>
                    </div>
                    
                    <div v-else class="flex flex-col items-center justify-center text-center p-8 border border-emerald-100 dark:border-emerald-900/30 bg-emerald-50/50 dark:bg-emerald-950/10 rounded-xl h-full space-y-3">
                        <div class="h-16 w-16 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center mb-2">
                            <CheckCircle class="h-8 w-8 text-emerald-500 dark:text-emerald-400" />
                        </div>
                        <h3 class="font-bold text-xl text-emerald-800 dark:text-emerald-400">All clear!</h3>
                        <p class="text-emerald-600 dark:text-emerald-500/80 max-w-[250px]">All submitted payments have been verified. Excellent work!</p>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>
