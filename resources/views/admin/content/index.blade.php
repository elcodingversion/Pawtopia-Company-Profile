@extends('admin.layout')

@section('admin-content')
<header class="flex flex-wrap items-end justify-between gap-5 border-b-4 border-ink pb-6">
    <div>
        <p class="font-mono text-xs font-bold uppercase text-ink/60">PawTopia / Kelola konten</p>
        <h1 class="mt-2 font-display text-3xl tracking-tight md:text-5xl">{{ strtoupper($catalog['label']) }}</h1>
        <p class="mt-2 text-sm">Tambah, ubah, dan hapus konten yang tampil di website.</p>
    </div>
    <a href="{{ route('admin.content.create', ['type' => $type]) }}"
        class="border-4 border-ink bg-ink px-5 py-3 font-mono text-sm font-bold text-paper shadow-brutal-sm transition hover:translate-x-1 hover:translate-y-1 hover:shadow-none">
        + Tambah {{ $catalog['label'] }}
    </a>
</header>

<div class="mt-7 overflow-x-auto border-4 border-ink">
    <table class="w-full min-w-[680px] border-collapse text-left text-sm">
        <thead class="bg-ink font-mono text-xs uppercase text-paper">
            <tr>
                @foreach ($catalog['columns'] as $column)
                    <th class="px-4 py-4">{{ $column['label'] }}</th>
                @endforeach
                <th class="px-4 py-4">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr class="border-t-2 border-ink/20 odd:bg-white/50">
                    @foreach ($catalog['columns'] as $column)
                        @php
                            $value = data_get($record, $column['key']);
                            $isStatus = in_array($column['key'], ['is_active', 'is_published'], true);
                        @endphp
                        <td class="max-w-sm px-4 py-4">
                            @if ($isStatus)
                                <span class="inline-block border-2 border-ink px-2 py-1 font-mono text-[10px] font-bold uppercase {{ $value ? 'bg-signal' : 'bg-paper' }}">
                                    {{ $value ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            @elseif ($column['key'] === 'is_founder')
                                {{ $value ? 'Ya' : 'Tidak' }}
                            @elseif ($value instanceof \Carbon\CarbonInterface)
                                {{ $value->format('d M Y H:i') }}
                            @elseif (is_array($value))
                                {{ implode(', ', $value) }}
                            @else
                                {{ \Illuminate\Support\Str::limit((string) ($value ?? '—'), 90) }}
                            @endif
                        </td>
                    @endforeach
                    <td class="whitespace-nowrap px-4 py-4">
                        <div class="flex items-center gap-3 font-mono text-xs font-bold">
                            <a href="{{ route('admin.content.edit', ['type' => $type, 'record' => $record->id]) }}"
                                class="underline underline-offset-4">Ubah</a>
                            <form method="POST" action="{{ route('admin.content.destroy', ['type' => $type, 'record' => $record->id]) }}"
                                onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-700 underline underline-offset-4">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($catalog['columns']) + 1 }}" class="px-4 py-12 text-center">
                        Belum ada data. Tambahkan data pertama untuk mulai mengisi website.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $records->links() }}
</div>
@endsection
