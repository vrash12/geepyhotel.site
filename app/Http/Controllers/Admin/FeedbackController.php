<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    // Simple review list for staff
    public function index(Request $request)
    {
        $this->authorize('viewAny', Feedback::class);

        $query = Feedback::query()
            ->with(['reservation.room', 'reservation.user'])
            ->latest();

        if ($request->filled('rating')) {
            $query->where('rating', (int)$request->integer('rating'));
        }
        if ($request->filled('recommend')) {
            $query->where('recommend', (bool)$request->boolean('recommend'));
        }

        $feedback = $query->paginate(15)->withQueryString();

        return view('admin.feedback.index', compact('feedback'));
    }

    public function show(Feedback $feedback)
    {
        $this->authorize('view', $feedback);

        $feedback->load(['reservation.room', 'reservation.user']);

        return view('admin.feedback.show', compact('feedback'));
    }
}
