<x-layout :title="$pageTitle " :heder="$hedarTitle">

    <!-- قسم بطاقة المعلومات والأزرار العلوية -->
    <div
        class="bg-white rounded-3xl p-6 lg:p-8 flex flex-wrap lg:flex-nowrap items-center justify-between gap-6 shadow-lg shadow-gray-200/50 border border-slate-100/80 transition-all hover:shadow-xl hover:shadow-gray-200/60 mt-6">

        <!-- تفاصيل الغرفة والجلسة -->
        <div class="flex-1 w-full text-center md:text-right">
            <h3 class="text-2xl font-bold text-[#800000] mb-3">
                غرفة {{ $room->room_number ?? ($room->name ?? 'غير محدد') }}
            </h3>
            <div
                class="text-gray-600 text-sm flex flex-wrap items-center justify-center md:justify-start gap-4 font-bold">
                <p><span class="text-gray-400">تاريخ الجلسة:</span>
                    {{ \Carbon\Carbon::parse($date)->format('Y-m-d') }}</p>
                <span class="text-gray-300 hidden md:inline">|</span>

                <p><span class="text-gray-400">يوم الجلسة:</span>
                    {{ $room->day_arabic ?? 'غير متوفر' }}</p>
                <span class="text-gray-300 hidden md:inline">|</span>

                <p><span class="text-gray-400">وقت الجلسة:</span>
                    <span dir="ltr">{{ $room->appointment_time ? \Carbon\Carbon::parse($room->appointment_time)->format('h:i A') : ($room->period_arabic ?? 'غير متوفر') }}</span></p>
                <span class="text-gray-300 hidden md:inline">|</span>

                <p><span class="text-gray-400">عدد المرضى:</span>
                    <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-md">{{ $appointments->count() }}</span>
                </p>
            </div>
        </div>

        <!-- قسم أزرار الإجراءات -->
        <div class="flex items-center gap-3 w-full lg:w-auto">
             <a href="{{ route('patient_records.exportSessionPdf', ['roomId' => $room->id, 'date' => $date]) }}"
                class="h-12 px-5 flex items-center justify-center gap-2 bg-white border border-slate-200 text-gray-700 rounded-2xl text-sm font-bold hover:bg-slate-50 hover:border-slate-300 hover:text-gray-900 hover:shadow-md hover:-translate-y-1 transition-all duration-300 active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>PDF</span>
            </a>

            <!-- زر العودة -->
            <a href="{{ route('patient_records.index') }}"
                class="h-12 px-5 flex items-center justify-center gap-2 bg-white border border-slate-200 text-gray-700 rounded-2xl text-sm font-bold hover:bg-slate-50 hover:border-slate-300 hover:text-gray-900 hover:shadow-md hover:-translate-y-1 transition-all duration-300 active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>رجوع</span>
            </a>

            <!-- زر طباعة PDF -->

        </div>
    </div>

    <!-- قسم الجدول -->
    <div class="bg-white shadow-lg overflow-hidden rounded-[1rem] border border-100 mt-7">

        <table class="min-w-full text-right">

            <thead class="bg-[#800000] text-white mt-10 border-collapse">
                @php
                    $tableDeHed = 'px-6 py-4 font-bold text-sm text-center whitespace-nowrap ';
                @endphp
                <tr>
                    <th class="{{ $tableDeHed }}">اسم المريض</th>
                    <th class="{{ $tableDeHed }}">السرير</th>
                    <th class="{{ $tableDeHed }}">الممرض المسئول</th>
                    <th class="{{ $tableDeHed }}">حالة التحضير</th>
                    <th class="{{ $tableDeHed }}">الإجراءات</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @php
                    $trDe = 'px-6 py-4 text-sm text-gray-700';
                @endphp

                @forelse($appointments as $appointment)
                    <tr class="hover:bg-gray-50 transition-colors text-center">
                        <td class="{{ $trDe }} font-bold">
                            {{ $appointment->patient->user->name ?? 'غير متوفر' }}
                        </td>
                        <td class="{{ $trDe }} font-bold text-[#800000]">
                            {{ $appointment->bed->bed_number ?? 'غير محدد' }}
                        </td>
                        <td class="{{ $trDe }} font-bold">
                            {{ $appointment->nurse->name ?? 'غير محدد' }}
                        </td>
                        <td class="{{ $trDe }}">
                            @if ($appointment->preparation)
                                @if ($appointment->preparation->is_prepared)
                                    <span class="px-3 py-1 rounded-full text-sm font-bold bg-green-100 text-green-800 shadow-sm">
                                        حاضر
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-sm font-bold bg-red-100 text-red-800 shadow-sm">
                                        غائب
                                    </span>
                                @endif
                            @else
                                <span class="px-3 py-1 rounded-full text-sm font-bold bg-yellow-100 text-yellow-800 shadow-sm">
                                    لم يتم إرسال البيانات
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex justify-center items-center gap-2">
                                <a href="{{ route('patient_records.showPatient', $appointment->patient->id) }}"
                                    class="bg-gray-100 text-red-600 px-4 py-1 rounded shadow-sm hover:bg-gray-200 text-xs border border-gray-200 transition duration-200">
                                    السجل الشامل
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-20 text-gray-500">
                            لا يوجد مرضى مجدولين في هذه الجلسة.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</x-layout>
