@extends('layouts.app')

@section('title', 'Road To Graduation | Your Academic Companion')

@section('content')

<div class="min-h-[calc(100vh-5rem)] bg-[#F5F7FC] flex items-center justify-center px-4 py-8 lg:py-12 relative overflow-hidden">

    {{-- BACKGROUND DECORATION --}}
    <div class="absolute -top-32 -right-20 w-96 h-96 bg-blue-100/70 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -left-20 w-96 h-96 bg-indigo-100/60 rounded-full blur-3xl pointer-events-none"></div>

    {{-- MAIN CONTAINER --}}
    <div class="relative z-10 w-full max-w-6xl bg-white rounded-[28px] shadow-[0_20px_70px_rgba(35,70,130,0.10)] border border-white overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        {{-- ========================================= --}}
        {{-- LEFT PANEL --}}
        {{-- ========================================= --}}

        <div class="lg:col-span-5 bg-gradient-to-br from-[#EEF3FF] via-[#EAF0FF] to-[#DDE7FF] p-8 sm:p-10 lg:p-12 flex flex-col justify-between relative overflow-hidden min-h-[380px] lg:min-h-[700px]">

            {{-- DECORATION --}}
            <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-white/40 pointer-events-none"></div>
            <div class="absolute -bottom-28 -left-20 w-80 h-80 rounded-full bg-blue-200/30 pointer-events-none"></div>

            {{-- BRAND --}}
            <div class="relative z-10">

                <div class="flex items-center gap-3 mb-12">

                    <div class="w-12 h-12 rounded-2xl bg-[#3563F5] flex items-center justify-center shadow-lg shadow-blue-200">

                        <span class="material-symbols-outlined text-white text-3xl">
                            school
                        </span>

                    </div>

                    <div>
                        <h1 class="text-xl font-bold text-[#3563F5] leading-tight">
                            Road to<br>Graduation
                        </h1>
                    </div>

                </div>

                {{-- HEADLINE --}}
                <div class="max-w-sm">

                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/80 text-[#3563F5] text-xs font-semibold mb-5">

                        <span class="w-2 h-2 rounded-full bg-[#3563F5]"></span>

                        Your Academic Companion

                    </span>

                    <h2 class="text-3xl sm:text-4xl font-bold text-[#25334D] leading-tight">
                        Your Journey to
                        <span class="text-[#3563F5]">Graduation</span>
                        Starts Here.
                    </h2>

                    <p class="text-sm sm:text-base text-[#71809B] leading-relaxed mt-5">
                        Jelajahi perjalanan akademikmu melalui sebuah permainan.
                        Kumpulkan kartu, selesaikan tantangan, dan raih prestasi
                        untuk mencapai kelulusan.
                    </p>

                </div>

                {{-- FEATURES --}}
                <div class="mt-10 space-y-5">

                    {{-- FEATURE 1 --}}
                    <div class="flex items-center gap-4">

                        <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center shadow-sm shrink-0">

                            <span class="material-symbols-outlined text-[#3563F5] text-xl">
                                menu_book
                            </span>

                        </div>

                        <div>

                            <h3 class="text-sm font-semibold text-[#34425D]">
                                Game Guides
                            </h3>

                            <p class="text-xs text-[#8794AA] mt-1">
                                Pelajari panduan dan aturan permainan.
                            </p>

                        </div>

                    </div>

                    {{-- FEATURE 2 --}}
                    <div class="flex items-center gap-4">

                        <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center shadow-sm shrink-0">

                            <span class="material-symbols-outlined text-[#3563F5] text-xl">
                                style
                            </span>

                        </div>

                        <div>

                            <h3 class="text-sm font-semibold text-[#34425D]">
                                Card Collection
                            </h3>

                            <p class="text-xs text-[#8794AA] mt-1">
                                Kumpulkan dan jelajahi berbagai kartu.
                            </p>

                        </div>

                    </div>

                    {{-- FEATURE 3 --}}
                    <div class="flex items-center gap-4">

                        <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center shadow-sm shrink-0">

                            <span class="material-symbols-outlined text-[#3563F5] text-xl">
                                emoji_events
                            </span>

                        </div>

                        <div>

                            <h3 class="text-sm font-semibold text-[#34425D]">
                                Academic Achievement
                            </h3>

                            <p class="text-xs text-[#8794AA] mt-1">
                                Raih prestasi terbaik dalam perjalananmu.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            {{-- BOTTOM BRANDING --}}
            <div class="relative z-10 mt-10 pt-5 border-t border-blue-200/70 flex items-center justify-between">

                <p class="text-xs text-[#8290AA]">
                    Your journey, your achievement.
                </p>

                <span class="text-xs font-semibold text-[#3563F5]">
                    RTG.
                </span>

            </div>

            <span class="material-symbols-outlined absolute -bottom-8 -right-5 text-[170px] text-white/40 pointer-events-none">
                school
            </span>

        </div>

        {{-- ========================================= --}}
        {{-- RIGHT PANEL --}}
        {{-- ========================================= --}}

        <div class="lg:col-span-7 p-7 sm:p-10 lg:p-12 flex flex-col justify-center bg-white">

            {{-- ERROR NOTIFICATION --}}
            @if ($errors->any())

                <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">

                    <div class="flex items-start gap-2">

                        <span class="material-symbols-outlined text-xl">
                            error
                        </span>

                        <div>

                            <p class="font-semibold mb-1">
                                Terjadi kesalahan
                            </p>

                            @foreach ($errors->all() as $error)

                                <p>{{ $error }}</p>

                            @endforeach

                        </div>

                    </div>

                </div>

            @endif

            {{-- LOGIN SECTION --}}
            {{-- ========================================= --}}

            <div id="section-login">

                <div class="mb-7">

                    <span class="text-xs font-semibold text-[#3563F5] tracking-wider uppercase">
                        Admin Area
                    </span>

                    <h2 class="text-3xl font-bold text-[#26344A] mt-2">
                        Login Admin
                    </h2>

                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                        Halaman ini khusus admin untuk mengelola konten.
                    </p>

                </div>

                <form
                    action="{{ route('login.process') }}"
                    method="POST"
                    class="space-y-5">

                    @csrf

                    {{-- EMAIL --}}
                    <div>

                        <label for="login-email" class="block text-sm font-semibold text-[#34425D] mb-2">
                            Email
                        </label>

                        <div class="relative">

                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xl pointer-events-none">
                                mail
                            </span>

                            <input
                                id="login-email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email kamu"
                                required
                                autocomplete="email"
                                class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-[#E5E9F1] bg-[#FAFBFD] text-sm text-gray-700 placeholder:text-gray-400 outline-none transition-all focus:border-[#3563F5] focus:bg-white focus:ring-4 focus:ring-blue-50">

                        </div>

                    </div>

                    {{-- PASSWORD --}}
                    <div>

                        <label for="login-password" class="block text-sm font-semibold text-[#34425D] mb-2">
                            Kata Sandi
                        </label>

                        <div class="relative">

                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xl pointer-events-none">
                                lock
                            </span>

                            <input
                                id="login-password"
                                name="password"
                                type="password"
                                placeholder="Masukkan kata sandi"
                                required
                                autocomplete="current-password"
                                class="w-full pl-12 pr-12 py-3.5 rounded-xl border border-[#E5E9F1] bg-[#FAFBFD] text-sm text-gray-700 placeholder:text-gray-400 outline-none transition-all focus:border-[#3563F5] focus:bg-white focus:ring-4 focus:ring-blue-50">

                            <button
                                type="button"
                                aria-label="Tampilkan kata sandi"
                                onclick="togglePasswordVisibility('login-password', this)"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#3563F5]">

                                <span class="material-symbols-outlined text-xl">
                                    visibility
                                </span>

                            </button>

                        </div>

                    </div>

                    {{-- REMEMBER ME --}}
                    <div class="flex items-center">

                        <input
                            id="remember"
                            name="remember"
                            value="1"
                            type="checkbox"
                            class="w-4 h-4 rounded border-gray-300 text-[#3563F5] focus:ring-[#3563F5]">

                        <label for="remember" class="ml-2 text-sm text-gray-500 cursor-pointer">
                            Ingat saya
                        </label>

                    </div>

                    {{-- LOGIN BUTTON --}}
                    <button
                        type="submit"
                        class="w-full py-3.5 rounded-xl bg-[#3563F5] hover:bg-[#2852D9] text-white font-semibold text-sm shadow-lg shadow-blue-100 transition-all active:scale-[0.98] flex items-center justify-center gap-2">

                        Masuk ke Akun

                        <span class="material-symbols-outlined text-lg">
                            arrow_forward
                        </span>

                    </button>

                </form>

            </div>

            {{-- SECURITY FOOTER --}}
            <div class="mt-8 pt-5 border-t border-gray-100 flex items-center justify-center gap-2">

                <span class="material-symbols-outlined text-[#3563F5] text-base">
                    verified_user
                </span>

                <span class="text-xs text-gray-400">
                    Road To Graduation &copy; {{ date('Y') }}
                </span>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>

    // =========================================
    // =========================================
    // TOGGLE PASSWORD VISIBILITY
    // =========================================

    function togglePasswordVisibility(inputId, buttonEl) {

        const input = document.getElementById(inputId);
        const icon = buttonEl.querySelector('.material-symbols-outlined');

        if (input.type === 'password') {

            input.type = 'text';
            icon.textContent = 'visibility_off';

            buttonEl.setAttribute('aria-label', 'Sembunyikan kata sandi');

        } else {

            input.type = 'password';
            icon.textContent = 'visibility';

            buttonEl.setAttribute('aria-label', 'Tampilkan kata sandi');

        }

    }


    // =========================================
</script>

@endpush