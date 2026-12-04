<?php

declare(strict_types=1);

use Flux\Flux;
use App\Mail\ContactForm;
use Livewire\Volt\Component;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Mail;

new class extends Component {
    #[Validate(['required', 'string', 'max:50'])]
    public string $name;

    #[Validate(['required', 'email'])]
    public string $email;

    #[Validate(['required', 'string', 'max:255'])]
    public string $message;

    public function sendEmail(): void
    {
        $this->validate();

        Mail::to('nickhds@gmail.com')->send(new ContactForm($this->name, $this->email, $this->message));

        $this->reset();

        Flux::toast(
            variant: 'success',
            text: 'Your message has been sent!',
        );

        Flux::modals()->close();
    }
}; ?>

<div x-init="() => document.documentElement.classList.add('dark')">
    <flux:modal.trigger name="contact-form">
        <x-ember-button>Send me a message</x-ember-button>
    </flux:modal.trigger>

    <flux:modal
        name="contact-form"
        class="w-[calc(100vw-2.5rem)] max-w-120 rounded-[22px]! ring-rule! bg-[radial-gradient(480px_220px_at_100%_100%,rgb(255_106_61/0.10),transparent_70%)] p-8! text-left font-body text-ink shadow-[0_24px_64px_rgb(0_0_0/0.5)]!"
    >
        <form wire:submit="sendEmail" class="space-y-5">
            <div>
                <x-eyebrow label="Contact" />

                <h2 class="mt-3.5 text-[28px] leading-[1.15] font-semibold tracking-[-0.02em]">
                    Send me a message
                </h2>
            </div>

            <flux:field>
                <flux:label>Name</flux:label>

                <flux:input type="text" wire:model="name" autocomplete="name" />

                <flux:error name="name" />
            </flux:field>

            <flux:field>
                <flux:label>Email</flux:label>

                <flux:input type="email" wire:model="email" autocomplete="email" />

                <flux:error name="email" />
            </flux:field>

            <flux:field>
                <flux:label>Message</flux:label>

                <flux:textarea rows="5" wire:model="message" />

                <flux:error name="message" />
            </flux:field>

            <div class="flex items-center justify-end gap-6 pt-1">
                <flux:modal.close>
                    <button type="button" class="cursor-pointer font-code text-[12px] text-muted transition-colors hover:text-ink">
                        Cancel
                    </button>
                </flux:modal.close>

                <x-ember-button type="submit" wire:loading.attr="disabled" wire:target="sendEmail">
                    <span wire:loading.remove wire:target="sendEmail">Send message</span>

                    <span wire:loading wire:target="sendEmail">Sending…</span>
                </x-ember-button>
            </div>
        </form>
    </flux:modal>
</div>
