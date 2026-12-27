@props(['status'])
<span {{ $attributes->class(['lencana', $status->kelasLencana()]) }}>{{ $status->label() }}</span>
