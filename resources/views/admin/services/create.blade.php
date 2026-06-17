@extends('layouts.app')

@section('content')

<div class="container mx-auto p-10">

<form action="/admin/services" method="POST">

    @csrf

    <select name="game_id">

        @foreach($games as $game)

            <option value="{{ $game->id }}">
                {{ $game->name }}
            </option>

        @endforeach

    </select>

    <input type="text" name="title" placeholder="Title">

    <input type="text" name="slug" placeholder="Slug">

    <textarea name="description"></textarea>

    <input type="number" name="price">

    <button type="submit">
        Simpan
    </button>

</form>

</div>

@endsection