<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

// Shadcn Components
import { Card, CardHeader, CardTitle, CardContent, CardDescription, CardFooter } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Plus, Trash2, Link as LinkIcon, ExternalLink, Calendar, Banknote } from 'lucide-vue-next';

const props = defineProps({
    contributions: {
        type: Array,
        required: true,
    },
    rooms: {
        type: Array,
        required: true,
    },
});

const sortedRooms = computed(() => {
    return [...props.rooms].sort((a, b) => {
        return a.room_number.localeCompare(b.room_number, undefined, { numeric: true, sensitivity: 'base' });
    });
});

const showingAddModal = ref(false);

const form = useForm({
    title: '',
    description: '',
    bank_name: '',
    account_number: '',
    account_name: '',
    min_amount: '',
    due_date: '',
    assignment_type: 'all',
    selected_rooms: [],
});

const submitAdd = () => {
    form.post(route('admin.contributions.store'), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
        },
    });
};

const closeModal = () => {
    showingAddModal.value = false;
    form.reset();
    form.clearErrors();
};

const copyLink = (contribution) => {
    const url = route('resident.contribution.show', contribution.id);
    navigator.clipboard.writeText(url);
    alert('Shareable link copied to clipboard!');
};

const deleteContribution = (id) => {
    if (confirm('Are you sure you want to delete this contribution? All associated payments will also be deleted.')) {
        useForm({}).delete(route('admin.contributions.destroy', id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Manage Contributions" />

    <AuthenticatedLayout>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between space-y-2 sm:space-y-0 mb-6">
            <h2 class="text-3xl font-bold tracking-tight">Contributions</h2>
            <Button @click="showingAddModal = true">
                <Plus class="mr-2 h-4 w-4" /> Create Contribution
            </Button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Empty State -->
            <Card v-if="contributions.length === 0" class="col-span-full py-10 flex flex-col items-center justify-center text-center">
                <Banknote class="h-12 w-12 text-muted-foreground mb-4 opacity-20" />
                <h3 class="text-lg font-semibold">No Contributions Yet</h3>
                <p class="text-muted-foreground text-sm max-w-sm mt-1">
                    You haven't created any contribution requests. Click the button above to create one and generate a shareable link.
                </p>
            </Card>

            <!-- Contribution Cards -->
            <Card v-for="contribution in contributions" :key="contribution.id" class="flex flex-col">
                <CardHeader class="pb-2">
                    <div class="flex justify-between items-start">
                        <CardTitle class="text-xl leading-tight">{{ contribution.title }}</CardTitle>
                        <Button variant="ghost" size="icon" @click="deleteContribution(contribution.id)" class="h-8 w-8 text-destructive opacity-50 hover:opacity-100 transition-opacity" title="Delete Contribution">
                            <Trash2 class="h-4 w-4" />
                        </Button>
                    </div>
                    <CardDescription class="line-clamp-2 min-h-[2.5rem]">{{ contribution.description || 'No description provided' }}</CardDescription>
                </CardHeader>
                <CardContent class="flex-grow pt-4">
                    <div class="space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-muted-foreground font-medium flex items-center"><Banknote class="mr-2 h-4 w-4" /> Minimum Amount</span>
                            <span class="font-bold text-lg">₦{{ Number(contribution.min_amount).toLocaleString() }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-muted-foreground font-medium flex items-center"><Calendar class="mr-2 h-4 w-4" /> Due Date</span>
                            <span class="font-medium">{{ contribution.due_date ? new Date(contribution.due_date).toLocaleDateString() : 'No Due Date' }}</span>
                        </div>
                        <div class="flex justify-between items-center border-t pt-3 mt-3">
                            <span class="text-muted-foreground font-medium">Assigned To</span>
                            <span class="capitalize bg-muted px-2 py-0.5 rounded text-xs font-semibold">{{ contribution.assignment_type }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-muted-foreground font-medium">Total Responses</span>
                            <span class="font-semibold">{{ contribution.payments_count }}</span>
                        </div>
                    </div>
                </CardContent>
                <CardFooter class="bg-muted/50 p-4 border-t flex flex-col sm:flex-row gap-2 sm:gap-0 justify-between items-stretch sm:items-center">
                    <Button variant="outline" size="sm" @click="copyLink(contribution)" class="w-full sm:w-auto text-primary hover:text-primary">
                        <LinkIcon class="mr-2 h-4 w-4" /> Copy Link
                    </Button>
                    <Button as-child size="sm" class="w-full sm:w-auto">
                        <Link :href="route('admin.payments.index', { contribution_id: contribution.id })">
                            View Payments <ExternalLink class="ml-2 h-4 w-4" />
                        </Link>
                    </Button>
                </CardFooter>
            </Card>
        </div>

        <!-- Create Contribution Modal -->
        <Dialog :open="showingAddModal" @update:open="val => !val && closeModal()">
            <DialogContent class="sm:max-w-[500px]">
                <form @submit.prevent="submitAdd">
                    <DialogHeader>
                        <DialogTitle>Create New Contribution</DialogTitle>
                        <DialogDescription>
                            Create a new bill or fund request and assign it to residents.
                        </DialogDescription>
                    </DialogHeader>
                    
                    <div class="grid gap-4 py-4 max-h-[60vh] overflow-y-auto pr-2">
                        <div class="space-y-2">
                            <Label for="title">Title *</Label>
                            <Input id="title" v-model="form.title" placeholder="e.g. November Security Fee" required />
                            <p v-if="form.errors.title" class="text-sm text-destructive">{{ form.errors.title }}</p>
                        </div>

                        <div class="space-y-2">
                            <Label for="description">Description (Optional)</Label>
                            <Textarea id="description" v-model="form.description" placeholder="Briefly describe what this contribution is for..." />
                            <p v-if="form.errors.description" class="text-sm text-destructive">{{ form.errors.description }}</p>
                        </div>

                        <div class="space-y-4 border rounded-md p-4 bg-muted/20">
                            <Label class="text-base font-semibold">Payment Details (Optional)</Label>
                            <p class="text-xs text-muted-foreground mb-2">These details will be displayed securely to residents when they log in to submit their payment reference.</p>
                            
                            <div class="space-y-2">
                                <Label for="bank_name">Bank Name</Label>
                                <Input id="bank_name" v-model="form.bank_name" placeholder="e.g. GTBank, FirstBank" />
                                <p v-if="form.errors.bank_name" class="text-sm text-destructive">{{ form.errors.bank_name }}</p>
                            </div>
                            
                            <div class="space-y-2">
                                <Label for="account_number">Account Number</Label>
                                <Input id="account_number" v-model="form.account_number" placeholder="e.g. 0123456789" />
                                <p v-if="form.errors.account_number" class="text-sm text-destructive">{{ form.errors.account_number }}</p>
                            </div>

                            <div class="space-y-2">
                                <Label for="account_name">Account Name</Label>
                                <Input id="account_name" v-model="form.account_name" placeholder="e.g. John Doe" />
                                <p v-if="form.errors.account_name" class="text-sm text-destructive">{{ form.errors.account_name }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                            <div class="space-y-2">
                                <Label for="min_amount">Minimum Amount (₦) *</Label>
                                <Input id="min_amount" type="number" step="0.01" v-model="form.min_amount" placeholder="0.00" required />
                                <p v-if="form.errors.min_amount" class="text-sm text-destructive">{{ form.errors.min_amount }}</p>
                            </div>
                            <div class="space-y-2">
                                <Label for="due_date">Due Date (Optional)</Label>
                                <Input id="due_date" type="date" v-model="form.due_date" />
                                <p v-if="form.errors.due_date" class="text-sm text-destructive">{{ form.errors.due_date }}</p>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="assignment_type">Assign To *</Label>
                            <Select v-model="form.assignment_type">
                                <SelectTrigger>
                                    <SelectValue placeholder="Select who should pay" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">All Rooms</SelectItem>
                                    <SelectItem value="rooms">Specific Rooms</SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.assignment_type" class="text-sm text-destructive">{{ form.errors.assignment_type }}</p>
                        </div>

                        <div v-if="form.assignment_type === 'rooms'" class="p-4 rounded-md border bg-muted/50 space-y-3">
                            <Label>Select Specific Rooms</Label>
                            <div v-if="rooms.length === 0" class="text-sm text-muted-foreground">
                                No rooms available yet. Please add residents first.
                            </div>
                            <div v-else class="grid grid-cols-3 sm:grid-cols-4 gap-3 max-h-40 overflow-y-auto">
                                <label v-for="room in sortedRooms" :key="room.id" class="flex items-center space-x-2 cursor-pointer">
                                    <input 
                                        type="checkbox" 
                                        :value="room.id" 
                                        v-model="form.selected_rooms" 
                                        class="rounded border-input text-primary focus:ring-primary shadow-sm"
                                    >
                                    <span class="text-sm font-medium">{{ room.room_number }}</span>
                                </label>
                            </div>
                            <p v-if="form.errors.selected_rooms" class="text-sm text-destructive">{{ form.errors.selected_rooms }}</p>
                        </div>
                    </div>

                    <DialogFooter class="pt-4">
                        <Button type="button" variant="outline" @click="closeModal">Cancel</Button>
                        <Button type="submit" :disabled="form.processing">Create Contribution</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </AuthenticatedLayout>
</template>
