<div {{ $getExtraAttributeBag() }}>
    <div id="notifWrapper" class="fixed top-4 w-64 right-4 space-y-2"></div>
    @if (\Carbon\Carbon::parse($record->date)->greaterThan(\Carbon\Carbon::today()))
    @php
    if (\str_contains(\get_class($record), 'Event')) {
        $id = $record->id;
        $type = $record->canceled ? 'cancel' : 'annonce';
    }
    else {
        $id = $record->id;
        $type = 'actu';
    }
    @endphp
    <a href="javascript:copy({'id': '{{  $id  }}', 'type': '{{ $type }}'}, 'Le code html est dans le presse papier');">
        <x-filament::icon-button icon="heroicon-o-megaphone" color="{{ $record->canceled ? 'primary' : 'success' }}"
            title="Copie du code html de l'annonce">
        </x-filament::icon-button>
    </a>
    @endif
</div>
