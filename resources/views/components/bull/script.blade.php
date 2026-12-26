@blaze

@props([
'bullid' => 0,
])

@use('App\Models\Bulletin')

@php
$rules = Bulletin::find($bullid)->rules;
@endphp

<script>
    globalThis.rules = {
        @foreach($rules as $k => $v)
        "{{ $k }}": "{{ $v }}",
        @endforeach
    }
</script>
