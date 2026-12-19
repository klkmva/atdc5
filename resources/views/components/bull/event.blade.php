@blaze

@props([
'event' => null,
'bull_id' => 0,
])

@use('\Filament\Forms\Components\RichEditor\RichContentRenderer', 'render')
@use('App\Models\Bevent')

@php
$location = $event->Location();
$speakers = $event->speakers;
$bevent = Bevent::where('bull_id', $bull_id)->where('event_id', $event->id)->first();
@endphp
<article>
    <div class="date">{{ $event->long_date }}</div>
    <div class="place">{{ $event->location->name }}</div>
    <div class="speakers">
        @foreach ($speakers as $speaker)
        <div class="speaker">
            <div class="name" data-menu="fsize" cssvar="speaker-name">{{ $speaker->full_name }}</div>
            <div class="info" data-menu="fsize" cssvar="speaker-info">{{ render::make($speaker->info) }}</div>
        </div>
        @endforeach
    </div>
    <img class="image" src="{{ $event->image }}" data-menu="isize" cssvar="article-img" />
    <div class="title" data-menu="fsize" cssvar="article-title">{{ $event->title }}</div>
    <div class="subtitle" data-menu="fsize" cssvar="article-subtitle">{{ $event->subtitle }}</div>
    <div class="presentation" data-menu="fsize lheight botmargin" cssvar="article-info" id="ev{{  $bull_id  }}">{{ render::make($bevent->info) }}</div>
</article>
