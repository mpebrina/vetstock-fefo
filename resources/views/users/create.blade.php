@extends('layouts.app')

@section('title', 'Tambah User')

@section('breadcrumb')
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <a href="{{ route('users.index') }}" class="shrink-0 hover:text-[#6D28D9]">Manajemen User</a>
    <svg class="h-3.5 w-3.5 shrink-0 text-[#CBD5E1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m9 18 6-6-6-6" />
    </svg>
    <span class="truncate font-medium text-[#334155]">Tambah</span>
@endsection

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-5 sm:mb-6">
            <h1 class="text-xl font-semibold tracking-tight text-[#0F172A] sm:text-2xl">Tambah User Baru</h1>
            <p class="mt-1 text-[13px] text-[#64748B] sm:text-[13.5px]">Buat akun akses baru untuk Manager atau Staff Admin VetStock.</p>
        </div>

        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5 sm:rounded-3xl sm:p-8">
            <form method="POST" action="{{ route('users.store') }}" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            placeholder="Contoh: drh. Sinta Dewi"
                            class="block w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-[13.5px] text-[#0F172A] focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15"
                        >
                        @error('name')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            placeholder="nama@vetstock.com"
                            class="block w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-[13.5px] text-[#0F172A] focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="role" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Role Akses <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="role"
                            name="role"
                            required
                            class="block w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-[13.5px] text-[#0F172A] focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15"
                        >
                            <option value="staff_admin" @selected(old('role', 'staff_admin') === 'staff_admin')>Staff Admin</option>
                            <option value="manager" @selected(old('role') === 'manager')>Manager</option>
                        </select>
                        @error('role')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-end pb-1">
                        <label for="is_active" class="inline-flex cursor-pointer items-center gap-2.5 text-[13px] font-medium text-[#334155] select-none">
                            <input
                                id="is_active"
                                name="is_active"
                                type="checkbox"
                                value="1"
                                @checked(old('is_active', '1'))
                                class="h-4 w-4 rounded border-[#CBD5E1] accent-[#6D28D9]"
                            >
                            <span>Akun aktif (dapat login)</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="password" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            placeholder="Minimal 8 karakter"
                            class="block w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-[13.5px] text-[#0F172A] focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15"
                        >
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-[13px] font-medium text-[#334155]">
                            Konfirmasi Password <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            placeholder="Ulangi password"
                            class="block w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-[13.5px] text-[#0F172A] focus:border-[#6D28D9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6D28D9]/15"
                        >
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-2.5 border-t border-[#E2E8F0] pt-5 sm:flex-row sm:items-center sm:justify-end">
                    <a
                        href="{{ route('users.index') }}"
                        class="inline-flex w-full items-center justify-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2.5 text-[13px] font-medium text-[#475569] hover:bg-[#F8FAFC] sm:w-auto sm:py-2"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-full bg-[#6D28D9] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-[#5B21B6] sm:w-auto sm:py-2"
                    >
                        Simpan User
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
