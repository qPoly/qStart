<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { update } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Wachtwoord opnieuw instellen',
        description: 'Vul hieronder je nieuwe wachtwoord in',
    },
});

const props = defineProps<{
    token: string;
    email: string;
    passwordRules: string;
}>();

const inputEmail = ref(props.email);
</script>

<template>

    <Head title="Wachtwoord opnieuw instellen" />

    <Form v-bind="update.form()" :transform="(data) => ({ ...data, token, email })" :reset-on-success="['password', 'password_confirmation']" v-slot="{ errors, processing }">
        <div class="grid gap-6">
            <div class="grid gap-2">
                <Label for="email">E-mailadres</Label>
                <Input id="email" type="email" name="email" autocomplete="email" v-model="inputEmail" class="mt-1 block w-full" readonly />
                <InputError :message="errors.email" class="mt-2" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Wachtwoord</Label>
                <PasswordInput id="password" name="password" autocomplete="new-password" class="mt-1 block w-full" autofocus placeholder="Wachtwoord" :passwordrules="passwordRules" />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">Bevestig wachtwoord</Label>
                <PasswordInput id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="mt-1 block w-full" placeholder="Bevestig wachtwoord" :passwordrules="passwordRules" />
                <InputError :message="errors.password_confirmation" />
            </div>

            <Button type="submit" class="mt-4 w-full" :disabled="processing" data-test="reset-password-button">
                <Spinner v-if="processing" />
                Wachtwoord opnieuw instellen
            </Button>
        </div>
    </Form>
</template>
