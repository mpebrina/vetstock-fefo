<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — VetStock</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen overflow-x-hidden bg-[#F8FAFC] font-sans text-[#0F172A] antialiased">
    @php
        $currentUser = auth()->user();
        $isManager = $currentUser?->isManager() ?? false;
        $roleLabel = $isManager ? 'Manager' : 'Staff Admin';
        $initials = collect(explode(' ', trim($currentUser?->name ?? 'VS')))
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
        $badgeCount = $notifikasiCount ?? 0;
        $unreadCount = $unreadNotifikasiCount ?? 0;
        $expiredCount = $notifExpiredCount ?? 0;
        $warningCount = $notifWarningCount ?? 0;
    @endphp

    {{-- Mobile Sidebar Backdrop --}}
    <div
        id="sidebar-backdrop"
        class="fixed inset-0 z-40 hidden bg-[#0F172A]/30 transition-opacity lg:hidden"
        aria-hidden="true"
    ></div>

    <div class="mx-auto flex min-h-screen w-full max-w-[1440px] gap-5 p-4 sm:p-5 lg:gap-6 lg:p-6">
        {{-- Collapsible Left Floating Sidebar (Expanded: Icon + Text | Collapsed: Icon Only) --}}
        <aside
            id="sidebar"
            data-collapsed="false"
            class="group/sidebar fixed inset-y-3 left-3 z-50 flex w-64 max-w-[calc(100vw-1.5rem)] -translate-x-[calc(100%+2rem)] flex-col rounded-3xl border border-[#E2E8F0] bg-white transition-[width,transform] duration-200 ease-in-out sm:inset-y-4 sm:left-4 lg:sticky lg:top-6 lg:h-[calc(100vh-3rem)] lg:w-64 lg:max-w-none lg:shrink-0 lg:translate-x-0 lg:data-[collapsed=true]:w-[74px]"
            aria-label="Navigasi Utama"
        >
            {{-- Sidebar Header: Brand + Collapse/Expand Toggle --}}
            <div class="flex shrink-0 items-center justify-between gap-2 border-b border-[#E2E8F0] px-4 py-4 group-data-[collapsed=true]/sidebar:lg:flex-col group-data-[collapsed=true]/sidebar:lg:gap-2.5 group-data-[collapsed=true]/sidebar:lg:px-2">
                <a
                    href="{{ route('dashboard') }}"
                    title="VetStock — Obat Hewan"
                    class="flex min-w-0 items-center gap-2.5 group-data-[collapsed=true]/sidebar:lg:justify-center"
                >
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#6D28D9] text-white">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M11 2a2 2 0 0 0-2 2v5H4a2 2 0 0 0-2 2v2c0 1.1.9 2 2 2h5v5c0 1.1.9 2 2 2h2a2 2 0 0 0 2-2v-5h5a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2h-5V4a2 2 0 0 0-2-2h-2z" />
                        </svg>
                    </div>
                    <div class="min-w-0 leading-tight group-data-[collapsed=true]/sidebar:lg:hidden">
                        <span class="block truncate text-[15px] font-semibold tracking-tight text-[#0F172A]">VetStock</span>
                        <span class="block truncate text-[11px] text-[#64748B]">Obat Hewan</span>
                    </div>
                </a>

                {{-- Desktop Collapse / Expand Toggle Button --}}
                <button
                    type="button"
                    id="sidebar-toggle"
                    aria-label="Tutup sidebar"
                    aria-expanded="true"
                    title="Tutup / buka sidebar"
                    class="hidden h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[#64748B] transition-colors hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9] lg:inline-flex"
                >
                    {{-- Lucide PanelLeftClose (shown when expanded) --}}
                    <svg class="h-4 w-4 group-data-[collapsed=true]/sidebar:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="18" x="3" y="3" rx="2" />
                        <path d="M9 3v18" />
                        <path d="m16 15-3-3 3-3" />
                    </svg>
                    {{-- Lucide PanelLeftOpen (shown when collapsed) --}}
                    <svg class="hidden h-4 w-4 group-data-[collapsed=true]/sidebar:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="18" x="3" y="3" rx="2" />
                        <path d="M9 3v18" />
                        <path d="m14 9 3 3-3 3" />
                    </svg>
                </button>

                {{-- Mobile Close Button --}}
                <button
                    type="button"
                    id="sidebar-close"
                    class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[#64748B] hover:bg-white hover:text-[#0F172A] lg:hidden"
                    aria-label="Tutup menu navigasi"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            {{-- Sidebar Navigation Links --}}
            <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-4 group-data-[collapsed=true]/sidebar:lg:space-y-2.5 group-data-[collapsed=true]/sidebar:lg:px-2" aria-label="Menu Sidebar">
                {{-- MENU UTAMA --}}
                <div>
                    <p class="mb-1.5 px-3 text-[11px] font-medium tracking-wider text-[#94A3B8] uppercase group-data-[collapsed=true]/sidebar:lg:hidden">
                        Menu Utama
                    </p>
                    <ul class="space-y-1">
                        <li>
                            <a
                                href="{{ route('dashboard') }}"
                                title="Dashboard"
                                @class([
                                    'flex items-center gap-3 rounded-full border px-3.5 py-2.5 text-[13.5px] transition-colors group-data-[collapsed=true]/sidebar:lg:mx-auto group-data-[collapsed=true]/sidebar:lg:h-10 group-data-[collapsed=true]/sidebar:lg:w-10 group-data-[collapsed=true]/sidebar:lg:justify-center group-data-[collapsed=true]/sidebar:lg:px-0',
                                    'border-[#DDD6FE] bg-[#F5F3FF] font-medium text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:border-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:bg-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('dashboard'),
                                    'border-transparent font-normal text-[#475569] hover:bg-[#F8FAFC] hover:text-[#0F172A] group-data-[collapsed=true]/sidebar:lg:hover:bg-[#F5F3FF] group-data-[collapsed=true]/sidebar:lg:hover:text-[#6D28D9]' => ! request()->routeIs('dashboard'),
                                ])
                            >
                                <svg
                                    @class([
                                        'h-4.5 w-4.5 shrink-0',
                                        'text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('dashboard'),
                                        'text-[#64748B]' => ! request()->routeIs('dashboard'),
                                    ])
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                >
                                    <rect width="7" height="7" x="3" y="3" rx="1" />
                                    <rect width="7" height="7" x="14" y="3" rx="1" />
                                    <rect width="7" height="7" x="14" y="14" rx="1" />
                                    <rect width="7" height="7" x="3" y="14" rx="1" />
                                </svg>
                                <span class="truncate group-data-[collapsed=true]/sidebar:lg:hidden">Dashboard</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="mx-auto hidden h-px w-6 bg-[#E2E8F0] group-data-[collapsed=true]/sidebar:lg:block" aria-hidden="true"></div>

                {{-- PERSEDIAAN --}}
                <div>
                    <p class="mb-1.5 px-3 text-[11px] font-medium tracking-wider text-[#94A3B8] uppercase group-data-[collapsed=true]/sidebar:lg:hidden">
                        Persediaan
                    </p>
                    <ul class="space-y-1">
                        <li>
                            <a
                                href="{{ route('obat.index') }}"
                                title="Data Obat"
                                @class([
                                    'flex items-center gap-3 rounded-full border px-3.5 py-2.5 text-[13.5px] transition-colors group-data-[collapsed=true]/sidebar:lg:mx-auto group-data-[collapsed=true]/sidebar:lg:h-10 group-data-[collapsed=true]/sidebar:lg:w-10 group-data-[collapsed=true]/sidebar:lg:justify-center group-data-[collapsed=true]/sidebar:lg:px-0',
                                    'border-[#DDD6FE] bg-[#F5F3FF] font-medium text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:border-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:bg-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('obat.*'),
                                    'border-transparent font-normal text-[#475569] hover:bg-[#F8FAFC] hover:text-[#0F172A] group-data-[collapsed=true]/sidebar:lg:hover:bg-[#F5F3FF] group-data-[collapsed=true]/sidebar:lg:hover:text-[#6D28D9]' => ! request()->routeIs('obat.*'),
                                ])
                            >
                                <svg
                                    @class([
                                        'h-4.5 w-4.5 shrink-0',
                                        'text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('obat.*'),
                                        'text-[#64748B]' => ! request()->routeIs('obat.*'),
                                    ])
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                >
                                    <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                                    <path d="M12 22V12" />
                                    <path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7" />
                                </svg>
                                <span class="truncate group-data-[collapsed=true]/sidebar:lg:hidden">Data Obat</span>
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('kategori.index') }}"
                                title="Kategori Obat"
                                @class([
                                    'flex items-center gap-3 rounded-full border px-3.5 py-2.5 text-[13.5px] transition-colors group-data-[collapsed=true]/sidebar:lg:mx-auto group-data-[collapsed=true]/sidebar:lg:h-10 group-data-[collapsed=true]/sidebar:lg:w-10 group-data-[collapsed=true]/sidebar:lg:justify-center group-data-[collapsed=true]/sidebar:lg:px-0',
                                    'border-[#DDD6FE] bg-[#F5F3FF] font-medium text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:border-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:bg-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('kategori.*'),
                                    'border-transparent font-normal text-[#475569] hover:bg-[#F8FAFC] hover:text-[#0F172A] group-data-[collapsed=true]/sidebar:lg:hover:bg-[#F5F3FF] group-data-[collapsed=true]/sidebar:lg:hover:text-[#6D28D9]' => ! request()->routeIs('kategori.*'),
                                ])
                            >
                                <svg
                                    @class([
                                        'h-4.5 w-4.5 shrink-0',
                                        'text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('kategori.*'),
                                        'text-[#64748B]' => ! request()->routeIs('kategori.*'),
                                    ])
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                >
                                    <path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z" />
                                    <circle cx="7.5" cy="7.5" r=".5" fill="currentColor" />
                                </svg>
                                <span class="truncate group-data-[collapsed=true]/sidebar:lg:hidden">Kategori Obat</span>
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('satuan.index') }}"
                                title="Satuan Obat"
                                @class([
                                    'flex items-center gap-3 rounded-full border px-3.5 py-2.5 text-[13.5px] transition-colors group-data-[collapsed=true]/sidebar:lg:mx-auto group-data-[collapsed=true]/sidebar:lg:h-10 group-data-[collapsed=true]/sidebar:lg:w-10 group-data-[collapsed=true]/sidebar:lg:justify-center group-data-[collapsed=true]/sidebar:lg:px-0',
                                    'border-[#DDD6FE] bg-[#F5F3FF] font-medium text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:border-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:bg-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('satuan.*'),
                                    'border-transparent font-normal text-[#475569] hover:bg-[#F8FAFC] hover:text-[#0F172A] group-data-[collapsed=true]/sidebar:lg:hover:bg-[#F5F3FF] group-data-[collapsed=true]/sidebar:lg:hover:text-[#6D28D9]' => ! request()->routeIs('satuan.*'),
                                ])
                            >
                                <svg
                                    @class([
                                        'h-4.5 w-4.5 shrink-0',
                                        'text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('satuan.*'),
                                        'text-[#64748B]' => ! request()->routeIs('satuan.*'),
                                    ])
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                >
                                    <path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z" />
                                    <path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65" />
                                    <path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65" />
                                </svg>
                                <span class="truncate group-data-[collapsed=true]/sidebar:lg:hidden">Satuan Obat</span>
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('stok.index') }}"
                                title="Stok Obat"
                                @class([
                                    'flex items-center gap-3 rounded-full border px-3.5 py-2.5 text-[13.5px] transition-colors group-data-[collapsed=true]/sidebar:lg:mx-auto group-data-[collapsed=true]/sidebar:lg:h-10 group-data-[collapsed=true]/sidebar:lg:w-10 group-data-[collapsed=true]/sidebar:lg:justify-center group-data-[collapsed=true]/sidebar:lg:px-0',
                                    'border-[#DDD6FE] bg-[#F5F3FF] font-medium text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:border-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:bg-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('stok.*'),
                                    'border-transparent font-normal text-[#475569] hover:bg-[#F8FAFC] hover:text-[#0F172A] group-data-[collapsed=true]/sidebar:lg:hover:bg-[#F5F3FF] group-data-[collapsed=true]/sidebar:lg:hover:text-[#6D28D9]' => ! request()->routeIs('stok.*'),
                                ])
                            >
                                <svg
                                    @class([
                                        'h-4.5 w-4.5 shrink-0',
                                        'text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('stok.*'),
                                        'text-[#64748B]' => ! request()->routeIs('stok.*'),
                                    ])
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                >
                                    <path d="M8 3 4 7l4 4" />
                                    <path d="M4 7h16" />
                                    <path d="m16 21 4-4-4-4" />
                                    <path d="M20 17H4" />
                                </svg>
                                <span class="truncate group-data-[collapsed=true]/sidebar:lg:hidden">Stok Obat</span>
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('mutasi.index') }}"
                                title="Riwayat Mutasi"
                                @class([
                                    'flex items-center gap-3 rounded-full border px-3.5 py-2.5 text-[13.5px] transition-colors group-data-[collapsed=true]/sidebar:lg:mx-auto group-data-[collapsed=true]/sidebar:lg:h-10 group-data-[collapsed=true]/sidebar:lg:w-10 group-data-[collapsed=true]/sidebar:lg:justify-center group-data-[collapsed=true]/sidebar:lg:px-0',
                                    'border-[#DDD6FE] bg-[#F5F3FF] font-medium text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:border-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:bg-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('mutasi.*'),
                                    'border-transparent font-normal text-[#475569] hover:bg-[#F8FAFC] hover:text-[#0F172A] group-data-[collapsed=true]/sidebar:lg:hover:bg-[#F5F3FF] group-data-[collapsed=true]/sidebar:lg:hover:text-[#6D28D9]' => ! request()->routeIs('mutasi.*'),
                                ])
                            >
                                <svg
                                    @class([
                                        'h-4.5 w-4.5 shrink-0',
                                        'text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('mutasi.*'),
                                        'text-[#64748B]' => ! request()->routeIs('mutasi.*'),
                                    ])
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                >
                                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                    <path d="M3 3v5h5" />
                                    <path d="M12 7v5l4 2" />
                                </svg>
                                <span class="truncate group-data-[collapsed=true]/sidebar:lg:hidden">Riwayat Mutasi</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="mx-auto hidden h-px w-6 bg-[#E2E8F0] group-data-[collapsed=true]/sidebar:lg:block" aria-hidden="true"></div>

                {{-- MONITORING --}}
                <div>
                    <p class="mb-1.5 px-3 text-[11px] font-medium tracking-wider text-[#94A3B8] uppercase group-data-[collapsed=true]/sidebar:lg:hidden">
                        Monitoring
                    </p>
                    <ul class="space-y-1">
                        <li>
                            <a
                                href="{{ route('monitoring.index') }}"
                                title="Kedaluwarsa"
                                @class([
                                    'flex items-center gap-3 rounded-full border px-3.5 py-2.5 text-[13.5px] transition-colors group-data-[collapsed=true]/sidebar:lg:mx-auto group-data-[collapsed=true]/sidebar:lg:h-10 group-data-[collapsed=true]/sidebar:lg:w-10 group-data-[collapsed=true]/sidebar:lg:justify-center group-data-[collapsed=true]/sidebar:lg:px-0',
                                    'border-[#DDD6FE] bg-[#F5F3FF] font-medium text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:border-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:bg-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('monitoring.*'),
                                    'border-transparent font-normal text-[#475569] hover:bg-[#F8FAFC] hover:text-[#0F172A] group-data-[collapsed=true]/sidebar:lg:hover:bg-[#F5F3FF] group-data-[collapsed=true]/sidebar:lg:hover:text-[#6D28D9]' => ! request()->routeIs('monitoring.*'),
                                ])
                            >
                                <svg
                                    @class([
                                        'h-4.5 w-4.5 shrink-0',
                                        'text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('monitoring.*'),
                                        'text-[#64748B]' => ! request()->routeIs('monitoring.*'),
                                    ])
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                >
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                                <span class="truncate group-data-[collapsed=true]/sidebar:lg:hidden">Kedaluwarsa</span>
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('notifikasi.index') }}"
                                title="Notifikasi ({{ $badgeCount }} peringatan)"
                                @class([
                                    'relative flex items-center justify-between gap-3 rounded-full border px-3.5 py-2.5 text-[13.5px] transition-colors group-data-[collapsed=true]/sidebar:lg:mx-auto group-data-[collapsed=true]/sidebar:lg:h-10 group-data-[collapsed=true]/sidebar:lg:w-10 group-data-[collapsed=true]/sidebar:lg:justify-center group-data-[collapsed=true]/sidebar:lg:px-0',
                                    'border-[#DDD6FE] bg-[#F5F3FF] font-medium text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:border-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:bg-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('notifikasi.*'),
                                    'border-transparent font-normal text-[#475569] hover:bg-[#F8FAFC] hover:text-[#0F172A] group-data-[collapsed=true]/sidebar:lg:hover:bg-[#F5F3FF] group-data-[collapsed=true]/sidebar:lg:hover:text-[#6D28D9]' => ! request()->routeIs('notifikasi.*'),
                                ])
                            >
                                <span class="flex items-center gap-3">
                                    <svg
                                        @class([
                                            'h-4.5 w-4.5 shrink-0',
                                            'text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('notifikasi.*'),
                                            'text-[#64748B]' => ! request()->routeIs('notifikasi.*'),
                                        ])
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                    >
                                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3" />
                                        <path d="M12 9v4" />
                                        <path d="M12 17h.01" />
                                    </svg>
                                    <span class="truncate group-data-[collapsed=true]/sidebar:lg:hidden">Notifikasi</span>
                                </span>
                                @if ($unreadCount > 0)
                                    <span
                                        data-testid="sidebar-notif-badge"
                                        class="js-notif-badge inline-flex h-5 min-w-5 items-center justify-center rounded-full border border-red-200 bg-red-50 px-1.5 text-[10.5px] leading-none font-semibold text-red-700 group-data-[collapsed=true]/sidebar:lg:absolute group-data-[collapsed=true]/sidebar:lg:-top-1 group-data-[collapsed=true]/sidebar:lg:-right-1 group-data-[collapsed=true]/sidebar:lg:h-4.5 group-data-[collapsed=true]/sidebar:lg:min-w-4.5 group-data-[collapsed=true]/sidebar:lg:border-red-600 group-data-[collapsed=true]/sidebar:lg:bg-red-600 group-data-[collapsed=true]/sidebar:lg:px-1 group-data-[collapsed=true]/sidebar:lg:text-[10px] group-data-[collapsed=true]/sidebar:lg:text-white group-data-[collapsed=true]/sidebar:lg:ring-2 group-data-[collapsed=true]/sidebar:lg:ring-white"
                                    >
                                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                    </span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- MANAGER ONLY --}}
                @if ($isManager)
                    <div class="mx-auto hidden h-px w-6 bg-[#E2E8F0] group-data-[collapsed=true]/sidebar:lg:block" aria-hidden="true"></div>

                    <div>
                        <p class="mb-1.5 px-3 text-[11px] font-medium tracking-wider text-[#94A3B8] uppercase group-data-[collapsed=true]/sidebar:lg:hidden">
                            Manager
                        </p>
                        <ul class="space-y-1">
                            <li>
                                <a
                                    href="{{ route('users.index') }}"
                                    title="Manajemen User"
                                    @class([
                                        'flex items-center gap-3 rounded-full border px-3.5 py-2.5 text-[13.5px] transition-colors group-data-[collapsed=true]/sidebar:lg:mx-auto group-data-[collapsed=true]/sidebar:lg:h-10 group-data-[collapsed=true]/sidebar:lg:w-10 group-data-[collapsed=true]/sidebar:lg:justify-center group-data-[collapsed=true]/sidebar:lg:px-0',
                                        'border-[#DDD6FE] bg-[#F5F3FF] font-medium text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:border-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:bg-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('users.*'),
                                        'border-transparent font-normal text-[#475569] hover:bg-[#F8FAFC] hover:text-[#0F172A] group-data-[collapsed=true]/sidebar:lg:hover:bg-[#F5F3FF] group-data-[collapsed=true]/sidebar:lg:hover:text-[#6D28D9]' => ! request()->routeIs('users.*'),
                                    ])
                                >
                                    <svg
                                        @class([
                                            'h-4.5 w-4.5 shrink-0',
                                            'text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('users.*'),
                                            'text-[#64748B]' => ! request()->routeIs('users.*'),
                                        ])
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                    >
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    </svg>
                                    <span class="truncate group-data-[collapsed=true]/sidebar:lg:hidden">Manajemen User</span>
                                </a>
                            </li>
                            <li>
                                <a
                                    href="{{ route('laporan.index') }}"
                                    title="Laporan"
                                    @class([
                                        'flex items-center gap-3 rounded-full border px-3.5 py-2.5 text-[13.5px] transition-colors group-data-[collapsed=true]/sidebar:lg:mx-auto group-data-[collapsed=true]/sidebar:lg:h-10 group-data-[collapsed=true]/sidebar:lg:w-10 group-data-[collapsed=true]/sidebar:lg:justify-center group-data-[collapsed=true]/sidebar:lg:px-0',
                                        'border-[#DDD6FE] bg-[#F5F3FF] font-medium text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:border-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:bg-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('laporan.*'),
                                        'border-transparent font-normal text-[#475569] hover:bg-[#F8FAFC] hover:text-[#0F172A] group-data-[collapsed=true]/sidebar:lg:hover:bg-[#F5F3FF] group-data-[collapsed=true]/sidebar:lg:hover:text-[#6D28D9]' => ! request()->routeIs('laporan.*'),
                                    ])
                                >
                                    <svg
                                        @class([
                                            'h-4.5 w-4.5 shrink-0',
                                            'text-[#6D28D9] group-data-[collapsed=true]/sidebar:lg:text-white' => request()->routeIs('laporan.*'),
                                            'text-[#64748B]' => ! request()->routeIs('laporan.*'),
                                        ])
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                    >
                                        <path d="M3 3v16a2 2 0 0 0 2 2h16" />
                                        <path d="M18 17V9" />
                                        <path d="M13 17V5" />
                                        <path d="M8 17v-3" />
                                    </svg>
                                    <span class="truncate group-data-[collapsed=true]/sidebar:lg:hidden">Laporan</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                @endif
            </nav>

            {{-- Sidebar Bottom: User Profile & Logout --}}
            <div class="shrink-0 border-t border-[#E2E8F0] p-3 group-data-[collapsed=true]/sidebar:lg:p-2">
                <div class="rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-3 group-data-[collapsed=true]/sidebar:lg:flex group-data-[collapsed=true]/sidebar:lg:flex-col group-data-[collapsed=true]/sidebar:lg:items-center group-data-[collapsed=true]/sidebar:lg:gap-2 group-data-[collapsed=true]/sidebar:lg:border-transparent group-data-[collapsed=true]/sidebar:lg:bg-transparent group-data-[collapsed=true]/sidebar:lg:p-1">
                    <div
                        title="{{ $currentUser?->name }} ({{ $roleLabel }})"
                        class="mb-3 flex items-center gap-2.5 group-data-[collapsed=true]/sidebar:lg:mb-0"
                    >
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#6D28D9] text-[11px] font-semibold text-white">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0 leading-tight group-data-[collapsed=true]/sidebar:lg:hidden">
                            <p class="truncate text-[13px] font-semibold text-[#0F172A]">
                                {{ $currentUser?->name }}
                            </p>
                            <p class="mt-0.5 text-[11px] font-medium text-[#64748B]">
                                {{ $roleLabel }}
                            </p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="w-full group-data-[collapsed=true]/sidebar:lg:w-auto">
                        @csrf
                        <button
                            type="submit"
                            title="Logout"
                            aria-label="Logout"
                            class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-full border border-[#E2E8F0] bg-white px-3.5 py-2 text-[12.5px] font-medium text-[#475569] transition-colors hover:border-red-200 hover:bg-red-50 hover:text-red-600 group-data-[collapsed=true]/sidebar:lg:h-10 group-data-[collapsed=true]/sidebar:lg:w-10 group-data-[collapsed=true]/sidebar:lg:px-0"
                        >
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" x2="9" y1="12" y2="12" />
                            </svg>
                            <span class="group-data-[collapsed=true]/sidebar:lg:hidden">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main Content Area (No Top Header Bar) --}}
        <main class="min-w-0 flex-1">
            {{-- Compact Inline Breadcrumb & Notification Shortcut --}}
            <div class="mb-4 flex items-center justify-between gap-2.5 sm:mb-5">
                <div class="flex min-w-0 items-center gap-2">
                    <button
                        type="button"
                        id="sidebar-open"
                        class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#E2E8F0] bg-white text-[#475569] transition-colors hover:border-[#DDD6FE] hover:text-[#6D28D9] lg:hidden"
                        aria-label="Buka menu navigasi"
                    >
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="4" x2="20" y1="12" y2="12" />
                            <line x1="4" x2="20" y1="6" y2="6" />
                            <line x1="4" x2="20" y1="18" y2="18" />
                        </svg>
                    </button>

                    <nav class="inline-flex min-w-0 max-w-full items-center gap-1.5 overflow-hidden rounded-full border border-[#E2E8F0] bg-white px-3 py-1.5 text-[12px] text-[#64748B] sm:px-3.5" aria-label="Breadcrumb">
                        <a href="{{ route('dashboard') }}" class="shrink-0 font-medium text-[#6D28D9] hover:underline">VetStock</a>
                        @hasSection('breadcrumb')
                            @yield('breadcrumb')
                        @else
                            <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                            <span class="truncate font-medium text-[#334155]">@yield('title', 'Dashboard')</span>
                        @endif
                    </nav>
                </div>

                <div class="flex shrink-0 items-center gap-2.5 sm:gap-3">
                    <span class="hidden text-[12px] text-[#94A3B8] sm:inline">
                        PT Royal Purple Indonesia
                    </span>

                    {{-- Interactive Real-Time Activity Bell Dropdown (8 Mutasi Terbaru, Polling 15s) --}}
                    <div class="relative" id="activity-dropdown-wrapper">
                        <button
                            type="button"
                            id="activity-bell-btn"
                            data-activity-url="{{ route('aktivitas.terbaru') }}"
                            data-user-id="{{ $currentUser?->id ?? 0 }}"
                            title="Aktivitas Real-Time"
                            aria-label="Aktivitas Real-Time"
                            aria-expanded="false"
                            aria-haspopup="true"
                            class="relative inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-[#E2E8F0] bg-white text-[#475569] transition-colors hover:border-[#DDD6FE] hover:bg-[#F5F3FF] hover:text-[#6D28D9]"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                                <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                            </svg>
                            <span
                                id="activity-bell-badge"
                                data-testid="activity-bell-badge"
                                class="hidden absolute -top-0.5 -right-0.5 inline-flex h-4.5 min-w-4.5 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] leading-none font-semibold text-white ring-2 ring-white"
                            ></span>
                        </button>

                        <div
                            id="activity-dropdown-panel"
                            role="menu"
                            aria-label="Aktivitas Mutasi Real-Time"
                            class="absolute right-0 z-40 mt-2 hidden w-[calc(100vw-2rem)] max-w-sm overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white sm:w-96"
                        >
                            <div class="flex items-center justify-between border-b border-[#E2E8F0] bg-[#F8FAFC] px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    <p class="text-[13px] font-semibold text-[#0F172A]">Aktivitas Real-Time</p>
                                </div>
                                <span class="text-[11px] text-[#64748B]">Update tiap 15 dtk</span>
                            </div>

                            <div id="activity-list" class="max-h-96 divide-y divide-[#E2E8F0] overflow-y-auto">
                                <div class="px-4 py-8 text-center text-[12.5px] text-[#64748B]">
                                    Memuat aktivitas terbaru...
                                </div>
                            </div>

                            <div class="border-t border-[#E2E8F0] bg-[#F8FAFC] px-4 py-2.5 text-center">
                                <a
                                    href="{{ route('mutasi.index') }}"
                                    class="inline-flex items-center gap-1 text-[12.5px] font-medium text-[#6D28D9] hover:underline"
                                >
                                    <span>Lihat Semua Riwayat Mutasi</span>
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-5 flex items-start gap-2.5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[13px] text-emerald-800" role="alert">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 flex items-start gap-2.5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-[13px] text-red-700" role="alert">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="8" y2="12" />
                        <line x1="12" x2="12.01" y1="16" y2="16" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if (session('warning'))
                <div class="mb-5 flex items-start gap-2.5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-[13px] text-amber-800" role="alert">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3" />
                        <path d="M12 9v4" />
                        <path d="M12 17h.01" />
                    </svg>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        (function () {
            const storageKey = 'vetstock_sidebar_collapsed';
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebar-toggle');
            const backdrop = document.getElementById('sidebar-backdrop');
            const openBtn = document.getElementById('sidebar-open');
            const closeBtn = document.getElementById('sidebar-close');

            function applyCollapsedState(collapsed) {
                if (!sidebar) {
                    return;
                }

                sidebar.dataset.collapsed = collapsed ? 'true' : 'false';

                if (toggleBtn) {
                    toggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                    toggleBtn.setAttribute('aria-label', collapsed ? 'Buka sidebar' : 'Tutup sidebar');
                    toggleBtn.setAttribute('title', collapsed ? 'Buka sidebar' : 'Tutup sidebar');
                }
            }

            try {
                applyCollapsedState(localStorage.getItem(storageKey) === 'true');
            } catch (e) {
                applyCollapsedState(false);
            }

            toggleBtn?.addEventListener('click', function () {
                const nextCollapsed = sidebar?.dataset.collapsed !== 'true';
                applyCollapsedState(nextCollapsed);

                try {
                    localStorage.setItem(storageKey, nextCollapsed ? 'true' : 'false');
                } catch (e) {
                    // Ignore storage errors in restricted browsing modes.
                }
            });

            function openMobileSidebar() {
                sidebar?.classList.remove('-translate-x-[calc(100%+2rem)]');
                backdrop?.classList.remove('hidden');
                document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
            }

            function closeMobileSidebar() {
                sidebar?.classList.add('-translate-x-[calc(100%+2rem)]');
                backdrop?.classList.add('hidden');
                document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
            }

            const activityWrapper = document.getElementById('activity-dropdown-wrapper');
            const activityBtn = document.getElementById('activity-bell-btn');
            const activityPanel = document.getElementById('activity-dropdown-panel');
            const activityBadge = document.getElementById('activity-bell-badge');
            const activityList = document.getElementById('activity-list');

            const activitySeenKey = `vetstock_last_seen_mutasi_id_${activityBtn?.dataset.userId || '0'}`;
            let latestActivityId = 0;

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text ?? '';
                return div.innerHTML;
            }

            function formatQty(value) {
                const rounded = Math.round((Number(value || 0) + Number.EPSILON) * 100) / 100;
                const normalized = Object.is(rounded, -0) ? 0 : rounded;
                const parts = normalized.toFixed(2).split('.');
                const intPart = Number(parts[0]).toLocaleString('en-US');
                const decPart = parts[1].replace(/0+$/, '');
                return decPart ? `${intPart}.${decPart}` : intPart;
            }

            function getLastSeenActivityId() {
                try {
                    return parseInt(localStorage.getItem(activitySeenKey) || '0', 10) || 0;
                } catch (e) {
                    return 0;
                }
            }

            function saveLastSeenActivityId(id) {
                try {
                    localStorage.setItem(activitySeenKey, String(id));
                } catch (e) {
                    // Ignore storage errors in restricted browsing modes.
                }
            }

            function updateActivityBadge(unseenCount) {
                if (!activityBadge) {
                    return;
                }

                if (unseenCount > 0) {
                    activityBadge.textContent = unseenCount > 99 ? '99+' : String(unseenCount);
                    activityBadge.classList.remove('hidden');
                } else {
                    activityBadge.textContent = '';
                    activityBadge.classList.add('hidden');
                }
            }

            function renderActivities(items) {
                if (!activityList) {
                    return;
                }

                if (!items || items.length === 0) {
                    activityList.innerHTML = `
                        <div class="px-4 py-8 text-center">
                            <p class="text-[13px] font-medium text-[#334155]">Belum ada aktivitas</p>
                            <p class="mt-1 text-[11.5px] text-[#64748B]">Transaksi stok masuk &amp; keluar akan tampil otomatis di sini.</p>
                        </div>
                    `;
                    return;
                }

                activityList.innerHTML = items.map(function (item) {
                    const isMasuk = item.tipe === 'masuk';
                    const dotClass = isMasuk
                        ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
                        : 'border-[#DDD6FE] bg-[#F5F3FF] text-[#5B21B6]';
                    const badgeClass = isMasuk
                        ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
                        : 'border-[#DDD6FE] bg-[#F5F3FF] text-[#5B21B6]';
                    const sign = isMasuk ? '+' : '-';
                    const iconSvg = isMasuk
                        ? '<path d="M12 5v14"/><path d="m19 12-7 7-7-7"/>'
                        : '<path d="m5 12 7-7 7 7"/><path d="M12 19V5"/>';
                    const href = item.obat?.url ? escapeHtml(item.obat.url) : '#';

                    return `
                        <a href="${href}" class="flex items-start justify-between gap-3 px-4 py-3 transition-colors hover:bg-[#F8FAFC]">
                            <div class="flex min-w-0 items-start gap-2.5">
                                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full border ${dotClass}">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${iconSvg}</svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-[13px] font-medium text-[#0F172A]">${escapeHtml(item.obat?.nama_obat)}</p>
                                    <p class="truncate text-[11.5px] text-[#64748B]">
                                        ${escapeHtml(item.user?.name)} &middot; <span class="font-mono">${escapeHtml(item.nomor_batch)}</span>
                                    </p>
                                    <p class="mt-0.5 text-[11px] text-[#94A3B8]">${escapeHtml(item.waktu_relatif)}</p>
                                </div>
                            </div>
                            <span class="shrink-0 rounded-full border px-2 py-0.5 text-[10.5px] font-semibold ${badgeClass}">
                                ${sign}${formatQty(item.jumlah)} ${escapeHtml(item.obat?.satuan)}
                            </span>
                        </a>
                    `;
                }).join('');
            }

            async function fetchAktivitasTerbaru() {
                const url = activityBtn?.dataset.activityUrl;
                if (!url) {
                    return;
                }

                try {
                    const response = await fetch(url, {
                        headers: { 'Accept': 'application/json' },
                    });

                    if (!response.ok) {
                        return;
                    }

                    const data = await response.json();
                    const items = Array.isArray(data.items) ? data.items : [];
                    latestActivityId = Number(data.latest_id || 0);

                    renderActivities(items);

                    const isOpen = activityPanel && !activityPanel.classList.contains('hidden');

                    if (isOpen) {
                        if (latestActivityId > 0) {
                            saveLastSeenActivityId(latestActivityId);
                        }
                        updateActivityBadge(0);
                    } else {
                        const lastSeenId = getLastSeenActivityId();
                        const unseenCount = items.filter(function (item) {
                            return Number(item.id) > lastSeenId;
                        }).length;
                        updateActivityBadge(unseenCount);
                    }
                } catch (e) {
                    // Ignore transient polling failures and retry on next interval.
                }
            }

            function closeActivityDropdown() {
                activityPanel?.classList.add('hidden');
                activityBtn?.setAttribute('aria-expanded', 'false');
            }

            activityBtn?.addEventListener('click', function (event) {
                event.stopPropagation();
                const willOpen = activityPanel?.classList.contains('hidden');
                activityPanel?.classList.toggle('hidden', !willOpen);
                activityBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');

                if (willOpen) {
                    if (latestActivityId > 0) {
                        saveLastSeenActivityId(latestActivityId);
                    }
                    updateActivityBadge(0);
                }
            });

            document.addEventListener('click', function (event) {
                if (activityWrapper && !activityWrapper.contains(event.target)) {
                    closeActivityDropdown();
                }
            });

            if (activityBtn) {
                fetchAktivitasTerbaru();
                setInterval(fetchAktivitasTerbaru, 15000);
            }

            openBtn?.addEventListener('click', openMobileSidebar);
            closeBtn?.addEventListener('click', closeMobileSidebar);
            backdrop?.addEventListener('click', closeMobileSidebar);
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeMobileSidebar();
                    closeActivityDropdown();
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
