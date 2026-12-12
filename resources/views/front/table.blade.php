<section class="cb-table">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <table>
        @if(!empty($data['columns']))<thead><tr>@foreach($data['columns'] as $col)<th>{{ $col['title'] ?? '' }}</th>@endforeach</tr></thead>@endif
        <tbody>
            @foreach($data['rows'] ?? [] as $row)<tr>@foreach(explode('|', $row['cells'] ?? '') as $cell)<td>{{ trim($cell) }}</td>@endforeach</tr>@endforeach
        </tbody>
    </table>
</section>
