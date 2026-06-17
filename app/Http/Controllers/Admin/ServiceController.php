<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Game;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with('game')->latest()->get();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        $games = Game::all();

        return view('admin.services.create', compact('games'));
    }

    public function store(Request $request)
    {
        Service::create($request->all());

        return redirect('/admin/services');
    }

    public function edit(Service $service)
    {
        $games = Game::all();

        return view('admin.services.edit', compact('service','games'));
    }

    public function update(Request $request, Service $service)
    {
        $service->update($request->all());

        return redirect('/admin/services');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return back();
    }
}