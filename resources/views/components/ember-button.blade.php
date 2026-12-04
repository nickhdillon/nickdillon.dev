<button {{ $attributes->merge(['type' => 'button'])->class('inline-flex h-11.5 cursor-pointer items-center gap-2.5 rounded-full bg-ember px-5.5 text-[15px] font-semibold text-[#140804] transition-colors hover:bg-ember/90 disabled:cursor-default disabled:opacity-70') }}>
    {{ $slot }}

    <flux:icon.arrow-right variant="micro" class="size-4" />
</button>
