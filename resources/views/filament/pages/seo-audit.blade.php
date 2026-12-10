<x-filament-panels::page>
    <x-filament::section heading="NetVera denetim puanı">
        <p><strong>{{ $score }} / 100</strong> · {{ $pages }} sayfa kontrol edildi.</p>
        <p>Bu puan NetVera'nın kendi kontrol listesidir. Google sıralama puanı değildir.</p>
    </x-filament::section>
    @forelse($groups as $check => $issues)
        <x-filament::section :heading="$check.' ('.$issues->count().')'" collapsible>
            <ul class="kristal-admin-list">
                @foreach($issues as $issue)
                    <li>
                        <x-filament::link :href="$editUrl($issue['record'], $issue['path'])">{{ $issue['record']?->label() ?: $issue['path'] }}</x-filament::link>
                        <span> · {{ $issue['path'] }} · {{ $issue['detail'] }}</span>
                    </li>
                @endforeach
            </ul>
        </x-filament::section>
    @empty
        <x-filament::section><p>Kontrol listesinde sorun bulunmadı.</p></x-filament::section>
    @endforelse
</x-filament-panels::page>
