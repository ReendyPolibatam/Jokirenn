@extends('layouts.app')

@section('content')

<div class="container mx-auto p-10">

<form
    action="/admin/games"
    method="POST"
    enctype="multipart/form-data">

    @csrf

    <input
        type="text"
        name="name"
        placeholder="Nama Game"
        class="border p-3 w-full mb-4">

    <label>Logo</label>

    <input
        type="file"
        name="logo"
        class="mb-4">

    <label>Banner</label>

    <input
        type="file"
        name="banner"
        class="mb-4">

    <button
        class="bg-violet-600 px-5 py-3 rounded">

        Simpan

    </button>

</form>

</div>

@endsection