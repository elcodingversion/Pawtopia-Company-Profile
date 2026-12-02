@extends('admin.layout')

@section('admin-content')
<header class="border-b-4 border-ink pb-6">
    <a href="{{ route('admin.content.index', ['type' => $type]) }}"
        class="font-mono text-xs font-bold uppercase underline underline-offset-4">← Kembali ke {{ $catalog['label'] }}</a>
    <p class="mt-8 font-mono text-xs font-bold uppercase text-ink/60">PawTopia / Kelola konten</p>
    <h1 class="mt-2 font-display text-3xl tracking-tight md:text-5xl">
        {{ $record ? 'UBAH' : 'TAMBAH' }} {{ strtoupper($catalog['label']) }}
    </h1>
</header>

<form method="POST"
    action="{{ $record ? route('admin.content.update', ['type' => $type, 'record' => $record->id]) : route('admin.content.store', ['type' => $type]) }}"
    class="mt-7 max-w-3xl space-y-6">
    @csrf
    @if ($record)
        @method('PUT')
    @endif

    @foreach ($catalog['fields'] as $field)
        @php
            $fieldName = $field['name'];
            $value = old($fieldName, data_get($record, $fieldName, $field['type'] === 'number' ? 0 : ''));
            if ($fieldName === 'features' && is_array($value)) {
                $value = implode(PHP_EOL, $value);
            }
            if ($fieldName === 'published_at' && $value instanceof \Carbon\CarbonInterface) {
                $value = $value->format('Y-m-d\TH:i');
            }
            if ($field['type'] === 'checkbox') {
                $value = (bool) old($fieldName, data_get($record, $fieldName, false));
            }
        @endphp

        <div>
            @if ($field['type'] === 'checkbox')
                <label class="flex items-center gap-3 border-2 border-ink bg-white/50 p-4 font-mono text-sm font-bold">
                    <input type="checkbox" name="{{ $fieldName }}" value="1" @checked($value)
                        class="h-5 w-5 accent-ink" />
                    {{ $field['label'] }}
                </label>
            @else
                <label for="{{ $fieldName }}" class="font-mono text-xs font-bold uppercase">{{ $field['label'] }}</label>
                @if ($field['type'] === 'textarea')
                    <textarea id="{{ $fieldName }}" name="{{ $fieldName }}" rows="{{ $fieldName === 'content' || $fieldName === 'value' ? 10 : 5 }}"
                        @required($field['required'] ?? false)
                        class="mt-2 w-full border-4 border-ink bg-paper px-4 py-3 outline-none focus:bg-white">{{ $value }}</textarea>
                @elseif ($field['type'] === 'select')
                    <select id="{{ $fieldName }}" name="{{ $fieldName }}" @required($field['required'] ?? false)
                        class="mt-2 w-full border-4 border-ink bg-paper px-4 py-3 outline-none focus:bg-white">
                        <option value="">Pilih {{ strtolower($field['label']) }}</option>
                        @foreach ($field['options'] as $optionValue => $optionLabel)
                            <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
                        @endforeach
                    </select>
                @else
                    <input id="{{ $fieldName }}" name="{{ $fieldName }}" type="{{ $field['type'] }}" value="{{ $value }}"
                        @required($field['required'] ?? false)
                        @if ($field['type'] === 'number') min="0" @endif
                        class="mt-2 w-full border-4 border-ink bg-paper px-4 py-3 outline-none focus:bg-white" />
                @endif
            @endif
            @error($fieldName)
                <p class="mt-2 border-l-4 border-red-700 pl-3 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
    @endforeach

    <div class="flex flex-wrap gap-3 border-t-4 border-ink pt-6">
        <button type="submit"
            class="border-4 border-ink bg-ink px-6 py-3 font-mono text-sm font-bold text-paper shadow-brutal-sm transition hover:translate-x-1 hover:translate-y-1 hover:shadow-none">
            SIMPAN
        </button>
        <a href="{{ route('admin.content.index', ['type' => $type]) }}"
            class="border-4 border-ink px-6 py-3 font-mono text-sm font-bold hover:bg-signal">BATAL</a>
    </div>
</form>
@endsection
