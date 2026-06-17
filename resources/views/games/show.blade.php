@extends('layouts.app')

@section('content')

<div class="container mx-auto px-6 py-16">

    <!-- Back Button -->
    <a href="{{ route('home') }}"
       class="inline-flex items-center text-slate-400 hover:text-white mb-8">
        ← Kembali ke Home
    </a>

    <!-- Banner -->
    @if($game->banner)

        <div class="mb-10 overflow-hidden rounded-3xl">

            <img
                src="{{ asset('storage/'.$game->banner) }}"
                alt="{{ $game->name }}"
                class="w-full h-72 md:h-96 object-cover">

        </div>

    @endif

    <!-- Header -->
    <div class="mb-12">

        <h1 class="text-4xl md:text-5xl font-bold">
            {{ $game->name }}
        </h1>

        <p class="text-slate-400 mt-3">
            Pilih layanan yang ingin kamu order.
        </p>

    </div>

    <!-- Service List -->
    <div class="grid gap-6">

        @forelse($game->services as $service)

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 hover:border-violet-500 transition">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                    <div>

                        <h3 class="text-xl font-bold">
                            {{ $service->title }}
                        </h3>

                        <p class="text-slate-400 mt-2">
                            {{ $service->description }}
                        </p>

                    </div>

                    <div class="md:text-right">

                        <div class="text-2xl font-bold text-violet-400">
                            Rp {{ number_format($service->price, 0, ',', '.') }}
                        </div>

                        <a
                            href="https://wa.me/6282176465693?text={{ urlencode('Halo Admin Jokirenn,%0A%0ASaya ingin order:%0A%0AGame: '.$game->name.'%0ALayanan: '.$service->title.'%0AHarga: Rp '.number_format($service->price,0,',','.')) }}"
                            target="_blank"
                            class="inline-block mt-4 bg-green-600 hover:bg-green-700 px-5 py-3 rounded-xl font-semibold transition">

                            Order via WhatsApp

                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-10 text-center">

                <h3 class="text-xl font-semibold">
                    Belum Ada Layanan
                </h3>

                <p class="text-slate-400 mt-2">
                    Admin belum menambahkan layanan untuk game ini.
                </p>

            </div>

        @endforelse

    </div>

</div>

@endsection