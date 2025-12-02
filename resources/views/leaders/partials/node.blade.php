@php
    $hasChildren = $leader->childrenRecursive && $leader->childrenRecursive->isNotEmpty();
@endphp

<div class="flex flex-col items-center">
    {{-- KARTU PIMPINAN --}}
    <div class="inline-flex items-center gap-3 px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 shadow-sm min-w-[210px]">
        @if($leader->photo_path)
            <img src="{{ asset('storage/'.$leader->photo_path) }}"
                 class="w-12 h-16 object-cover rounded-md border border-slate-200" />
        @else
            <div class="w-12 h-16 rounded-md bg-slate-100 flex items-center justify-center text-[10px] text-slate-500">
                {{ \Illuminate\Support\Str::limit($leader->name, 10) }}
            </div>
        @endif

        <div class="text-left">
            <div class="text-sm font-semibold text-slate-900">
                {{ $leader->name }}
            </div>
            <div class="text-xs text-emerald-700">
                {{ $leader->position }}
            </div>
        </div>
    </div>

    @if($hasChildren)
        {{-- garis vertikal kecil dari kartu ke baris anak --}}
        <div class="h-5 border-l border-slate-300 my-2"></div>

        {{-- ANAK-ANAK: SEJAJAR (FLEX ROW) --}}
        <div class="flex flex-wrap justify-center gap-4">
            @foreach($leader->childrenRecursive as $child)
                @include('leaders.partials.node', ['leader' => $child])
            @endforeach
        </div>
    @endif
</div>
