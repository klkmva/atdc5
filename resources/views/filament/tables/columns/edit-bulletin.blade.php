<div {{ $getExtraAttributeBag() }}>
    <a href="{{ route('editbull', ['id' => $record->id]) }}">
        <x-filament::icon-button icon="gdmi-edit" color="primary"
            title="Modifier le bulletin">
        </x-filament::icon-button>
    </a>
</div>
