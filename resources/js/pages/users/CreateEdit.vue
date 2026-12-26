<script setup lang="ts">
import { Form, Head, router } from '@inertiajs/vue3';
import { Plus, Save, Trash2, X } from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Dialog, DialogClose, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle, DialogTrigger } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { destroy, index, store, update } from '@/routes/users';
import type { User } from '@/types';

const props = defineProps<{
    user?: User;
}>();
const title = props.user ? 'Gebruiker aanpassen' : 'Gebruiker toevoegen';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Gebruikers',
                href: index.url({ mergeQuery: {} }),
            },
        ],
    },
});
</script>

<template>

    <Head :title="title" />

    <div class="max-w-sm p-4">
        <div class="mb-4 flex justify-between">
            <h1 class="text-2xl font-bold">
                {{ title }}
            </h1>
        </div>

        <Form :action="user ? update(user.id, { mergeQuery: {} }) : store({ mergeQuery: {} })" #default="{ errors, processing }" class="space-y-6">
            <div class="grid gap-2">
                <Label for="name">Naam</Label>
                <Input id="name" name="name" type="text" :default-value="user?.name" />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email">E-mailadres</Label>
                <Input id="email" name="email" type="email" autocomplete="off" :default-value="user?.email" />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="password">{{ user ? 'Nieuw wachtwoord (optioneel)' : 'Wachtwoord' }}</Label>
                <Input id="password" name="password" type="password" autocomplete="new-password" />
                <InputError :message="errors.password" />
            </div>

            <div class="flex justify-end gap-4">
                <Button type="button" variant="outline" @click="router.visit(index.url({ mergeQuery: {} }))">
                    <X />
                    Annuleren
                </Button>

                <Dialog v-if="user">
                    <DialogTrigger asChild>
                        <Button variant="destructive">
                            <Trash2 />
                        </Button>
                    </DialogTrigger>
                    <DialogContent>
                        <Form :action="destroy(user!.id, { mergeQuery: {} })" #default="{ processing }">
                            <DialogHeader>
                                <DialogTitle>Gebruiker verwijderen</DialogTitle>
                                <DialogDescription>
                                    Weet je zeker dat je deze gebruiker wilt verwijderen? Deze actie kan niet ongedaan worden gemaakt.
                                </DialogDescription>
                            </DialogHeader>
                            <DialogFooter class="mt-4 flex justify-end gap-4">
                                <DialogClose as-child>
                                    <Button variant="outline" type="button">
                                        <X />
                                        Annuleren
                                    </Button>
                                </DialogClose>
                                <Button variant="destructive" type="submit" :disabled="processing">
                                    <Trash2 />
                                    Verwijderen
                                </Button>
                            </DialogFooter>
                        </Form>
                    </DialogContent>
                </Dialog>

                <Button type="submit" :disabled="processing">
                    <component :is="user ? Save : Plus" />
                    {{ user ? 'Opslaan' : 'Toevoegen' }}
                </Button>
            </div>
        </Form>
    </div>
</template>
