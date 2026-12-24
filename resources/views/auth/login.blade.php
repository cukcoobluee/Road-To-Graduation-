@extends('layouts.app')

@section('title', 'Masuk | Road to Graduation')

@section('content')

<div class="min-h-[calc(100vh-5rem)] bg-[#F5F6FA] flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md bg-white rounded-[28px] shadow-xl p-8">

        <div class="text-center mb-8">

            <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-[#3563F5] flex items-center justify-center">
                <span class="material-symbols-outlined text-white text-3xl">
                    school
                </span>
            </div>

            <h1 class="text-3xl font-bold text-[#26344A]">
                Selamat Datang!
            </h1>

            <p class="text-sm text-gray-500 mt-2">
                Masuk ke akun Road to Graduation.
            </p>

        </div>

        <form method="POST" action="{{ url('/login') }}" class="space-y-5">

            @csrf

            <div>
                <label class="block text-sm font-semibold text-[#34425D] mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email kamu"
                    required
                    class="w-full px-4 py-3 rounded-xl border border-[#E5E9F1] bg-[#FAFBFD] outline-none focus:border-[#3563F5] focus:ring-4 focus:ring-blue-50">
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#34425D] mb-2">
                    Kata Sandi
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan kata sandi"
                    required
                    class="w-full px-4 py-3 rounded-xl border border-[#E5E9F1] bg-[#FAFBFD] outline-none focus:border-[#3563F5] focus:ring-4 focus:ring-blue-50">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="remember" id="remember">

                <label for="remember" class="text-sm text-gray-500">
                    Ingat saya
                </label>
            </div>

            <button type="submit"
                    class="w-full py-3.5 rounded-xl bg-[#3563F5] hover:bg-[#2852D9] text-white font-semibold transition-all">
                Masuk ke Akun
            </button>

        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Belum memiliki akun?

            <a href="{{ route('register') }}"
               class="font-semibold text-[#3563F5] hover:underline">
                Daftar sekarang
            </a>
        </p>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}"
               class="text-sm text-gray-400 hover:text-[#3563F5]">
                Kembali ke Home
            </a>
        </div>

    </div>

</div>

@endsection
