@props([
    'headers' => [],             // array header tabel
    'sortableColumns' => [],     // kolom mana saja yang bisa sort (index array atau nama header)
])

<div class="table-content">
    <table {{ $attributes->merge(['class' => 'table-content w-100']) }}>
        <thead>
            <tr>
                @foreach ($headers as $index => $header)
                    @php
                        // Cek apakah kolom ini termasuk sortable
                        $isSortable = in_array($index, $sortableColumns, true) || in_array($header, $sortableColumns, true);
                    @endphp
                    <th class="{{ $isSortable ? 'sortable' : '' }}">
                        {{ $header }}
                        @if ($isSortable)
                            <i class="bi bi-arrow-down-up"></i>
                        @endif
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>