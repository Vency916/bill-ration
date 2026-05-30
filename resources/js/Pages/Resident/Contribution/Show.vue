<script setup>
import { Head, useForm, usePage, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

// Shadcn Components
import { Card, CardHeader, CardTitle, CardContent, CardDescription, CardFooter } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Badge } from '@/components/ui/badge';
import { ShieldCheck, LogOut, ArrowRight, Wallet, Building2, Banknote, History, CheckCircle, Clock, CreditCard } from 'lucide-vue-next';

const props = defineProps({
    contribution: Object,
    isVerified: Boolean,
    resident: Object,
    pastPayments: Array,
});

const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success);

const verifyForm = useForm({
    room_number: '',
    phone_digits: '',
});

const submitVerify = () => {
    verifyForm.post(route('resident.contribution.verify', props.contribution.id), {
        preserveScroll: true,
    });
};

const payForm = useForm({
    amount: props.contribution.min_amount,
    transaction_reference: '',
});

const submitPayment = () => {
    payForm.post(route('resident.contribution.pay', props.contribution.id), {
        preserveScroll: true,
        onSuccess: () => {
            payForm.reset('transaction_reference');
        }
    });
};
</script>

<template>
    <Head :title="contribution.title" />

    <div class="min-h-screen bg-slate-50 dark:bg-zinc-950 flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        
        <!-- Elegant Background pattern -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>
        <div class="absolute left-0 right-0 top-0 -z-10 m-auto h-[310px] w-[310px] rounded-full bg-primary/20 opacity-20 blur-[100px]"></div>

        <div class="relative w-full max-w-md mx-auto z-10 transition-all duration-500 ease-in-out transform">
            <transition name="fade" mode="out-in">
                
                <!-- VERIFICATION VIEW -->
                <div v-if="!isVerified" key="verify">
                    <div class="text-center mb-8">
                        <div class="mx-auto h-16 w-16 bg-primary/10 rounded-full flex items-center justify-center mb-4 ring-1 ring-primary/20">
                            <Building2 class="h-8 w-8 text-primary" />
                        </div>
                        <h2 class="text-3xl font-bold tracking-tight text-foreground">{{ contribution.lodge.name }}</h2>
                        <p class="mt-2 text-sm text-muted-foreground">Secure resident verification portal</p>
                    </div>

                    <Card class="border-border/50 shadow-xl shadow-black/5 dark:shadow-black/20">
                        <CardHeader class="space-y-1 pb-4">
                            <CardTitle class="text-xl">Verify Identity</CardTitle>
                            <CardDescription>Enter your credentials to access the contribution details.</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <form @submit.prevent="submitVerify" class="space-y-4">
                                <div class="space-y-2">
                                    <Label for="room_number">Room Number</Label>
                                    <Input 
                                        id="room_number" 
                                        type="text" 
                                        v-model="verifyForm.room_number" 
                                        required
                                        placeholder="e.g. A1, B2"
                                        class="h-11"
                                    />
                                    <p class="text-[0.8rem] text-muted-foreground">Format: Block letter followed by number</p>
                                    <p v-if="verifyForm.errors.room_number" class="text-sm text-destructive">{{ verifyForm.errors.room_number }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="phone_digits">Last 4 digits of Phone</Label>
                                    <Input 
                                        id="phone_digits" 
                                        type="text" 
                                        maxlength="4"
                                        v-model="verifyForm.phone_digits" 
                                        required
                                        placeholder="••••"
                                        class="h-11 text-center tracking-[0.5em] text-lg font-medium"
                                    />
                                    <p v-if="verifyForm.errors.phone_digits" class="text-sm text-destructive">{{ verifyForm.errors.phone_digits }}</p>
                                </div>

                                <Button 
                                    type="submit" 
                                    class="w-full h-11 text-base mt-2" 
                                    :disabled="verifyForm.processing"
                                >
                                    <span v-if="verifyForm.processing">Verifying...</span>
                                    <span v-else class="flex items-center gap-2">Continue <ArrowRight class="w-4 h-4" /></span>
                                </Button>
                            </form>
                        </CardContent>
                    </Card>
                </div>

                <!-- CONTRIBUTION / PAYMENT VIEW -->
                <div v-else key="pay" class="w-full max-w-xl mx-auto">
                    
                    <div class="flex items-center justify-between mb-6 bg-white dark:bg-zinc-900 px-4 py-3 rounded-2xl shadow-sm border border-border/50">
                        <div class="flex items-center gap-2 text-sm font-medium text-emerald-600 dark:text-emerald-400">
                            <ShieldCheck class="w-5 h-5" />
                            <span>Room {{ resident.room.room_number }}</span>
                        </div>
                        <Link :href="route('resident.contribution.logout', contribution.id)" method="post" as="button" class="text-xs font-semibold text-muted-foreground hover:text-foreground flex items-center gap-1 transition-colors">
                            <LogOut class="w-3.5 h-3.5" /> Sign Out
                        </Link>
                    </div>

                    <Card class="border-border/50 shadow-xl shadow-black/5 dark:shadow-black/20 overflow-hidden">
                        
                        <div class="bg-primary/5 border-b border-border/50 px-6 py-6 text-center">
                            <Badge variant="outline" class="mb-2 bg-background">{{ contribution.lodge.name }}</Badge>
                            <h2 class="text-2xl font-bold tracking-tight text-foreground">{{ contribution.title }}</h2>
                            <p v-if="contribution.description" class="mt-2 text-sm text-muted-foreground max-w-sm mx-auto">{{ contribution.description }}</p>
                            
                            <div class="mt-4 inline-block bg-background rounded-2xl px-6 py-4 shadow-sm border border-border/50">
                                <p class="text-xs font-semibold text-muted-foreground uppercase tracking-wider mb-1">Amount Due</p>
                                <div class="text-4xl font-extrabold text-primary">
                                    ₦{{ Number(contribution.min_amount).toLocaleString() }}
                                </div>
                                <div v-if="contribution.due_date" class="mt-2 text-xs font-medium flex items-center justify-center gap-1.5 text-amber-600 dark:text-amber-500">
                                    <Clock class="w-3.5 h-3.5" /> Due {{ new Date(contribution.due_date).toLocaleDateString() }}
                                </div>
                            </div>
                        </div>

                        <CardContent class="p-6 space-y-8">
                            
                            <!-- Payment Details -->
                            <div class="space-y-3">
                                <div class="flex items-center gap-2 border-b pb-2">
                                    <CreditCard class="w-4 h-4 text-muted-foreground" />
                                    <h3 class="text-sm font-semibold text-foreground">Payment Instructions</h3>
                                </div>
                                
                                <div class="bg-muted/30 rounded-xl p-4 border border-border/50 space-y-3">
                                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center text-sm gap-1">
                                        <span class="text-muted-foreground">Bank</span>
                                        <span class="font-medium text-foreground">{{ contribution.bank_name || 'N/A' }}</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center text-sm gap-1">
                                        <span class="text-muted-foreground">Account No.</span>
                                        <span class="font-bold text-foreground text-base tracking-wide">{{ contribution.account_number || 'N/A' }}</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center text-sm gap-1">
                                        <span class="text-muted-foreground">Name</span>
                                        <span class="font-medium text-foreground">{{ contribution.account_name || 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>

                            <div v-if="flashSuccess" class="p-4 bg-emerald-500/10 border border-emerald-500/20 rounded-xl text-emerald-600 dark:text-emerald-400 text-sm font-medium flex items-start gap-3">
                                <CheckCircle class="w-5 h-5 shrink-0" />
                                <span>{{ flashSuccess }}</span>
                            </div>

                            <form @submit.prevent="submitPayment" class="space-y-5 bg-background rounded-xl">
                                <div class="space-y-2">
                                    <Label for="amount">Amount Paid (₦)</Label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-muted-foreground sm:text-sm">₦</span>
                                        </div>
                                        <Input 
                                            id="amount" 
                                            type="number" 
                                            step="0.01"
                                            v-model="payForm.amount" 
                                            required
                                            class="pl-8 h-11"
                                        />
                                    </div>
                                    <p v-if="payForm.errors.amount" class="text-sm text-destructive">{{ payForm.errors.amount }}</p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="transaction_reference">Transaction Reference</Label>
                                    <Input 
                                        id="transaction_reference" 
                                        type="text" 
                                        v-model="payForm.transaction_reference" 
                                        required
                                        placeholder="e.g. Trx123456 or Sender Name"
                                        class="h-11"
                                    />
                                    <p class="text-[0.8rem] text-muted-foreground">Enter the reference number from your bank receipt or the sender's name.</p>
                                    <p v-if="payForm.errors.transaction_reference" class="text-sm text-destructive">{{ payForm.errors.transaction_reference }}</p>
                                </div>

                                <Button 
                                    type="submit" 
                                    class="w-full h-11 text-base mt-2" 
                                    :disabled="payForm.processing"
                                >
                                    <span v-if="payForm.processing">Submitting...</span>
                                    <span v-else class="flex items-center gap-2"><Wallet class="w-4 h-4" /> Submit Reference</span>
                                </Button>
                            </form>

                            <!-- Past Payments -->
                            <div v-if="pastPayments.length > 0" class="pt-6 border-t border-border/50">
                                <div class="flex items-center gap-2 mb-4">
                                    <History class="w-4 h-4 text-muted-foreground" />
                                    <h4 class="text-sm font-semibold text-foreground">Your Submissions</h4>
                                </div>
                                <ul class="space-y-3">
                                    <li v-for="payment in pastPayments" :key="payment.id" class="flex justify-between items-center p-3.5 bg-muted/30 border border-border/50 rounded-xl hover:bg-muted/50 transition-colors gap-3">
                                        <div class="min-w-0 flex-1">
                                            <div class="font-bold text-foreground truncate">₦{{ Number(payment.amount).toLocaleString() }}</div>
                                            <div class="text-xs text-muted-foreground mt-0.5 truncate">{{ payment.transaction_reference }}</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <Badge v-if="payment.status === 'paid'" class="bg-emerald-500/10 text-emerald-500 hover:bg-emerald-500/20 shadow-none border-none">
                                                Verified
                                            </Badge>
                                            <Badge v-else class="bg-amber-500/10 text-amber-500 hover:bg-amber-500/20 shadow-none border-none">
                                                Pending
                                            </Badge>
                                        </div>
                                    </li>
                                </ul>
                            </div>

                        </CardContent>
                    </Card>
                </div>
            </transition>
        </div>
    </div>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.4s ease, transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}
.fade-enter-from {
  opacity: 0;
  transform: translateY(15px) scale(0.98);
}
.fade-leave-to {
  opacity: 0;
  transform: translateY(-15px) scale(0.98);
}
</style>
