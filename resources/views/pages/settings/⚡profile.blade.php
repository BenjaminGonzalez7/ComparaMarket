<?php

use App\Concerns\ProfileValidationRules;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Profile settings')] class extends Component {
    use ProfileValidationRules;

    public string $email = '';

    /**
     * Mount del componente.
     */
    public function mount(): void
    {
        $this->email = Auth::user()->correo;
    }

    /**
     * Actualiza la información del perfil.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
            ],
        ]);

        $user->correo = $validated['email'];

        $user->save();

        Flux::toast(
            variant: 'success',
            text: __('Profile updated.')
        );
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        return false;
    }

    #[Computed]
    public function showDeleteUser(): bool
    {
        return true;
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">
        {{ __('Profile settings') }}
    </flux:heading>

    <x-pages::settings.layout
        :heading="__('Profile')"
        :subheading="__('Update your email address')">

        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">

            <flux:input
                wire:model="email"
                :label="__('Email')"
                type="email"
                required
                autocomplete="email"
            />

            <div class="flex items-center gap-4">
                <flux:button
                    variant="primary"
                    type="submit"
                    class="w-full"
                    data-test="update-profile-button"
                >
                    {{ __('Save') }}
                </flux:button>
            </div>

        </form>

        @if ($this->showDeleteUser)
            <livewire:pages::settings.delete-user-form />
        @endif

    </x-pages::settings.layout>
</section>