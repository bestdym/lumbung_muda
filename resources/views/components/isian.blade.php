@props(['nama', 'label', 'tipe' => 'text', 'nilai' => null, 'bantuan' => null])
<div>
    <label for="{{ $nama }}" class="mb-1.5 block font-semibold">{{ $label }}</label>
    <input id="{{ $nama }}" name="{{ $nama }}" type="{{ $tipe }}"
        @if ($tipe !== 'password') value="{{ old($nama, $nilai) }}" @endif
        @error($nama) aria-invalid="true" @enderror
        aria-describedby="{{ $nama }}-ket" {{ $attributes->class('isian') }}>
    <div id="{{ $nama }}-ket">
        @error($nama)
            <p class="mt-1.5 font-semibold text-bata-600">{{ $message }}</p>
        @else
            @if ($bantuan)<p class="mt-1.5 text-redup">{{ $bantuan }}</p>@endif
        @enderror
    </div>
</div>
