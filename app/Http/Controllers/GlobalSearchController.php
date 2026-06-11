<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PatientInfo;
use App\Models\Room;
use App\Models\User;

class GlobalSearchController extends Controller
{
    public function index(Request $request)
    {
        $term = $request->input('search');

        if (!$term) {
            return back();
        }

        $patients = PatientInfo::whereHas('user', function ($query) use ($term) {
            $query->where('name', 'like', '%' . $term . '%')
                ->orWhere('phone_number', 'like', '%' . $term . '%');
        })->get();


        $rooms = Room::where('room_number', 'like', '%' . $term . '%')->get();


        $nurses = User::where('role', 'nurse')
            ->where(function ($query) use ($term) {
                $query->where('name', 'like', '%' . $term . '%')
                    ->orWhere('phone_number', 'like', '%' . $term . '%');
            })->get();

        return view('search.results', compact('term', 'patients', 'rooms', 'nurses'));
    }
}
