<div {{ $getExtraAttributeBag() }}>
    <div id="notifWrapper" class="fixed top-4 w-64 right-4 space-y-2"></div>
    @if (\Carbon\Carbon::parse($record->date)->greaterThan(\Carbon\Carbon::today()))
    @php
    if (\str_contains(\get_class($record), 'Event')) {
        $html = $record->canceled ? view('mail.notify.cancel', ['event'=> $record]) : view('mail.notify.announce', ['event'=> $record]);
    }
    else {
        $html = view('mail.notify.actu', ['news' => $record]);
    }
    @endphp
    <script>const content='{{ $html }}';</script>
    <a href="javascript:copy(content, 'Le code html est dans le presse papier');">
        <x-filament::icon-button icon="heroicon-o-megaphone" color="{{ $record->canceled ? 'primary' : 'success' }}"
            title="Copie du code html de l'annonce">
        </x-filament::icon-button>
    </a>
    @endif
</div>
