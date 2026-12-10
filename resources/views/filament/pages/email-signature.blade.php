<x-filament-panels::page>
    <x-filament::section heading="Ön izleme ve webmail imzası" description="Kaydedilmiş hâli gösterilir. Kopyalayıp webmail ayarlarındaki imza alanına yapıştırabilirsiniz.">
        <div class="kristal-admin-stack" x-data="{
            copied: false,
            async copy() {
                const box = this.$refs.signature
                try {
                    await navigator.clipboard.write([new ClipboardItem({
                        'text/html': new Blob([box.innerHTML], { type: 'text/html' }),
                        'text/plain': new Blob([box.innerText], { type: 'text/plain' }),
                    })])
                } catch (error) {
                    const range = document.createRange()
                    range.selectNodeContents(box)
                    window.getSelection().removeAllRanges()
                    window.getSelection().addRange(range)
                    document.execCommand('copy')
                }
                this.copied = true
            },
        }">
            @if($signature['enabled'])
                <div style="overflow-x:auto;">
                    <div x-ref="signature" style="width:600px;max-width:600px;background:#ffffff;color:#102737;">@include('mail.signature')</div>
                </div>
                <div>
                    <x-filament::button color="gray" icon="heroicon-o-clipboard" x-on:click="copy">İmzayı kopyala</x-filament::button>
                    <span x-show="copied" x-cloak>Kopyalandı.</span>
                </div>
            @else
                <p>İmza kapalı.</p>
            @endif
        </div>
    </x-filament::section>
    <form wire:submit="save" class="kristal-admin-stack">
        {{ $this->form }}
        <x-filament::button type="submit">Kaydet</x-filament::button>
    </form>
</x-filament-panels::page>
