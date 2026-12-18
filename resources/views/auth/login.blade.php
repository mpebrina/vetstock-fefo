<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — VetStock</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8FAFC] font-sans text-[#0F172A] antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-8 sm:px-6 sm:py-12">
        <div class="w-full max-w-[420px]">
            {{-- UVentra-Style Circular Brand Header --}}
            <div class="mb-7 flex flex-col items-center text-center">
                <div class="mb-3.5 flex h-12 w-12 items-center justify-center rounded-full bg-[#6D28D9] text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M11 2a2 2 0 0 0-2 2v5H4a2 2 0 0 0-2 2v2c0 1.1.9 2 2 2h5v5c0 1.1.9 2 2 2h2a2 2 0 0 0 2-2v-5h5a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2h-5V4a2 2 0 0 0-2-2h-2z" />
                    </svg>
                </div>
                <h1 class="text-xl font-semibold tracking-tight text-[#0F172A]">VetStock</h1>
                <p class="mt-1 text-[13px] text-[#64748B]">Sistem Informasi Persediaan Obat Hewan (FEFO)</p>
            </div>

            {{-- Soft-Rounded Flat Card (24px radius, 1px solid #E2E8F0) --}}
            <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-8">
                <div class="mb-6">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-3 py-1 text-[11px] font-medium text-[#6D28D9]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#6D28D9]"></span>
                        PT Royal Purple Indonesia
                    </span>
                    <h2 class="mt-3 text-lg font-semibold tracking-tight text-[#0F172A]">Selamat Datang Kembali</h2>
                    <p class="mt-1 text-[13px] text-[#64748B]">Masuk dengan akun Anda untuk mengelola stok obat hewan.</p>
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

                @if ($errors->any())
                    <div class="mb-5 flex items-start gap-2.5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-[13px] text-red-700" role="alert">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="8" y2="12" />
                            <line x1="12" x2="12.01" y1="16" y2="16" />
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-4" novalidate>
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Email
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#94A3B8]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                            </div>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="email"
                                placeholder="nama@vetstock.com"
                                @class([
                                    'block w-full rounded-xl border py-2.5 pr-3.5 pl-10 text-[13.5px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                    'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('email'),
                                    'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('email'),
                                ])
                            >
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password + Toggle Show/Hide --}}
                    <div>
                        <label for="password" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Password
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#94A3B8]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                            </div>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                @class([
                                    'block w-full rounded-xl border py-2.5 pr-10.5 pl-10 text-[13.5px] text-[#0F172A] placeholder:text-[#94A3B8] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                    'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/15' => $errors->has('password'),
                                    'border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#CBD5E1] focus:border-[#6D28D9] focus:ring-[#6D28D9]/15' => ! $errors->has('password'),
                                ])
                            >
                            <button
                                type="button"
                                id="toggle-password"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3.5 text-[#94A3B8] transition-colors hover:text-[#475569] focus:outline-none"
                            >
                                <svg id="icon-eye-show" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg id="icon-eye-hide" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
                                    <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                                    <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
                                    <path d="m2 2 20 20" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Ingat Saya --}}
                    <div class="pt-0.5">
                        <label for="remember" class="inline-flex cursor-pointer items-center gap-2 text-[13px] text-[#475569] select-none">
                            <input
                                id="remember"
                                name="remember"
                                type="checkbox"
                                value="1"
                                @checked(old('remember'))
                                class="h-4 w-4 rounded border-[#CBD5E1] accent-[#6D28D9] focus:ring-[#6D28D9]"
                            >
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    {{-- Submit Pill Button --}}
                    <button
                        type="submit"
                        class="mt-2 flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-[#6D28D9] px-5 py-2.5 text-[13.5px] font-medium text-white transition-colors hover:bg-[#5B21B6] focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/30 focus:ring-offset-1"
                    >
                        <span>Masuk</span>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </button>
                </form>
            </div>

            <p class="mt-6 text-center text-xs text-[#94A3B8]">
                &copy; {{ date('Y') }} VetStock &middot; PT Royal Purple Indonesia
            </p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('toggle-password');
            const eyeShow = document.getElementById('icon-eye-show');
            const eyeHide = document.getElementById('icon-eye-hide');

            if (!passwordInput || !toggleButton) {
                return;
            }

            toggleButton.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';

                eyeShow.classList.toggle('hidden', isPassword);
                eyeHide.classList.toggle('hidden', !isPassword);

                toggleButton.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
                toggleButton.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
            });
        });
    </script>
</body>
</html>
