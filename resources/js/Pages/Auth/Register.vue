<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Card, CardHeader, CardTitle, CardDescription, CardContent, CardFooter } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';
import { UserPlus } from 'lucide-vue-next';

const form = useForm({
    lodge_name: '',
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Admin Register" />

        <Card class="border-border/50 shadow-xl shadow-black/5 dark:shadow-black/20 w-full backdrop-blur-sm bg-background/95">
            <CardHeader class="space-y-2 pb-6 text-center">
                <CardTitle class="text-2xl font-bold tracking-tight">Create an Account</CardTitle>
                <CardDescription>Register your lodge to start managing contributions and residents.</CardDescription>
            </CardHeader>
            <CardContent>
                <form @submit.prevent="submit" class="space-y-5">
                    
                    <div class="space-y-2">
                        <Label for="lodge_name">Lodge / Apartment Name</Label>
                        <Input
                            id="lodge_name"
                            type="text"
                            v-model="form.lodge_name"
                            required
                            autofocus
                            autocomplete="organization"
                            class="h-11"
                            placeholder="e.g. Sunrise Apartments"
                        />
                        <p v-if="form.errors.lodge_name" class="text-sm text-destructive">{{ form.errors.lodge_name }}</p>
                    </div>

                    <div class="space-y-2">
                        <Label for="name">Your Name (Admin)</Label>
                        <Input
                            id="name"
                            type="text"
                            v-model="form.name"
                            required
                            autocomplete="name"
                            class="h-11"
                            placeholder="John Doe"
                        />
                        <p v-if="form.errors.name" class="text-sm text-destructive">{{ form.errors.name }}</p>
                    </div>

                    <div class="space-y-2">
                        <Label for="email">Email Address</Label>
                        <Input
                            id="email"
                            type="email"
                            v-model="form.email"
                            required
                            autocomplete="username"
                            class="h-11"
                            placeholder="admin@example.com"
                        />
                        <p v-if="form.errors.email" class="text-sm text-destructive">{{ form.errors.email }}</p>
                    </div>

                    <div class="space-y-2">
                        <Label for="password">Password</Label>
                        <Input
                            id="password"
                            type="password"
                            v-model="form.password"
                            required
                            autocomplete="new-password"
                            class="h-11"
                            placeholder="••••••••"
                        />
                        <p v-if="form.errors.password" class="text-sm text-destructive">{{ form.errors.password }}</p>
                    </div>

                    <div class="space-y-2">
                        <Label for="password_confirmation">Confirm Password</Label>
                        <Input
                            id="password_confirmation"
                            type="password"
                            v-model="form.password_confirmation"
                            required
                            autocomplete="new-password"
                            class="h-11"
                            placeholder="••••••••"
                        />
                        <p v-if="form.errors.password_confirmation" class="text-sm text-destructive">{{ form.errors.password_confirmation }}</p>
                    </div>

                    <Button 
                        type="submit" 
                        class="w-full h-11 text-base mt-2" 
                        :disabled="form.processing"
                    >
                        <span v-if="form.processing">Creating account...</span>
                        <span v-else class="flex items-center gap-2"><UserPlus class="w-4 h-4" /> Register</span>
                    </Button>
                </form>
            </CardContent>
            <CardFooter class="flex justify-center border-t border-border/50 pt-6 pb-6">
                <p class="text-sm text-muted-foreground">
                    Already registered?
                    <Link :href="route('login')" class="font-medium text-primary hover:underline">
                        Sign in instead
                    </Link>
                </p>
            </CardFooter>
        </Card>
    </GuestLayout>
</template>
