@extends('layouts.app')

@section('content')

<div class="container mx-auto p-10">

    <div class="flex justify-between mb-6">

        <h1 class="text-3xl font-bold">
            Service Management
        </h1>

        <a href="/admin/services/create"
           class="bg-violet-600 px-4 py-2 rounded">

            Tambah Service

        </a>

    </div>

    <table class="w-full">

        <thead>

            <tr>
                <th>Game</th>
                <th>Service</th>
                <th>Price</th>
                <th>Aksi</th>
            </tr>

        </thead>

        <tbody>

            @foreach($services as $service)

            <tr>

                <td>{{ $service->game->name }}</td>
                <td>{{ $service->title }}</td>
                <td>Rp {{ number_format($service->price,0,',','.') }}</td>

                <td>

                    <a href="/admin/services/{{ $service->id }}/edit">
                        Edit
                    </a>

                    <form action="/admin/services/{{ $service->id }}"
                          method="POST"
                          class="inline">

                        @csrf
                        @method('DELETE')

                        <button type="submit">
                            Hapus
                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection