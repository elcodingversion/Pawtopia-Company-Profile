@extends('auth.layout')

@section('content')
<div class="min-h-screen lg:grid lg:grid-cols-[260px_1fr]">
    @include('admin.partials.sidebar')

    <main class="min-w-0 px-5 py-7 md:px-9 md:py-10">
        @if (session('status'))
            <div role="status" class="mb-6 border-4 border-ink bg-signal p-4 font-mono text-sm font-bold">
                {{ session('status') }}
            </div>
        @endif

        @yield('admin-content')
    </main>
</div>
@endsection
