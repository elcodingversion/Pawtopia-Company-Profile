@extends('auth.layout')

@section('content')
@include('frontend.layouts.component.header')

<main class="border-b-4 border-ink">
    <article class="mx-auto max-w-4xl px-5 pb-20 pt-36 md:pt-44">
        <a href="{{ route('article') }}"
            class="font-mono text-sm underline underline-offset-4 hover:bg-signal">← Kembali ke artikel</a>
        <div class="mt-10 flex flex-wrap items-center gap-3 font-mono text-xs">
            @if ($article->category)
                <span class="border-2 border-ink px-2 py-1 font-bold">{{ $article->category->name }}</span>
            @endif
            <time datetime="{{ $article->published_at?->toDateString() }}">
                {{ $article->published_at?->format('d M Y') ?? 'Segera terbit' }}
            </time>
        </div>
        <h1 class="mt-6 font-display text-4xl leading-tight tracking-tight md:text-6xl">{{ $article->title }}</h1>
        <p class="mt-6 border-l-4 border-signal pl-5 text-lg leading-8">{{ $article->excerpt }}</p>
        <div class="mt-10 whitespace-pre-line border-t-4 border-ink pt-8 leading-8">{{ $article->content }}</div>
    </article>
</main>

@include('frontend.layouts.component.footer')
@endsection
