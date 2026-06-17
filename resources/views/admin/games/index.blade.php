@extends('layouts.app')

@section('content')

<div class="container mx-auto p-10">

    <div class="flex justify-between mb-6">

        <h1 class="text-3xl font-bold">
            Manage Games
        </h1>

        <a href="/admin/games/create"
           class="bg-violet-600 px-4 py-2 rounded">

            Tambah Game

        </a>

    </div>

    <div class="grid grid-cols-4 gap-6">

        @foreach($games as $game)

        <div class="bg-slate-900 rounded-xl p-4">

            @if($game->logo)

                <img
                    src="{{ asset('storage/'.$game->logo) }}"
                    class="h-16 mx-auto">

            @endif

            <h3 class="text-center mt-4">
                {{ $game->name }}
            </h3>

            <div class="mt-4 text-center">

                <a href="/admin/games/{{ $game->id }}/edit">
                    Edit
                </a>

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection