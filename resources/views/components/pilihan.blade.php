@props(['nama', 'label', 'opsi', 'nilai' => null, 'kosong' => 'Pilih salah satu'])
<div>
    <label for="{{ $nama }}" class="mb-1.5 block font-semibold">{{ $label }}</label>
    <select id="{{ $nama }}" name="{{ $nama }}" @error($nama) aria-invalid="true" @enderror
        aria-describedby="{{ $nama }}-ket" {{ $attributes->class('isian') }}>
        <option value="">{{ $kosong }}</option>
        @foreach ($opsi as $kunci => $teks)
            <option value="{{ $kunci }}" @selected((string) old($nama, $nilai) === (string) $kunci)>{{ $teks }}</option>
        @endforeach
    </select>
    <div id="{{ $nama }}-ket">
        @error($nama)<p class="mt-1.5 font-semibold text-bata-600">{{ $message }}</p>@enderror
    </div>
</div>
