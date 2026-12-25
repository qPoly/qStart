<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import SecurityController from '@/actions/App/Http/Controllers/Settings/SecurityController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { edit } from '@/routes/security';

// oxfmt-ignore
type Props = {
    passwordRules: string;
};

const props = defineProps<Props>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Beveiligingsinstellingen',
                href: edit(),
            },
        ],
    },
});
</script>

<template>

    <Head title="Beveiligingsinstellingen" />

    <h1 class="sr-only">Beveiligingsinstellingen</h1>

    <div class="space-y-6">
        <Heading variant="small" title="Wachtwoord wijzigen" description="Gebruik een lang, willekeurig wachtwoord om je account veilig te houden" />

        <Form v-bind="SecurityController.update.form()" :options="{
            preserveScroll: true,
        }" reset-on-success :reset-on-error="[
                'password',
                'password_confirmation',
                'current_password',
            ]" class="space-y-6" v-slot="{ errors, processing }">
            <div class="grid gap-2">
                <Label for="current_password">Huidig wachtwoord</Label>
                <PasswordInput id="current_password" name="current_password" class="mt-1 block w-full" autocomplete="current-password" placeholder="Huidig wachtwoord" />
                <InputError :message="errors.current_password" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Nieuw wachtwoord</Label>
                <PasswordInput id="password" name="password" class="mt-1 block w-full" autocomplete="new-password" placeholder="Nieuw wachtwoord" :passwordrules="props.passwordRules" />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">Bevestig wachtwoord</Label>
                <PasswordInput id="password_confirmation" name="password_confirmation" class="mt-1 block w-full" autocomplete="new-password" placeholder="Bevestig wachtwoord" :passwordrules="props.passwordRules" />
                <InputError :message="errors.password_confirmation" />
            </div>

            <div class="flex items-center gap-4">
                <Button :disabled="processing" data-test="update-password-button">
                    Opslaan
                </Button>
            </div>
        </Form>
    </div>
</template>
