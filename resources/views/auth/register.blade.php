@extends('layouts.app')

@section('title', 'Daftar | Road to Graduation')

@section('content')

<div class="min-h-[calc(100vh-5rem)] bg-[#F5F6FA] flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md bg-white rounded-[28px] shadow-xl p-8">

        <div class="text-center mb-8">

            <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-[#3563F5] flex items-center justify-center">
                <span class="material-symbols-outlined text-white text-3xl">
                    person_add
                </span>
            </div>

            <h1 class="text-3xl font-bold text-[#26344A]">
                Buat Akun Baru
            </h1>

            <p class="text-sm text-gray-500 mt-2">
                Daftar dan mulai perjalananmu.
            </p>

        </div>

        <form method="POST" action="{{ url('/register') }}" class="space-y-4">

            @csrf

            <div>
                <label class="block text-sm font-semibold text-[#34425D] mb-2">
                    Nama Lengkap
                </label>

                <input type="text" name="name"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       required
                       class="w-full px-4 py-3 rounded-xl border border-[#E5E9F1] bg-[#FAFBFD] outline-none focus:border-[#3563F5]">
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#34425D] mb-2">
                    Email
                </label>

                <input type="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="nama@email.com"
                       required
                       class="w-full px-4 py-3 rounded-xl border border-[#E5E9F1] bg-[#FAFBFD] outline-none focus:border-[#3563F5]">
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#34425D] mb-2">
                    Peminatan
                </label>

                <select name="faculty" required
                        class="w-full px-4 py-3 rounded-xl border border-[#E5E9F1] bg-[#FAFBFD] outline-none focus:border-[#3563F5]">

                    <option value="" disabled selected>Pilih peminatan</option>
                    <option value="ignis">Ignis • Api</option>
                    <option value="aqua">Aqua • Air</option>
                    <option value="aero">Aero • Angin</option>
                    <option value="terra">Terra • Tanah</option>
                    <option value="lumina">Lumina • Cahaya</option>
                    <option value="umbra">Umbra • Bayangan</option>

                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#34425D] mb-2">
                    Kata Sandi
                </label>

                <input type="password" name="password"
                       placeholder="Minimal 8 karakter"
                       minlength="8"
                       required
                       class="w-full px-4 py-3 rounded-xl border border-[#E5E9F1] bg-[#FAFBFD] outline-none focus:border-[#3563F5]">
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#34425D] mb-2">
                    Konfirmasi Kata Sandi
                </label>

                <input type="password" name="password_confirmation"
                       placeholder="Ulangi kata sandi"
                       minlength="8"
                       required
                       class="w-full px-4 py-3 rounded-xl border border-[#E5E9F1] bg-[#FAFBFD] outline-none focus:border-[#3563F5]">
            </div>

            <div class="flex items-start gap-2">

                <input type="checkbox" name="terms" required>

                <span class="text-xs text-gray-500">
                    Saya menyetujui syarat dan ketentuan Road to Graduation.
                </span>

            </div>

            <button type="submit"
                    class="w-full py-3.5 rounded-xl bg-[#3563F5] hover:bg-[#2852D9] text-white font-semibold transition-all">
                Buat Akun
            </button>

        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Sudah memiliki akun?

            <a href="{{ route('login') }}"
               class="font-semibold text-[#3563F5] hover:underline">
                Masuk sekarang
            </a>
        </p>

    </div>

</div>

@endsection