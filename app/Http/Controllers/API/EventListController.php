<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;


class EventListController extends Controller
{

public function eventlist()
{
    $events = Event::all();

    return response()->json([
        'status' => true,
        'data' => $events
    ]);
}
public function eventDetails($id)
{
    $event = Event::select([
        'id', 'event_name', 'event_url', 'image', 'description',
        'duration', 'age', 'materials', 'skills',
        'banner_image', 'banner_heading', 'sub_heading', 'banner_description',
        'created_at', 'updated_at'
    ])->find($id);

    if (!$event) {
        return response()->json([
            'status' => false,
            'message' => 'Event not found'
        ], 404);
    }

    return response()->json([
        'status' => true,
        'data' => $event
    ]);
}
}
