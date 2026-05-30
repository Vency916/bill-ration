<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

// Shadcn Components
import { Card, CardHeader, CardTitle, CardContent, CardDescription } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow, TableEmpty } from '@/components/ui/table';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Plus, Upload, Edit, Trash2, Users } from 'lucide-vue-next';

const props = defineProps({
    residents: {
        type: Array,
        required: true,
    },
});

const showingAddModal = ref(false);
const showingUploadModal = ref(false);
const showingEditModal = ref(false);
const editResidentId = ref(null);

const form = useForm({
    name: '',
    room_number: '',
    phone_number: '',
});

const editForm = useForm({
    name: '',
    room_number: '',
    phone_number: '',
});

const uploadForm = useForm({
    csv_file: null,
});

const submitAdd = () => {
    form.post(route('admin.residents.store'), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
        },
    });
};

const closeModal = () => {
    showingAddModal.value = false;
    showingUploadModal.value = false;
    showingEditModal.value = false;
    form.reset();
    form.clearErrors();
    uploadForm.reset();
    uploadForm.clearErrors();
    editForm.reset();
    editForm.clearErrors();
    editResidentId.value = null;
};

const submitUpload = () => {
    uploadForm.post(route('admin.residents.bulkUpload'), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
        },
    });
};

const openEditModal = (resident) => {
    editResidentId.value = resident.id;
    editForm.name = resident.name || '';
    editForm.room_number = resident.room.room_number;
    editForm.phone_number = resident.phone_number;
    showingEditModal.value = true;
};

const submitEdit = () => {
    editForm.put(route('admin.residents.update', editResidentId.value), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
        },
    });
};

const deleteResident = (id) => {
    if (confirm('Are you sure you want to delete this resident?')) {
        useForm({}).delete(route('admin.residents.destroy', id), {
            preserveScroll: true,
        });
    }
};

</script>

