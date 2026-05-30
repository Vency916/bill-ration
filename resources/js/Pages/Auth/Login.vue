<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Card, CardHeader, CardTitle, CardDescription, CardContent, CardFooter } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';
import { LogIn } from 'lucide-vue-next';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Admin Log in" />

        <Card class="border-border/50 shadow-xl shadow-black/5 dark:shadow-black/20 w-full backdrop-blur-sm bg-background/95">
            <CardHeader class="space-y-2 pb-6 text-center">
                <CardTitle class="text-2xl font-bold tracking-tight">Welcome back</CardTitle>
                <CardDescription>Enter your credentials to access the admin dashboard.</CardDescription>
                
                <div v-if="status" class="mt-4 p-3 bg-emerald-500/10 border border-emerald-500/20 rounded-lg text-emerald-600 dark:text-emerald-400 text-sm font-medium">
                    {{ status }}
                </div>
            </CardHeader>
            <CardContent>
                <form @submit.prevent="submit" class="space-y-5">
                    <div class="space-y-2">
                        <Label for="email">Email</Label>
                        <Input
                            id="email"
                            type="email"
                            v-model="form.email"
                            required
                            autofocus
                            autocomplete="username"
                            class="h-11"
                            placeholder="admin@example.com"
                        />
                        <p v-if="form.errors.email" class="text-sm text-destructive">{{ form.errors.email }}</p>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <Label for="password">Password</Label>
                            <Link
                                v-if="canResetPassword"
                                :href="route('password.request')"
                                class="text-sm font-medium text-primary hover:underline"
                            >
                                Forgot password?
                            </Link>
                        </div>
                        <Input
                            id="password"
                            type="password"
                            v-model="form.password"
                            required
                            autocomplete="current-password"
                            class="h-11"
                            placeholder="••••••••"
                        />
                        <p v-if="form.errors.password" class="text-sm text-destructive">{{ form.errors.password }}</p>
                    </div>

                    <div class="flex items-center space-x-2">
                        <input 
                            type="checkbox" 
                            id="remember" 
                            v-model="form.remember" 
                            class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary h-4 w-4"
                        >
                        <Label for="remember" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Remember me</Label>
                    </div>

                    <Button 
                        type="submit" 
                        class="w-full h-11 text-base mt-2" 
                        :disabled="form.processing"
                    >
                        <span v-if="form.processing">Signing in...</span>
                        <span v-else class="flex items-center gap-2"><LogIn class="w-4 h-4" /> Sign In</span>
                    </Button>
                </form>
            </CardContent>
            <CardFooter class="flex justify-center border-t border-border/50 pt-6 pb-6">
                <p class="text-sm text-muted-foreground">
                    Don't have an account?
                    <Link :href="route('register')" class="font-medium text-primary hover:underline">
                        Register your Lodge
                    </Link>
                </p>
            </CardFooter>
        </Card>
    </GuestLayout>
</template>
