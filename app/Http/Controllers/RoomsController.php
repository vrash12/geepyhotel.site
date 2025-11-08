<?php
// app/Http/Controllers/RoomsController.php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomsController extends Controller
{
    public function index(Request $request)
    {
        $type = (string) $request->query('type', '');

        $rooms = Room::query()
            ->where('status', 'available')
            ->when($type !== '', fn ($q) => $q->where('type', $type))
            ->orderBy('number')
            ->paginate(9)               // << paginate instead of get()
            ->withQueryString();        // keep filter in pagination links

        return view('rooms.index', compact('rooms'));
    }
}
