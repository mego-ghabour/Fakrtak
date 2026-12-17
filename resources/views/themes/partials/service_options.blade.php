@php
    $customServices = is_array($site->services ?? null) ? array_values(array_filter($site->services, fn ($s) => !empty(trim((string) ($s['title'] ?? ''))))) : [];
@endphp
@if(!empty($customServices))
    @foreach($customServices as $srv)
        <option value="{{ $srv['title'] }}">{{ $srv['title'] }}</option>
    @endforeach
    <option value="استفسار عام">استفسار عام</option>
@else
    @foreach($defaults ?? [] as $opt)
        <option value="{{ $opt }}">{{ $opt }}</option>
    @endforeach
@endif
