<?php

namespace App\Services;

use App\Models\User;
use App\Models\Room;
use App\Models\PatientInfo;

class DashboardService
{
    /**
     * جلب جميع إحصائيات لوحة التحكم
     */
    public function getStatistics(): array
    {
       
        $infectedPatients = PatientInfo::where('is_infectious', true)->count();
        $uninfectedPatients = PatientInfo::where('is_infectious', false)->count();

        return [

            'requests'               => User::where('is_active', false)->where('role', 'patient')->latest()->get(),


            'nursesCount'            => User::nurses()->count(),
            'activeNursesCount'      => User::nurses()->where('is_active', true)->count(),
            'inactiveNursesCount'    => User::nurses()->where('is_active', false)->count(),


            'totalPatientsCount'     => User::where('role', 'patient')->count(),
            'malePatientsCount'      => PatientInfo::where('gender', 'male')->count(),
            'femalePatientsCount'    => PatientInfo::where('gender', 'female')->count(),
            'activePatientsCount'    => PatientInfo::where('status', 'active')->count(),
            'recoveredPatientsCount' => PatientInfo::where('status', 'recovered')->count(),
            'inactivePatientsCount'  => PatientInfo::where('status', 'inactive')->count(),
            'travelingPatientsCount' => PatientInfo::where('status', 'traveling')->count(),


            'totalRooms'             => Room::count(),
            'isolationRoomsCount'    => Room::where('is_infectious', true)->count(),
            'regularRoomsCount'      => Room::where('is_infectious', false)->count(),


            'infectedPatients'       => $infectedPatients,
            'uninfectedPatients'     => $uninfectedPatients,
            'totalTestedPatients'    => $infectedPatients + $uninfectedPatients,
        ];
    }
}
