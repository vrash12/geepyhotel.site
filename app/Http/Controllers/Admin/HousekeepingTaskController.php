<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HousekeepingTask;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;

class HousekeepingTaskController extends Controller
{
    public function index(Request $r)
    {
        $this->authorize('viewAny', HousekeepingTask::class);

        $filters = $r->only(['status','room_id','assignee_id','date']);
        $tasks = HousekeepingTask::with(['room','reservation','assignee'])
            ->filter($filters)
            ->orderByRaw("FIELD(status,'pending','in_progress','done','cancelled')")
            ->orderBy('scheduled_for')
            ->paginate(15)
            ->withQueryString();

        $rooms = Room::orderBy('number')->get(['id','number']);
        $assignees = User::whereIn('role',['receptionist','admin'])->orderBy('name')->get(['id','name']);

        return view('admin.housekeeping.index', compact('tasks','filters','rooms','assignees'));
    }

    public function store(Request $r)
    {
        $this->authorize('create', HousekeepingTask::class);

        $data = $r->validate([
            'room_id'       => ['required','exists:rooms,id'],
            'reservation_id'=> ['nullable','exists:reservations,id'],
            'assignee_id'   => ['nullable','exists:users,id'],
            'type'          => ['required','in:cleaning,inspection,maintenance,laundry,other'],
            'priority'      => ['required','in:low,normal,high'],
            'status'        => ['required','in:pending,in_progress,done,cancelled'],
            'scheduled_for' => ['nullable','date'],
            'title'         => ['nullable','string','max:120'],
            'notes'         => ['nullable','string','max:2000'],
        ]);

        HousekeepingTask::create($data);

        return back()->with('success','Task created');
    }

    public function update(Request $r, HousekeepingTask $task)
    {
        $this->authorize('update', $task);

        $data = $r->validate([
            'status'        => ['sometimes','in:pending,in_progress,done,cancelled'],
            'assignee_id'   => ['sometimes','nullable','exists:users,id'],
            'scheduled_for' => ['sometimes','nullable','date'],
            'title'         => ['sometimes','nullable','string','max:120'],
            'notes'         => ['sometimes','nullable','string','max:2000'],
            'type'          => ['sometimes','in:cleaning,inspection,maintenance,laundry,other'],
            'priority'      => ['sometimes','in:low,normal,high'],
            'started_at'    => ['sometimes','nullable','date'],
            'completed_at'  => ['sometimes','nullable','date'],
        ]);

        $task->update($data);

        return back()->with('success','Task updated');
    }

    public function destroy(HousekeepingTask $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        return back()->with('success','Task deleted');
    }
}
