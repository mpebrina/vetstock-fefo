@extends('layouts.app')

@section('title', $title)
@section('page_title', $title)

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span>{{ $section }}</span>
    <svg class="h-3.5 w-3.5 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="font-medium text-[#334155]">{{ $title }}</span>
@endsection

@section('content')
    <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6">
        <h1 class="text-lg font-semibold tracking-tight text-[#0F172A]">{{ $title }}</h1>
        <p class="mt-1.5 text-[13.5px] text-[#64748B]">{{ $description }}</p>
    </div>
@endsection
