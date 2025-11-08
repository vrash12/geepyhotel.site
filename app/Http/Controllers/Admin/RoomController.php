<?php
// app/Http/Controllers/Admin/RoomController.php
/** Admin Rooms CRUD with image upload (stored in public/rooms). */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $q       = $request->string('q')->toString();
        $type    = $request->string('type')->toString();
        $status  = $request->string('status')->toString();

        $rooms = Room::query()
            ->when($q, fn($qry) => $qry->where(function($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('number', 'like', "%{$q}%");
            }))
            ->when($type, fn($qry) => $qry->where('type', $type))
            ->when($status, fn($qry) => $qry->where('status', $status))
            ->orderBy('number')
            ->paginate(12)
            ->withQueryString();

        return view('admin.rooms.index', compact('rooms','q','type','status'));
    }

    public function create()
    {
        $room = new Room();
        return view('admin.rooms.create', compact('room'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'number'          => ['required','string','max:50','unique:rooms,number'],
            'name'            => ['nullable','string','max:100'],
            'type'            => ['required', Rule::in(Room::TYPES)],
            'capacity'        => ['required','integer','min:1'],
            'price_per_night' => ['required','numeric','min:0'],
            'status'          => ['required', Rule::in(Room::STATUSES)],
            'description'     => ['nullable','string','max:2000'],
            'amenities'       => ['nullable','array'],
            'amenities.*'     => ['string'],
            'photos'          => ['nullable','array'],
            'photos.*'        => ['image','mimes:jpg,jpeg,png,webp','max:4096'],
        ]);

        // store uploaded photos
        $stored = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $path = $file->store('rooms', 'public'); // e.g. rooms/xxxx.jpg
                $stored[] = $path;
            }
        }

        $room = new Room($data);
        if ($stored) {
            $room->photos = $stored;
            $room->main_photo = $stored[0];
        }
        $room->save();

        return redirect()->route('admin.rooms.index')->with('success', 'Room created.');
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $data = $request->validate([
            'number'          => ['required','string','max:50', Rule::unique('rooms','number')->ignore($room->id)],
            'name'            => ['nullable','string','max:100'],
            'type'            => ['required', Rule::in(Room::TYPES)],
            'capacity'        => ['required','integer','min:1'],
            'price_per_night' => ['required','numeric','min:0'],
            'status'          => ['required', Rule::in(Room::STATUSES)],
            'description'     => ['nullable','string','max:2000'],
            'amenities'       => ['nullable','array'],
            'amenities.*'     => ['string'],
            'photos'          => ['nullable','array'],
            'photos.*'        => ['image','mimes:jpg,jpeg,png,webp','max:4096'],
            'delete_photos'   => ['nullable','array'],
            'delete_photos.*' => ['string'],
            'main_photo_pick' => ['nullable','string'],
        ]);

        // existing photos array
        $photos = collect($room->photos ?? []);

        // delete selected old photos
        foreach ($request->input('delete_photos', []) as $old) {
            $photos = $photos->reject(fn($p) => $p === $old)->values();
            if (Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
            if ($room->main_photo === $old) {
                $room->main_photo = null; // will re-pick below
            }
        }

        // add new uploads
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $path = $file->store('rooms', 'public');
                $photos->push($path);
            }
        }

        $room->fill($data);
        $room->photos = $photos->all();

        // main photo pick: either from form or first available
        $pick = $request->string('main_photo_pick')->toString();
        if ($pick && $photos->contains($pick)) {
            $room->main_photo = $pick;
        } elseif (!$room->main_photo && $photos->count()) {
            $room->main_photo = $photos->first();
        }

        $room->save();

        return redirect()->route('admin.rooms.index')->with('success', 'Room updated.');
    }

    public function destroy(Room $room)
    {
        // delete images from storage
        foreach (($room->photos ?? []) as $p) {
            if (Storage::disk('public')->exists($p)) {
                Storage::disk('public')->delete($p);
            }
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')->with('success', 'Room deleted.');
    }
}
