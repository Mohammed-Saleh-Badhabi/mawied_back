<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Models\Room;
use App\Services\RoomService;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    protected RoomService $roomService;


    public function __construct(RoomService $roomService)
    {
        $this->roomService = $roomService;
    }

    public function index(Request $request)
    {

        $rooms = Room::withCount('beds')
            ->search($request->search)
            ->filterByDay($request->day)
            ->filterByTime($request->appointment_time)
            ->filterByInfectious($request->is_infectious)
            ->orderByRaw("FIELD(day, 'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday')")
            ->orderBy('appointment_time', 'asc')
            ->get();

        return view('rooms.index', [
            'pageTitle' => 'الغرف',
            'hedarTitle' => 'إدارة الغرف',
            'rooms' => $rooms
        ]);
    }

    public function create()
    {
        return view('rooms.create', [
            'pageTitle' => 'rooms',
            'hedarTitle' => 'إنشاء غرفة',
        ]);
    }

    public function store(StoreRoomRequest $request)
    {
        $result = $this->roomService->storeRoom($request->validated());
        return redirect()->route('rooms.index')->with('success', $result['message']);
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', [
            'room' => $room,
            'currentBedsCount' => $room->beds()->count(),
        ]);
    }

    public function update(UpdateRoomRequest $request, Room $room)
    {
        $result = $this->roomService->updateRoom($room, $request->validated());

        if (!$result['status']) {
            return back()->with('error', $result['message'])->withInput();
        }

        return redirect()->route('rooms.index')->with('success', $result['message'])->with('timeout', 2000);
    }
    public function destroy(Room $room)
    {
        $result = $this->roomService->deleteRoom($room);

        return redirect()->route('rooms.index')->with($result['status'], $result['message'])->with('timeout', 7000);
    }

    public function exportPDF()
    {
        return $this->roomService->generatePDF();
    }
}
