@blaze

@props([
'bullid' => 0,
])

@use('App\Models\Bulletin')

@php
$rules = Bulletin::find($bullid)->rules;
@endphp

<style>
    :root {
        @foreach ($rules as $key => $value)
{{ $key . ': ' . $value }};
        @endforeach
    }
</style>
