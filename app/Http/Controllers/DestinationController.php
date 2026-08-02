<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = (new Destination())->all();

        return view('destinations.index', compact('destinations'));
    }

    public function show(string $slug)
    {
        $destination = (new Destination())->find($slug);

        if (! $destination) {
            abort(404, 'Lugar turístico no encontrado.');
        }

        return view('destinations.show', compact('destination'));
    }

    public function contact()
    {
        return view('destinations.contact');
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email'],
            'message' => ['required', 'string', 'min:10'],
        ]);

        $requests = [];

        if (Storage::disk('local')->exists('contact_requests.json')) {
            $requests = json_decode(Storage::disk('local')->get('contact_requests.json'), true) ?: [];
        }

        $requests[] = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'message' => $validated['message'],
            'created_at' => now()->toDateTimeString(),
        ];

        Storage::disk('local')->put('contact_requests.json', json_encode($requests, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return redirect()->route('destinations.contact')->with('success', 'Tu solicitud de información fue enviada correctamente.');
    }
}
