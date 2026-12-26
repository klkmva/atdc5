@blaze

@props([
'title' => '',
'text' => '',
])

@use('\Filament\Forms\Components\RichEditor\RichContentRenderer', 'render')

<div class="edito" name="edito">
    <div class="title" data-menu="fsize" cssvar="edito-title" onkeydown="return false;" oncut="return false;" onpaste="return false;">{{ $title }}</div>
    <div class="content" data-menu="fsize lheight botmargin" cssvar="edito-content" onkeydown="return false;" oncut="return false;" onpaste="return false;">{{ render::make($text) }}</div>
</div>
