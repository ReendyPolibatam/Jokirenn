@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="container mx-auto px-6 py-24">

    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-violet-700 via-indigo-700 to-blue-700">

        <div class="absolute inset-0 bg-black/10"></div>

        <div class="relative p-12 md:p-20">

            <div class="max-w-3xl">

                <span class="inline-flex bg-white/20 backdrop-blur px-4 py-2 rounded-full text-sm">
                    🎮 Premium Gaming Service
                </span>

                <h1 class="mt-8 text-5xl md:text-7xl font-black leading-tight">

                    Jasa Joki Premium

                    <span class="block text-yellow-300">
                        Genshin • HSR • ZZZ • Wuwa
                    </span>

                </h1>

                <p class="mt-6 text-lg text-slate-100 max-w-2xl">

                    Fast Response, Aman, Terpercaya.
                    Bantu selesaikan quest, abyss, farming,
                    exploration, event hingga endgame content.

                </p>

                <div class="flex flex-wrap gap-4 mt-10">

                    <a href="#games"
                        class="bg-white text-slate-900 px-6 py-3 rounded-xl font-semibold hover:scale-105 transition">

                        Lihat Game

                    </a>

                    <a href="https://wa.me/628xxxxxxxxxx"
                        target="_blank"
                        class="bg-green-500 hover:bg-green-600 px-6 py-3 rounded-xl font-semibold">

                        WhatsApp Admin

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- GAME LIST -->
<section id="games" class="container mx-auto px-6 py-12">

    <div class="text-center mb-12">

        <h2 class="text-4xl font-bold">
            Pilih Game
        </h2>

        <p class="text-slate-400 mt-3">
            Pilih game yang ingin kamu gunakan layanannya
        </p>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        @foreach($games as $game)

            <a href="{{ route('games.show', $game->slug) }}"
               class="group bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden hover:border-violet-500 transition duration-300 hover:-translate-y-2">

                <!-- Banner -->
                <div class="h-48 overflow-hidden">

                    @if($game->banner)

                        <img
                            src="{{ asset('storage/'.$game->banner) }}"
                            alt="{{ $game->name }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-500">

                    @else

                        <div class="w-full h-full bg-gradient-to-br from-violet-600 to-blue-600 flex items-center justify-center">

                            <span class="text-xl font-bold text-center px-4">
                                {{ $game->name }}
                            </span>

                        </div>

                    @endif

                </div>

                <div class="p-6">

                    <div class="flex items-center gap-3">

                        @if($game->logo)

                            <img
                                src="{{ asset('storage/'.$game->logo) }}"
                                alt="{{ $game->name }}"
                                class="w-10 h-10 object-contain">

                        @endif

                        <h3 class="font-bold text-lg">
                            {{ $game->name }}
                        </h3>

                    </div>

                    <p class="text-slate-400 mt-3">
                        Lihat seluruh layanan joki tersedia
                    </p>

                    <span class="inline-block mt-4 text-violet-400 group-hover:translate-x-2 transition">
                        Lihat Layanan →
                    </span>

                </div>

            </a>

        @endforeach

    </div>

</section>

<!-- CTA -->
<section class="container mx-auto px-6 py-20">

    <div class="rounded-3xl bg-slate-900 border border-slate-800 p-12 text-center">

        <h2 class="text-4xl font-bold">
            Siap Menyelesaikan Content Lebih Cepat?
        </h2>

        <p class="mt-4 text-slate-400">
            Hubungi admin Jokirenn dan pilih layanan yang kamu butuhkan.
        </p>

        <a href="https://wa.me/628xxxxxxxxxx"
           target="_blank"
           class="inline-block mt-8 bg-violet-600 hover:bg-violet-700 px-8 py-4 rounded-xl font-semibold">

            Hubungi Admin

        </a>

    </div>

</section>

<footer class="border-t border-slate-800">

    <div class="container mx-auto px-6 py-8 text-center text-slate-500">

        © {{ date('Y') }} Jokirenn

        <div class="mt-2">
            Genshin Impact • Honkai Star Rail • Zenless Zone Zero • Wuthering Waves
        </div>

    </div>

</footer>

@endsection