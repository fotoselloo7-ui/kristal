<x-filament-panels::page>
    <x-filament::section heading="Türkçe · Yayın dili">
        <p>Yeni içerikler Türkçe yayınlanabilir. English içerikler, çeviriler hazırlanırken taslak olarak saklanır.</p>
    </x-filament::section>
    <x-filament::section heading="English · Taslaklar">
        <ul class="space-y-2">
            @foreach($modules as $module)
                <li><x-filament::link :href="$module['url']">{{ $module['label'] }}<span> ({{ $module['count'] }})</span></x-filament::link></li>
            @endforeach
        </ul>
    </x-filament::section>
</x-filament-panels::page>
