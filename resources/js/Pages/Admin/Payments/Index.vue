<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

// Shadcn Components
import { Card, CardHeader, CardTitle, CardContent, CardDescription } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow, TableEmpty } from '@/components/ui/table';
import { Badge } from '@/components/ui/badge';
import { ArrowLeft, CheckCircle2 } from 'lucide-vue-next';

const props = defineProps({
    payments: {
        type: Array,
        required: true,
    },
});

const totalContributed = computed(() => {
    return props.payments
        .filter(payment => payment.status === 'paid')
        .reduce((sum, payment) => sum + Number(payment.amount), 0);
});

const verifyPayment = (id) => {
    if (confirm('Are you sure you want to verify this payment?')) {
        useForm({}).post(route('admin.payments.verify', id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Verify Payments" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="icon" as-child>
                        <Link :href="route('admin.contributions.index')">
                            <ArrowLeft class="w-4 h-4" />
                        </Link>
                    </Button>
                    <h2 class="font-semibold text-xl leading-tight">Verify Payments</h2>
                </div>
            </div>
        </template>

        <div class="py-12 space-y-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                
                <!-- Summary Card -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <Card class="bg-primary text-primary-foreground border-primary-foreground/20">
                        <CardHeader class="pb-2">
                            <CardTitle class="text-lg font-medium text-primary-foreground/80">Total Verified Contributions</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div class="text-4xl font-bold">₦{{ totalContributed.toLocaleString() }}</div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Payments Table -->
                <Card>
                    <CardHeader>
                        <CardTitle>Submitted Payments</CardTitle>
                        <CardDescription>Review and verify payment references submitted by residents.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="rounded-md border">
                            <Table>
                                <TableHeader>
                                    <TableRow>
                                        <TableHead>Contribution</TableHead>
                                        <TableHead>Room / Resident</TableHead>
                                        <TableHead>Amount</TableHead>
                                        <TableHead>Status</TableHead>
                                        <TableHead>Reference</TableHead>
                                        <TableHead class="text-right">Action</TableHead>
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    <TableEmpty v-if="payments.length === 0" colspan="6">
                                        No payment records found.
                                    </TableEmpty>
                                    <TableRow v-for="payment in payments" :key="payment.id">
                                        <TableCell class="font-medium">
                                            {{ payment.contribution.title }}
                                        </TableCell>
                                        <TableCell>
                                            <div class="font-medium">Room {{ payment.room.room_number }}</div>
                                            <div class="text-xs text-muted-foreground">{{ payment.resident ? payment.resident.name : 'Unknown' }}</div>
                                        </TableCell>
                                        <TableCell>
                                            ₦{{ Number(payment.amount).toLocaleString() }}
                                        </TableCell>
                                        <TableCell>
                                            <Badge v-if="payment.status === 'paid'" class="bg-emerald-500/10 text-emerald-500 hover:bg-emerald-500/20" variant="outline">
                                                Verified
                                            </Badge>
                                            <Badge v-else-if="payment.status === 'pending_verification'" class="bg-amber-500/10 text-amber-500 hover:bg-amber-500/20" variant="outline">
                                                Pending Verification
                                            </Badge>
                                            <Badge v-else variant="outline">{{ payment.status }}</Badge>
                                        </TableCell>
                                        <TableCell>
                                            {{ payment.transaction_reference || 'N/A' }}
                                        </TableCell>
                                        <TableCell class="text-right">
                                            <Button v-if="payment.status === 'pending_verification'" size="sm" @click="verifyPayment(payment.id)">
                                                <CheckCircle2 class="w-4 h-4 mr-1" /> Verify
                                            </Button>
                                            <span v-else class="text-xs text-muted-foreground">No Action</span>
                                        </TableCell>
                                    </TableRow>
                                </TableBody>
                            </Table>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
