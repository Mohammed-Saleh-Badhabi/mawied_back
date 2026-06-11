<x-layout title="تفاصيل الغرفة" heder="عرض الغرفة">

    {{-- الأزرار على الجهة اليسرى --}}
    <div class="flex items-center justify-end gap-4 mb-6" dir="rtl">
        <a href="{{ route('appointments.rooms.pdf', $room->id) }}"
            class="h-12 px-5 flex items-center justify-center gap-2 bg-white border border-slate-200 text-gray-700 rounded-2xl text-sm font-bold hover:bg-slate-50 hover:border-slate-300 hover:text-gray-900 hover:shadow-md hover:-translate-y-1 transition-all duration-300 active:scale-95">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span>PDF</span>
        </a>

        <a href="{{ url()->previous() }}"
            class="inline-flex w-max h-12 px-5 items-center justify-center gap-2 bg-white border border-slate-200 text-gray-700 rounded-2xl text-sm font-bold hover:bg-slate-50 hover:border-slate-300 hover:text-gray-900 hover:shadow-md hover:-translate-y-1 transition-all duration-300 active:scale-95">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>رجوع</span>
        </a>
    </div>

    {{-- معلومات الغرفة --}}
    <div class="bg-white p-6 rounded-2xl shadow mb-6" dir="rtl">

        <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b border-gray-100 pb-4">
            غرفة {{ $room->room_number }}
        </h2>

        {{-- الشبكة مقسمة إلى 3 أعمدة في الشاشات المتوسطة والكبيرة --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-y-6 gap-x-4">

            {{-- نوع الغرفة --}}
            <div>
                <span class="block text-gray-500 text-sm mb-1">نوع الغرفة</span>
                <div class="text-lg font-bold">
                    @if ($room->is_infectious)
                        <span class="text-red-600">عزل</span>
                    @else
                        <span class="text-blue-600">عادية</span>
                    @endif
                </div>
            </div>

            {{-- اليوم --}}
            <div>
                <span class="block text-gray-500 text-sm mb-1">اليوم</span>
                <div class="text-lg font-bold text-gray-900">
                    {{ $room->day_arabic }}
                </div>
            </div>

            {{-- الوقت --}}
            <div>
                <span class="block text-gray-500 text-sm mb-1">الوقت</span>
                <div class="text-lg font-bold text-gray-900" dir="ltr">
                    {{ $room->appointment_time ? \Carbon\Carbon::parse($room->appointment_time)->format('h:i A') : $room->period_arabic }}
                </div>
            </div>

            {{-- الممرض --}}
            <div>
                <span class="block text-gray-500 text-sm mb-1">الممرض</span>
                <div class="text-lg font-bold text-gray-900">
                    {{ $roomAppointments->first()?->nurse?->name ?? '—' }}
                </div>
            </div>

            {{-- عدد المرضى --}}
            <div>
                <span class="block text-gray-500 text-sm mb-1">عدد المرضى</span>
                <div class="text-lg font-bold text-green-600">
                    {{ $roomAppointments->count() }}
                </div>
            </div>

        </div>

    </div>

    {{-- جدول المرضى --}}
    <div class="bg-white p-6 rounded-2xl shadow" dir="rtl">

        <h3 class="font-bold mb-4 text-lg text-gray-800">المرضى داخل الغرفة</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50">
                        <th class="p-4 font-semibold text-gray-600 rounded-tr-xl">م</th>
                        <th class="p-4 font-semibold text-gray-600">اسم المريض</th>
                        <th class="p-4 font-semibold text-gray-600 rounded-tl-xl">السرير</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($roomAppointments as $appointment)
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="p-4 text-gray-700">
                                {{ $loop->iteration }}
                            </td>
                            <td class="p-4 font-bold text-gray-900">
                                {{ $appointment->patient?->user?->name ?? '—' }}
                            </td>
                            <td class="p-4 text-gray-700 font-medium">
                                سرير {{ $appointment->bed->bed_number }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center p-8 text-gray-500 font-medium">
                                لا يوجد مرضى في هذه الغرفة حالياً
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</x-layout>