<template>
    <Head title="Manage Residents" />

    <AuthenticatedLayout>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between space-y-2 sm:space-y-0 mb-4">
            <h2 class="text-3xl font-bold tracking-tight">Manage Residents</h2>
            <div class="flex items-center space-x-2">
                <Button variant="outline" @click="showingUploadModal = true">
                    <Upload class="mr-2 h-4 w-4" /> Bulk Upload
                </Button>
                <Button @click="showingAddModal = true">
                    <Plus class="mr-2 h-4 w-4" /> Add Resident
                </Button>
            </div>
        </div>

        <Card>
            <CardHeader>
                <CardTitle>Resident Roster</CardTitle>
                <CardDescription>View and manage all residents and their room assignments.</CardDescription>
            </CardHeader>
            <CardContent>
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Room</TableHead>
                            <TableHead>Name</TableHead>
                            <TableHead>Phone</TableHead>
                            <TableHead class="text-right">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty v-if="residents.length === 0" colspan="4" class="py-10 text-center text-muted-foreground">
                            No residents found. Add one or upload a CSV/PDF.
                        </TableEmpty>
                        <TableRow v-for="resident in residents" :key="resident.id">
                            <TableCell class="font-medium">{{ resident.room.room_number }}</TableCell>
                            <TableCell>{{ resident.name || 'N/A' }}</TableCell>
                            <TableCell>{{ resident.phone_number }}</TableCell>
                            <TableCell class="text-right space-x-2">
                                <Button variant="ghost" size="icon" @click="openEditModal(resident)">
                                    <Edit class="h-4 w-4 text-blue-600" />
                                </Button>
                                <Button variant="ghost" size="icon" @click="deleteResident(resident.id)">
                                    <Trash2 class="h-4 w-4 text-red-600" />
                                </Button>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>

        <!-- Add Resident Modal -->
        <Dialog :open="showingAddModal" @update:open="val => !val && closeModal()">
            <DialogContent class="sm:max-w-[425px]">
                <form @submit.prevent="submitAdd">
                    <DialogHeader>
                        <DialogTitle>Add New Resident</DialogTitle>
                        <DialogDescription>
                            Create a new resident profile and assign them to a room.
                        </DialogDescription>
                    </DialogHeader>
                    <div class="grid gap-4 py-4">
                        <div class="space-y-2">
                            <Label for="room_number">Room Number (e.g. A1)</Label>
                            <Input id="room_number" v-model="form.room_number" placeholder="A1" required />
                            <p v-if="form.errors.room_number" class="text-sm text-destructive">{{ form.errors.room_number }}</p>
                        </div>
                        <div class="space-y-2">
                            <Label for="name">Name (Optional)</Label>
                            <Input id="name" v-model="form.name" />
                            <p v-if="form.errors.name" class="text-sm text-destructive">{{ form.errors.name }}</p>
                        </div>
                        <div class="space-y-2">
                            <Label for="phone_number">Phone Number</Label>
                            <Input id="phone_number" v-model="form.phone_number" required />
                            <p v-if="form.errors.phone_number" class="text-sm text-destructive">{{ form.errors.phone_number }}</p>
                        </div>
                    </div>
                    <DialogFooter>
                        <Button type="button" variant="outline" @click="closeModal">Cancel</Button>
                        <Button type="submit" :disabled="form.processing">Save Resident</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <!-- Bulk Upload Modal -->
        <Dialog :open="showingUploadModal" @update:open="val => !val && closeModal()">
            <DialogContent class="sm:max-w-[425px]">
                <form @submit.prevent="submitUpload">
                    <DialogHeader>
                        <DialogTitle>Bulk Upload Residents</DialogTitle>
                        <DialogDescription>
                            Upload a CSV, TXT, or PDF file to quickly add multiple residents.
                        </DialogDescription>
                    </DialogHeader>
                    <div class="grid gap-4 py-4">
                        <div class="space-y-2">
                            <Label for="csv_file">Upload File</Label>
                            <Input 
                                id="csv_file" 
                                type="file" 
                                accept=".csv,.txt,.pdf" 
                                @change="e => uploadForm.csv_file = e.target.files[0]" 
                                required 
                                class="cursor-pointer file:text-primary file:font-semibold" 
                            />
                            <p v-if="uploadForm.errors.csv_file" class="text-sm text-destructive">{{ uploadForm.errors.csv_file }}</p>
                        </div>
                        <div class="text-xs text-muted-foreground bg-muted p-3 rounded-md space-y-1">
                            <p><strong>PDF Format:</strong> The system will scan lines containing a room number (e.g. A1) and a 10-15 digit phone number.</p>
                            <p><strong>CSV Format:</strong> Ensure columns are ordered: Room, Name, Phone.</p>
                        </div>
                    </div>
                    <DialogFooter>
                        <Button type="button" variant="outline" @click="closeModal">Cancel</Button>
                        <Button type="submit" :disabled="uploadForm.processing">Upload</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <!-- Edit Resident Modal -->
        <Dialog :open="showingEditModal" @update:open="val => !val && closeModal()">
            <DialogContent class="sm:max-w-[425px]">
                <form @submit.prevent="submitEdit">
                    <DialogHeader>
                        <DialogTitle>Edit Resident</DialogTitle>
                        <DialogDescription>
                            Make changes to the resident's profile or room.
                        </DialogDescription>
                    </DialogHeader>
                    <div class="grid gap-4 py-4">
                        <div class="space-y-2">
                            <Label for="edit_room_number">Room Number (e.g. A1)</Label>
                            <Input id="edit_room_number" v-model="editForm.room_number" placeholder="A1" required />
                            <p v-if="editForm.errors.room_number" class="text-sm text-destructive">{{ editForm.errors.room_number }}</p>
                        </div>
                        <div class="space-y-2">
                            <Label for="edit_name">Name (Optional)</Label>
                            <Input id="edit_name" v-model="editForm.name" />
                            <p v-if="editForm.errors.name" class="text-sm text-destructive">{{ editForm.errors.name }}</p>
                        </div>
                        <div class="space-y-2">
                            <Label for="edit_phone_number">Phone Number</Label>
                            <Input id="edit_phone_number" v-model="editForm.phone_number" required />
                            <p v-if="editForm.errors.phone_number" class="text-sm text-destructive">{{ editForm.errors.phone_number }}</p>
                        </div>
                    </div>
                    <DialogFooter>
                        <Button type="button" variant="outline" @click="closeModal">Cancel</Button>
                        <Button type="submit" :disabled="editForm.processing">Save Changes</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

    </AuthenticatedLayout>
</template>
