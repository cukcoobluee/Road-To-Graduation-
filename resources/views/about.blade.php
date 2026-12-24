@extends('layouts.app')

@section('title', 'Tentang | Road To Graduation')

@section('content')

@extends('layouts.app')

@section('title', 'Tentang | Road To Graduation')

@section('content')

<div class="min-h-screen bg-[#F5F6FA]">

    <!-- ================= HERO SECTION ================= -->
    <section class="relative overflow-hidden">

        <!-- Background -->
        <div class="absolute inset-0">
            <img
                src="{{ asset('images/home-bg.webp') }}"
                class="w-full h-full object-cover"
                alt="Road To Graduation Background">

            <div class="absolute inset-0 bg-white/75"></div>
        </div>

        <div class="relative z-10 max-w-[1440px] mx-auto px-5 md:px-10 py-20 md:py-28">

            <div class="max-w-3xl mx-auto text-center">

                <span class="inline-flex items-center gap-2 text-xs font-bold text-[#3563F5] bg-blue-50 px-4 py-2 rounded-full mb-6">
                    <span class="material-symbols-outlined text-base">
                        auto_awesome
                    </span>
                    DISCOVER OUR WORLD
                </span>

                <h1 class="text-4xl md:text-6xl font-bold text-[#26344A] tracking-tight leading-tight">
                    About
                    <span class="text-[#3563F5]">Road To Graduation</span>
                </h1>

                <p class="text-gray-600 text-sm md:text-lg mt-6 leading-relaxed max-w-2xl mx-auto">
                    Sebuah permainan board game bertema kehidupan perkuliahan
                    yang mengajak pemain menjelajahi lingkungan kampus,
                    menghadapi berbagai tantangan, mengumpulkan Poin Prestasi,
                    dan berjuang meraih Beasiswa Wisuda Emas.
                </p>

                <div class="flex flex-wrap justify-center gap-3 mt-8">

                    <a href="#about-platform"
                        class="px-6 py-3 rounded-xl bg-[#3563F5] text-white text-sm font-semibold hover:bg-blue-700 transition-all shadow-lg shadow-blue-100">
                        Kenali Permainan
                    </a>

                    <a href="{{ route('card.collection') }}"
                        class="px-6 py-3 rounded-xl bg-white text-[#3563F5] text-sm font-semibold border border-gray-200 hover:border-blue-300 transition-all">
                        Jelajahi Karakter
                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- ================= ABOUT PLATFORM ================= -->
    <section id="about-platform"
        class="max-w-[1440px] mx-auto px-5 md:px-10 py-16 md:py-20">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            <!-- Text -->
            <div>

                <p class="text-xs font-bold text-[#3563F5] uppercase tracking-wider mb-3">
                    About The Game
                </p>

                <h2 class="text-3xl md:text-4xl font-bold text-[#26344A] leading-tight">
                    Mengenal Lebih Dekat
                    <span class="text-[#3563F5]">Road To Graduation</span>
                </h2>

                <p class="text-gray-500 text-sm md:text-base leading-relaxed mt-6">
                    Road To Graduation merupakan permainan board game
                    bertema kehidupan akademik mahasiswa di lingkungan
                    Telkom University. Permainan ini dirancang untuk
                    2 hingga 4 pemain dengan menggunakan papan permainan
                    yang terdiri dari 40 petak.
                </p>

                <p class="text-gray-500 text-sm md:text-base leading-relaxed mt-4">
                    Setiap pemain akan memilih satu dari 24 karakter
                    yang berasal dari 8 fakultas. Pemain kemudian
                    menjelajahi papan kampus dengan melempar dadu,
                    membeli fakultas, mengambil kartu, menyelesaikan misi,
                    serta menghadapi berbagai tantangan selama permainan.
                </p>

                <p class="text-gray-500 text-sm md:text-base leading-relaxed mt-4">
                    Permainan berlangsung melalui tiga babak semester,
                    yaitu Ospek, UTS, dan UAS. Pemain harus menyusun
                    strategi, memanfaatkan kemampuan karakter, serta
                    mengumpulkan Poin Prestasi untuk mencapai Sidang Akhir
                    dan memenangkan Beasiswa Wisuda Emas.
                </p>

                <div class="grid grid-cols-2 gap-4 mt-8">

                    <div class="p-5 bg-white rounded-2xl border border-gray-100 shadow-sm">

                        <span class="material-symbols-outlined text-2xl text-[#3563F5]">
                            school
                        </span>

                        <h3 class="font-bold text-[#26344A] mt-3">
                            Campus Adventure
                        </h3>

                        <p class="text-xs text-gray-500 mt-1">
                            Jelajahi 40 petak permainan di lingkungan kampus.
                        </p>

                    </div>

                    <div class="p-5 bg-white rounded-2xl border border-gray-100 shadow-sm">

                        <span class="material-symbols-outlined text-2xl text-amber-500">
                            emoji_events
                        </span>

                        <h3 class="font-bold text-[#26344A] mt-3">
                            Achievement
                        </h3>

                        <p class="text-xs text-gray-500 mt-1">
                            Kumpulkan 15 Poin Prestasi untuk meraih kemenangan.
                        </p>

                    </div>

                </div>

            </div>


            <!-- Illustration -->
            <div class="relative">

                <div class="absolute inset-5 bg-blue-100 rounded-[2rem] rotate-3"></div>

                <div class="relative bg-white rounded-[2rem] p-4 border border-gray-100 shadow-lg overflow-hidden">

                    <img
                        src="{{ asset('images/home-bg.webp') }}"
                        alt="Dunia Road To Graduation"
                        class="w-full h-[300px] md:h-[390px] object-cover rounded-[1.5rem]">

                    <div class="p-5">

                        <p class="text-xs font-bold text-[#3563F5] uppercase tracking-wider">
                            Welcome to Our World
                        </p>

                        <h3 class="text-xl font-bold text-[#26344A] mt-2">
                            Your Academic Adventure Begins Here.
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Explore the campus, complete missions, build strategies,
                            and compete for the Golden Graduation Scholarship.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- ================= GAME OVERVIEW ================= -->
    <section class="max-w-[1440px] mx-auto px-5 md:px-10 py-16 md:py-20">

        <div class="text-center max-w-2xl mx-auto mb-12">

            <p class="text-xs font-bold text-[#3563F5] uppercase tracking-wider mb-3">
                Game Overview
            </p>

            <h2 class="text-3xl font-bold text-[#26344A]">
                Your Journey to Graduation
            </h2>

            <p class="text-sm text-gray-500 mt-3">
                Jelajahi kampus, hadapi berbagai tantangan, dan
                kumpulkan prestasi untuk mencapai kelulusan terbaik.
            </p>

        </div>


        <!-- Journey Steps -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Step 1 -->
            <div class="relative bg-white p-7 rounded-2xl border border-gray-100 shadow-sm">

                <div class="flex items-center justify-between">

                    <span class="text-4xl font-bold text-blue-100">
                        01
                    </span>

                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-[#3563F5]">
                        <span class="material-symbols-outlined text-2xl">
                            explore
                        </span>
                    </div>

                </div>

                <h3 class="text-lg font-bold text-[#26344A] mt-6">
                    Explore the Campus
                </h3>

                <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                    Jelajahi papan permainan yang terdiri dari 40 petak.
                    Kunjungi berbagai fakultas, Kantin, Spot Bonus,
                    dan tempat lainnya dengan melempar dadu.
                </p>

            </div>


            <!-- Step 2 -->
            <div class="relative bg-white p-7 rounded-2xl border border-gray-100 shadow-sm">

                <div class="flex items-center justify-between">

                    <span class="text-4xl font-bold text-blue-100">
                        02
                    </span>

                    <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-500">
                        <span class="material-symbols-outlined text-2xl">
                            military_tech
                        </span>
                    </div>

                </div>

                <h3 class="text-lg font-bold text-[#26344A] mt-6">
                    Complete Missions
                </h3>

                <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                    Selesaikan kartu Mission, manfaatkan kemampuan
                    karakter, gunakan Item dan Action, serta hadapi
                    persaingan melalui berbagai lomba.
                </p>

            </div>


            <!-- Step 3 -->
            <div class="relative bg-white p-7 rounded-2xl border border-gray-100 shadow-sm">

                <div class="flex items-center justify-between">

                    <span class="text-4xl font-bold text-blue-100">
                        03
                    </span>

                    <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center text-purple-500">
                        <span class="material-symbols-outlined text-2xl">
                            school
                        </span>
                    </div>

                </div>

                <h3 class="text-lg font-bold text-[#26344A] mt-6">
                    Achieve Graduation
                </h3>

                <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                    Kumpulkan minimal 15 Poin Prestasi, kemudian
                    kembali ke Gedung Rektorat untuk mengikuti
                    Sidang Akhir dan memenangkan permainan.
                </p>

            </div>

        </div>


        <!-- Academic Journey -->
        <div class="mt-10 bg-white rounded-2xl border border-gray-100 p-7 md:p-10">

            <div class="max-w-2xl">

                <p class="text-xs font-bold text-[#3563F5] uppercase tracking-wider">
                    Academic Journey
                </p>

                <h3 class="text-2xl font-bold text-[#26344A] mt-2">
                    Melalui Tiga Babak Semester
                </h3>

                <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                    Perjalanan permainan terbagi menjadi tiga babak
                    semester. Setiap babak membawa pemain menghadapi
                    perkembangan aturan permainan dan tantangan yang
                    semakin berat. Aturan global permainan berubah
                    setiap lima ronde.
                </p>

            </div>


            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8">

                <div class="p-5 rounded-xl bg-blue-50 border border-blue-100">

                    <span class="material-symbols-outlined text-2xl text-[#3563F5]">
                        diversity_3
                    </span>

                    <h4 class="font-bold text-[#26344A] mt-3">
                        Ospek
                    </h4>

                    <p class="text-xs text-gray-500 mt-1">
                        Babak awal perjalanan mahasiswa dalam permainan.
                    </p>

                </div>


                <div class="p-5 rounded-xl bg-amber-50 border border-amber-100">

                    <span class="material-symbols-outlined text-2xl text-amber-500">
                        edit_note
                    </span>

                    <h4 class="font-bold text-[#26344A] mt-3">
                        UTS
                    </h4>

                    <p class="text-xs text-gray-500 mt-1">
                        Melanjutkan perjalanan dengan tantangan yang berkembang.
                    </p>

                </div>


                <div class="p-5 rounded-xl bg-purple-50 border border-purple-100">

                    <span class="material-symbols-outlined text-2xl text-purple-500">
                        workspace_premium
                    </span>

                    <h4 class="font-bold text-[#26344A] mt-3">
                        UAS
                    </h4>

                    <p class="text-xs text-gray-500 mt-1">
                        Babak akhir sebelum Sidang Akhir di Gedung Rektorat.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- ================= VISION & MISSION ================= -->
    <section class="bg-white border-y border-gray-100">

        <div class="max-w-[1440px] mx-auto px-5 md:px-10 py-16 md:py-20">

            <div class="text-center mb-12">

                <p class="text-xs font-bold text-[#3563F5] uppercase tracking-wider mb-3">
                    About This Website
                </p>

                <h2 class="text-3xl font-bold text-[#26344A]">
                    Mengenal Website Road To Graduation
                </h2>

            </div>


            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Information -->
                <div class="p-8 md:p-10 rounded-2xl bg-[#F7F8FC] border border-gray-100">

                    <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center text-[#3563F5]">

                        <span class="material-symbols-outlined text-3xl">
                            visibility
                        </span>

                    </div>

                    <h3 class="text-xl font-bold text-[#26344A] mt-6">
                        Game Information
                    </h3>

                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Website Road To Graduation berfungsi sebagai
                        pusat informasi dan ensiklopedia permainan
                        yang membantu pemain mengenal lebih jauh
                        berbagai elemen dalam board game.
                    </p>

                </div>


                <!-- Guide -->
                <div class="p-8 md:p-10 rounded-2xl bg-[#F7F8FC] border border-gray-100">

                    <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-500">

                        <span class="material-symbols-outlined text-3xl">
                            flag
                        </span>

                    </div>

                    <h3 class="text-xl font-bold text-[#26344A] mt-6">
                        Player Guide
                    </h3>

                    <ul class="space-y-4 mt-5">

                        <li class="flex gap-3 text-sm text-gray-500">

                            <span class="material-symbols-outlined text-[#3563F5] text-lg">
                                check_circle
                            </span>

                            Mengenal 24 karakter dari 8 fakultas.
                        </li>

                        <li class="flex gap-3 text-sm text-gray-500">

                            <span class="material-symbols-outlined text-[#3563F5] text-lg">
                                check_circle
                            </span>

                            Memahami empat jenis kartu permainan.
                        </li>

                        <li class="flex gap-3 text-sm text-gray-500">

                            <span class="material-symbols-outlined text-[#3563F5] text-lg">
                                check_circle
                            </span>

                            Mempelajari aturan dan mekanisme permainan.
                        </li>

                        <li class="flex gap-3 text-sm text-gray-500">

                            <span class="material-symbols-outlined text-[#3563F5] text-lg">
                                check_circle
                            </span>

                            Mengetahui strategi dan tujuan permainan.
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </section>


    <!-- ================= ABOUT DEVELOPERS ================= -->
    @php
        $developers = [
            ['ibrahimovic', 'Muhammad Ibrahimovic', 'Lead Developer'],
            ['raffi', 'Raffi As Syauqi', 'Game Writer'],
            ['nazwa', 'Nazwa Firyal Khansa', 'UI/UX Designer'],
            ['qinan', 'Qinan Hermawan', '2D/3D Artist'],
            ['giftalla', 'Giftalla Mauly Faidza', 'Game Programmer'],
            ['helen', 'Helen Angela Patola', 'Game Programmer'],
        ];
    @endphp

    <section class="max-w-[1440px] mx-auto px-5 md:px-10 pt-16 md:pt-20">

        <div class="relative overflow-hidden rounded-[2rem] border-4 border-[#F5D9A8] bg-cover bg-bottom px-4 py-10 md:px-8 md:py-14"
             style="background-image: linear-gradient(rgba(19,48,92,.92), rgba(33,82,140,.8)), url('{{ asset('images/home-bg.webp') }}');">

            <div class="text-center mb-10">
                <h2 class="inline-block rounded-full border-2 border-white bg-[#F8DCAE] px-6 py-2 text-xl md:text-3xl font-bold text-[#0D3565]">
                    ABOUT DEVELOPERS
                </h2>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 justify-items-center">
                @foreach($developers as [$file, $name, $role])
                    <img src="{{ asset('images/developers/' . $file . '.webp') }}"
                         alt="{{ $name }} - {{ $role }}"
                         loading="lazy"
                         class="w-full max-w-[258px] h-auto drop-shadow-xl transition-transform duration-300 hover:-translate-y-2">
                @endforeach
            </div>

        </div>

    </section>


    <!-- ================= CALL TO ACTION ================= -->
    <section class="max-w-[1440px] mx-auto px-5 md:px-10 py-16 md:py-20">

        <div class="relative overflow-hidden bg-[#263F76] rounded-[2rem] px-7 py-12 md:p-14 text-center">

            <!-- Decoration -->
            <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-blue-400/10"></div>
            <div class="absolute -bottom-24 -left-16 w-64 h-64 rounded-full bg-blue-300/10"></div>

            <div class="relative z-10 max-w-2xl mx-auto">

                <span class="material-symbols-outlined text-4xl text-blue-200">
                    auto_awesome
                </span>

                <h2 class="text-2xl md:text-4xl font-bold text-white mt-5">
                    Ready to Start Your Journey?
                </h2>

                <p class="text-sm md:text-base text-blue-100 mt-4 leading-relaxed">
                    Kenali karakter, pelajari strategi, dan temukan
                    berbagai informasi yang akan membantumu dalam
                    perjalanan menuju Beasiswa Wisuda Emas.
                </p>

                <div class="flex flex-wrap justify-center gap-3 mt-8">

                    <a href="{{ route('card.collection') }}"
                        class="px-6 py-3 rounded-xl bg-white text-[#263F76] text-sm font-bold hover:bg-blue-50 transition-all">
                        Explore Characters
                    </a>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection

<div class="min-h-screen bg-[#F5F6FA]">

    <!-- ================= HERO SECTION ================= -->
    <section class="relative overflow-hidden">

        <!-- Background -->
        <div class="absolute inset-0">
            <img
                src="{{ asset('images/home-bg.webp') }}"
                class="w-full h-full object-cover"
                alt="Road To Graduation Background">

            <div class="absolute inset-0 bg-white/75"></div>
        </div>

        <div class="relative z-10 max-w-[1440px] mx-auto px-5 md:px-10 py-20 md:py-28">

            <div class="max-w-3xl mx-auto text-center">

                <span class="inline-flex items-center gap-2 text-xs font-bold text-[#3563F5] bg-blue-50 px-4 py-2 rounded-full mb-6">
                    <span class="material-symbols-outlined text-base">
                        auto_awesome
                    </span>
                    DISCOVER OUR WORLD
                </span>

                <h1 class="text-4xl md:text-6xl font-bold text-[#26344A] tracking-tight leading-tight">
                    About
                    <span class="text-[#3563F5]">Road To Graduation</span>
                </h1>

                <p class="text-gray-600 text-sm md:text-lg mt-6 leading-relaxed max-w-2xl mx-auto">
                    Sebuah permainan board game bertema kehidupan perkuliahan
                    yang mengajak pemain menjelajahi lingkungan kampus,
                    menghadapi berbagai tantangan, mengumpulkan Poin Prestasi,
                    dan berjuang meraih Beasiswa Wisuda Emas.
                </p>

                <div class="flex flex-wrap justify-center gap-3 mt-8">

                    <a href="#about-platform"
                        class="px-6 py-3 rounded-xl bg-[#3563F5] text-white text-sm font-semibold hover:bg-blue-700 transition-all shadow-lg shadow-blue-100">
                        Kenali Permainan
                    </a>

                    <a href="{{ route('card.collection') }}"
                        class="px-6 py-3 rounded-xl bg-white text-[#3563F5] text-sm font-semibold border border-gray-200 hover:border-blue-300 transition-all">
                        Jelajahi Karakter
                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- ================= ABOUT PLATFORM ================= -->
    <section id="about-platform"
        class="max-w-[1440px] mx-auto px-5 md:px-10 py-16 md:py-20">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            <!-- Text -->
            <div>

                <p class="text-xs font-bold text-[#3563F5] uppercase tracking-wider mb-3">
                    About The Game
                </p>

                <h2 class="text-3xl md:text-4xl font-bold text-[#26344A] leading-tight">
                    Mengenal Lebih Dekat
                    <span class="text-[#3563F5]">Road To Graduation</span>
                </h2>

                <p class="text-gray-500 text-sm md:text-base leading-relaxed mt-6">
                    Road To Graduation merupakan permainan board game
                    bertema kehidupan akademik mahasiswa di lingkungan
                    Telkom University. Permainan ini dirancang untuk
                    2 hingga 4 pemain dengan menggunakan papan permainan
                    yang terdiri dari 40 petak.
                </p>

                <p class="text-gray-500 text-sm md:text-base leading-relaxed mt-4">
                    Setiap pemain akan memilih satu dari 24 karakter
                    yang berasal dari 8 fakultas. Pemain kemudian
                    menjelajahi papan kampus dengan melempar dadu,
                    membeli fakultas, mengambil kartu, menyelesaikan misi,
                    serta menghadapi berbagai tantangan selama permainan.
                </p>

                <p class="text-gray-500 text-sm md:text-base leading-relaxed mt-4">
                    Permainan berlangsung melalui tiga babak semester,
                    yaitu Ospek, UTS, dan UAS. Pemain harus menyusun
                    strategi, memanfaatkan kemampuan karakter, serta
                    mengumpulkan Poin Prestasi untuk mencapai Sidang Akhir
                    dan memenangkan Beasiswa Wisuda Emas.
                </p>

                <div class="grid grid-cols-2 gap-4 mt-8">

                    <div class="p-5 bg-white rounded-2xl border border-gray-100 shadow-sm">

                        <span class="material-symbols-outlined text-2xl text-[#3563F5]">
                            school
                        </span>

                        <h3 class="font-bold text-[#26344A] mt-3">
                            Campus Adventure
                        </h3>

                        <p class="text-xs text-gray-500 mt-1">
                            Jelajahi 40 petak permainan di lingkungan kampus.
                        </p>

                    </div>

                    <div class="p-5 bg-white rounded-2xl border border-gray-100 shadow-sm">

                        <span class="material-symbols-outlined text-2xl text-amber-500">
                            emoji_events
                        </span>

                        <h3 class="font-bold text-[#26344A] mt-3">
                            Achievement
                        </h3>

                        <p class="text-xs text-gray-500 mt-1">
                            Kumpulkan 15 Poin Prestasi untuk meraih kemenangan.
                        </p>

                    </div>

                </div>

            </div>


            <!-- Illustration -->
            <div class="relative">

                <div class="absolute inset-5 bg-blue-100 rounded-[2rem] rotate-3"></div>

                <div class="relative bg-white rounded-[2rem] p-4 border border-gray-100 shadow-lg overflow-hidden">

                    <img
                        src="{{ asset('images/home-bg.webp') }}"
                        alt="Dunia Road To Graduation"
                        class="w-full h-[300px] md:h-[390px] object-cover rounded-[1.5rem]">

                    <div class="p-5">

                        <p class="text-xs font-bold text-[#3563F5] uppercase tracking-wider">
                            Welcome to Our World
                        </p>

                        <h3 class="text-xl font-bold text-[#26344A] mt-2">
                            Your Academic Adventure Begins Here.
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Explore the campus, complete missions, build strategies,
                            and compete for the Golden Graduation Scholarship.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- ================= GAME OVERVIEW ================= -->
    <section class="max-w-[1440px] mx-auto px-5 md:px-10 py-16 md:py-20">

        <div class="text-center max-w-2xl mx-auto mb-12">

            <p class="text-xs font-bold text-[#3563F5] uppercase tracking-wider mb-3">
                Game Overview
            </p>

            <h2 class="text-3xl font-bold text-[#26344A]">
                Your Journey to Graduation
            </h2>

            <p class="text-sm text-gray-500 mt-3">
                Jelajahi kampus, hadapi berbagai tantangan, dan
                kumpulkan prestasi untuk mencapai kelulusan terbaik.
            </p>

        </div>


        <!-- Journey Steps -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Step 1 -->
            <div class="relative bg-white p-7 rounded-2xl border border-gray-100 shadow-sm">

                <div class="flex items-center justify-between">

                    <span class="text-4xl font-bold text-blue-100">
                        01
                    </span>

                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-[#3563F5]">
                        <span class="material-symbols-outlined text-2xl">
                            explore
                        </span>
                    </div>

                </div>

                <h3 class="text-lg font-bold text-[#26344A] mt-6">
                    Explore the Campus
                </h3>

                <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                    Jelajahi papan permainan yang terdiri dari 40 petak.
                    Kunjungi berbagai fakultas, Kantin, Spot Bonus,
                    dan tempat lainnya dengan melempar dadu.
                </p>

            </div>


            <!-- Step 2 -->
            <div class="relative bg-white p-7 rounded-2xl border border-gray-100 shadow-sm">

                <div class="flex items-center justify-between">

                    <span class="text-4xl font-bold text-blue-100">
                        02
                    </span>

                    <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-500">
                        <span class="material-symbols-outlined text-2xl">
                            military_tech
                        </span>
                    </div>

                </div>

                <h3 class="text-lg font-bold text-[#26344A] mt-6">
                    Complete Missions
                </h3>

                <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                    Selesaikan kartu Mission, manfaatkan kemampuan
                    karakter, gunakan Item dan Action, serta hadapi
                    persaingan melalui berbagai lomba.
                </p>

            </div>


            <!-- Step 3 -->
            <div class="relative bg-white p-7 rounded-2xl border border-gray-100 shadow-sm">

                <div class="flex items-center justify-between">

                    <span class="text-4xl font-bold text-blue-100">
                        03
                    </span>

                    <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center text-purple-500">
                        <span class="material-symbols-outlined text-2xl">
                            school
                        </span>
                    </div>

                </div>

                <h3 class="text-lg font-bold text-[#26344A] mt-6">
                    Achieve Graduation
                </h3>

                <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                    Kumpulkan minimal 15 Poin Prestasi, kemudian
                    kembali ke Gedung Rektorat untuk mengikuti
                    Sidang Akhir dan memenangkan permainan.
                </p>

            </div>

        </div>


        <!-- Academic Journey -->
        <div class="mt-10 bg-white rounded-2xl border border-gray-100 p-7 md:p-10">

            <div class="max-w-2xl">

                <p class="text-xs font-bold text-[#3563F5] uppercase tracking-wider">
                    Academic Journey
                </p>

                <h3 class="text-2xl font-bold text-[#26344A] mt-2">
                    Melalui Tiga Babak Semester
                </h3>

                <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                    Perjalanan permainan terbagi menjadi tiga babak
                    semester. Setiap babak membawa pemain menghadapi
                    perkembangan aturan permainan dan tantangan yang
                    semakin berat. Aturan global permainan berubah
                    setiap lima ronde.
                </p>

            </div>


            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8">

                <div class="p-5 rounded-xl bg-blue-50 border border-blue-100">

                    <span class="material-symbols-outlined text-2xl text-[#3563F5]">
                        diversity_3
                    </span>

                    <h4 class="font-bold text-[#26344A] mt-3">
                        Ospek
                    </h4>

                    <p class="text-xs text-gray-500 mt-1">
                        Babak awal perjalanan mahasiswa dalam permainan.
                    </p>

                </div>


                <div class="p-5 rounded-xl bg-amber-50 border border-amber-100">

                    <span class="material-symbols-outlined text-2xl text-amber-500">
                        edit_note
                    </span>

                    <h4 class="font-bold text-[#26344A] mt-3">
                        UTS
                    </h4>

                    <p class="text-xs text-gray-500 mt-1">
                        Melanjutkan perjalanan dengan tantangan yang berkembang.
                    </p>

                </div>


                <div class="p-5 rounded-xl bg-purple-50 border border-purple-100">

                    <span class="material-symbols-outlined text-2xl text-purple-500">
                        workspace_premium
                    </span>

                    <h4 class="font-bold text-[#26344A] mt-3">
                        UAS
                    </h4>

                    <p class="text-xs text-gray-500 mt-1">
                        Babak akhir sebelum Sidang Akhir di Gedung Rektorat.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- ================= VISION & MISSION ================= -->
    <section class="bg-white border-y border-gray-100">

        <div class="max-w-[1440px] mx-auto px-5 md:px-10 py-16 md:py-20">

            <div class="text-center mb-12">

                <p class="text-xs font-bold text-[#3563F5] uppercase tracking-wider mb-3">
                    About This Website
                </p>

                <h2 class="text-3xl font-bold text-[#26344A]">
                    Mengenal Website Road To Graduation
                </h2>

            </div>


            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Information -->
                <div class="p-8 md:p-10 rounded-2xl bg-[#F7F8FC] border border-gray-100">

                    <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center text-[#3563F5]">

                        <span class="material-symbols-outlined text-3xl">
                            visibility
                        </span>

                    </div>

                    <h3 class="text-xl font-bold text-[#26344A] mt-6">
                        Game Information
                    </h3>

                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Website Road To Graduation berfungsi sebagai
                        pusat informasi dan ensiklopedia permainan
                        yang membantu pemain mengenal lebih jauh
                        berbagai elemen dalam board game.
                    </p>

                </div>


                <!-- Guide -->
                <div class="p-8 md:p-10 rounded-2xl bg-[#F7F8FC] border border-gray-100">

                    <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-500">

                        <span class="material-symbols-outlined text-3xl">
                            flag
                        </span>

                    </div>

                    <h3 class="text-xl font-bold text-[#26344A] mt-6">
                        Player Guide
                    </h3>

                    <ul class="space-y-4 mt-5">

                        <li class="flex gap-3 text-sm text-gray-500">

                            <span class="material-symbols-outlined text-[#3563F5] text-lg">
                                check_circle
                            </span>

                            Mengenal 24 karakter dari 8 fakultas.
                        </li>

                        <li class="flex gap-3 text-sm text-gray-500">

                            <span class="material-symbols-outlined text-[#3563F5] text-lg">
                                check_circle
                            </span>

                            Memahami empat jenis kartu permainan.
                        </li>

                        <li class="flex gap-3 text-sm text-gray-500">

                            <span class="material-symbols-outlined text-[#3563F5] text-lg">
                                check_circle
                            </span>

                            Mempelajari aturan dan mekanisme permainan.
                        </li>

                        <li class="flex gap-3 text-sm text-gray-500">

                            <span class="material-symbols-outlined text-[#3563F5] text-lg">
                                check_circle
                            </span>

                            Mengetahui strategi dan tujuan permainan.
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </section>


    <!-- ================= ABOUT DEVELOPERS ================= -->
    @php
        $developers = [
            ['ibrahimovic', 'Muhammad Ibrahimovic', 'Lead Developer'],
            ['raffi', 'Raffi As Syauqi', 'Game Writer'],
            ['nazwa', 'Nazwa Firyal Khansa', 'UI/UX Designer'],
            ['qinan', 'Qinan Hermawan', '2D/3D Artist'],
            ['giftalla', 'Giftalla Mauly Faidza', 'Game Programmer'],
            ['helen', 'Helen Angela Patola', 'Game Programmer'],
        ];
    @endphp

    <section class="max-w-[1440px] mx-auto px-5 md:px-10 pt-16 md:pt-20">

        <div class="relative overflow-hidden rounded-[2rem] border-4 border-[#F5D9A8] bg-cover bg-bottom px-4 py-10 md:px-8 md:py-14"
             style="background-image: linear-gradient(rgba(19,48,92,.92), rgba(33,82,140,.8)), url('{{ asset('images/home-bg.webp') }}');">

            <div class="text-center mb-10">
                <h2 class="inline-block rounded-full border-2 border-white bg-[#F8DCAE] px-6 py-2 text-xl md:text-3xl font-bold text-[#0D3565]">
                    ABOUT DEVELOPERS
                </h2>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 justify-items-center">
                @foreach($developers as [$file, $name, $role])
                    <img src="{{ asset('images/developers/' . $file . '.webp') }}"
                         alt="{{ $name }} - {{ $role }}"
                         loading="lazy"
                         class="w-full max-w-[258px] h-auto drop-shadow-xl transition-transform duration-300 hover:-translate-y-2">
                @endforeach
            </div>

        </div>

    </section>


    <!-- ================= CALL TO ACTION ================= -->
    <section class="max-w-[1440px] mx-auto px-5 md:px-10 py-16 md:py-20">

        <div class="relative overflow-hidden bg-[#263F76] rounded-[2rem] px-7 py-12 md:p-14 text-center">

            <!-- Decoration -->
            <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-blue-400/10"></div>
            <div class="absolute -bottom-24 -left-16 w-64 h-64 rounded-full bg-blue-300/10"></div>

            <div class="relative z-10 max-w-2xl mx-auto">

                <span class="material-symbols-outlined text-4xl text-blue-200">
                    auto_awesome
                </span>

                <h2 class="text-2xl md:text-4xl font-bold text-white mt-5">
                    Ready to Start Your Journey?
                </h2>

                <p class="text-sm md:text-base text-blue-100 mt-4 leading-relaxed">
                    Kenali karakter, pelajari strategi, dan temukan
                    berbagai informasi yang akan membantumu dalam
                    perjalanan menuju Beasiswa Wisuda Emas.
                </p>

                <div class="flex flex-wrap justify-center gap-3 mt-8">

                    <a href="{{ route('card.collection') }}"
                        class="px-6 py-3 rounded-xl bg-white text-[#263F76] text-sm font-bold hover:bg-blue-50 transition-all">
                        Explore Characters
                    </a>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection