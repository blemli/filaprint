<table class="filaprint-table">
    <thead>
        <tr>
            @foreach ($columns as $column)
                <th class="filaprint-align-{{ $column['align'] ?? 'start' }}">{{ $column['label'] }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @forelse ($rows as $row)
            <tr>
                @foreach ($columns as $column)
                    <td class="filaprint-align-{{ $column['align'] ?? 'start' }}">{{ $row[$column['key']] ?? '' }}</td>
                @endforeach
            </tr>
        @empty
            <tr>
                <td colspan="{{ count($columns) }}">{{ __('filaprint::filaprint.empty') }}</td>
            </tr>
        @endforelse
    </tbody>
</table>
