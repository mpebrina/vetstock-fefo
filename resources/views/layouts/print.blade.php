<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laporan Resmi') — PT Royal Purple Indonesia</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            body {
                background: #FFFFFF !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
            .print-sheet {
                border: none !important;
                border-radius: 0 !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }
            .signature-block {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-[#F8FAFC] font-sans text-[#0F172A] antialiased">
    {{-- Action Bar (Hidden on Print) --}}
    <div class="no-print sticky top-0 z-20 border-b border-[#E2E8F0] bg-white px-4 py-3">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-2">
            <a
                href="@yield('back_url', route('laporan.index'))"
                class="inline-flex items-center gap-1.5 rounded-full border border-[#E2E8F0] bg-white px-4 py-1.5 text-[13px] font-medium text-[#475569] hover:bg-[#F8FAFC] hover:text-[#0F172A]"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                <span>Kembali ke Laporan</span>
            </a>

            <button
                type="button"
                onclick="window.print()"
                class="inline-flex cursor-pointer items-center gap-2 rounded-full bg-[#6D28D9] px-5 py-1.5 text-[13px] font-medium text-white hover:bg-[#5B21B6]"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                    <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6" />
                    <rect x="6" y="14" width="12" height="8" rx="1" />
                </svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    {{-- Official Printable Document Sheet --}}
    <div class="mx-auto my-6 max-w-5xl px-4 sm:px-6 print:my-0 print:px-0">
        <div class="print-sheet rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-10">
            {{-- Kop Surat Resmi PT Royal Purple Indonesia --}}
            <header class="mb-6 border-b-2 border-[#0F172A] pb-5">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div class="flex items-center gap-3.5">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#6D28D9] text-white">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M11 2a2 2 0 0 0-2 2v5H4a2 2 0 0 0-2 2v2c0 1.1.9 2 2 2h5v5c0 1.1.9 2 2 2h2a2 2 0 0 0 2-2v-5h5a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2h-5V4a2 2 0 0 0-2-2h-2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-semibold tracking-widest text-[#6D28D9] uppercase">VetStock &middot; Sistem Informasi Persediaan Obat Hewan</p>
                            <h1 class="text-lg font-bold tracking-tight text-[#0F172A] sm:text-xl">PT ROYAL PURPLE INDONESIA</h1>
                            <p class="text-[12px] text-[#64748B]">Monitoring Persediaan &amp; Kedaluwarsa Obat Hewan Berbasis Algoritma FEFO</p>
                        </div>
                    </div>

                    <div class="text-left text-[12px] text-[#475569] sm:text-right">
                        <p class="font-semibold text-[#0F172A]">@yield('report_code', 'DOK-VETSTOCK')</p>
                        <p>Dicetak: {{ now()->format('d M Y, H:i') }} WIB</p>
                        <p>Oleh: {{ auth()->user()?->name }}</p>
                    </div>
                </div>
            </header>

            {{-- Report Title & Meta --}}
            <div class="mb-6">
                <h2 class="text-lg font-bold text-[#0F172A]">@yield('report_title')</h2>
                @hasSection('report_meta')
                    <p class="mt-1 text-[12.5px] text-[#475569]">@yield('report_meta')</p>
                @endif
            </div>

            {{-- Report Body --}}
            @yield('content')

            {{-- Official Manager Signature Block --}}
            <div class="signature-block mt-10 flex justify-end">
                <div class="w-60 text-center text-[12.5px]">
                    <p class="text-[#475569]">Mengetahui,</p>
                    <p class="font-semibold text-[#0F172A]">Manager Persediaan</p>
                    <div class="h-16"></div>
                    <p class="border-t border-[#0F172A] pt-1 font-semibold text-[#0F172A]">{{ auth()->user()?->name }}</p>
                    <p class="text-[11px] text-[#64748B]">PT Royal Purple Indonesia</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
