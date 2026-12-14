<div class="detail-table" tabindex="0" role="region" aria-label="{{ $site->text('selection_table') }}">
    <table>
        <caption>{{ $site->text('selection_table') }}</caption>
        <thead><tr>@foreach($table['header'] as $heading)<th scope="col">{{ $heading }}</th>@endforeach</tr></thead>
        <tbody>@foreach($table['rows'] as $row)
            <tr><th scope="row">{{ $row['item'] }}</th><td data-label="{{ array_values($table['header'])[1] ?? '' }}">{{ $row['method'] }}</td><td data-label="{{ array_values($table['header'])[2] ?? '' }}">{{ $row['check'] }}</td></tr>
        @endforeach</tbody>
    </table>
</div>
