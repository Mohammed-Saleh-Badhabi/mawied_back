<x-layout title="نتائج البحث" heder="نتائج البحث">

    <!-- بطاقة ملخص البحث -->
    <div
        class="bg-white rounded-3xl p-6 shadow-lg shadow-gray-200/50 border border-slate-100/80 mt-6 text-center md:text-right flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h3 class="text-2xl font-bold text-[#800000] mb-2">
                نتائج البحث للكلمة: "<span class="text-gray-800">{{ $term }}</span>"
            </h3>
            <p class="text-sm text-gray-600 font-bold">
                إجمالي النتائج:
                <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-md border border-gray-200">
                    {{ $patients->count() + $rooms->count() + $nurses->count() }}
                </span>
            </p>
        </div>

        <!-- زر العودة -->
        <a href="{{ url()->previous() }}"
            class="inline-flex w-max h-12 px-5 items-center justify-center gap-2 bg-white border border-slate-200 text-gray-700 rounded-2xl text-sm font-bold hover:bg-slate-50 hover:border-slate-300 hover:text-gray-900 hover:shadow-md hover:-translate-y-1 transition-all duration-300 active:scale-95">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>رجوع</span>
        </a>
    </div>

    <!-- 1. قسم نتائج المرضى -->
    @if ($patients->isNotEmpty())
        <div class="mt-10">
            <h2 class="text-xl font-bold text-[#800000] mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                المرضى ({{ $patients->count() }})
            </h2>

            <div class="bg-white shadow-lg overflow-hidden rounded-[1rem] border border-gray-100">
                <table class="min-w-full text-right">
                    <thead class="bg-[#800000] text-white border-collapse">
                        <tr>
                            <th class="px-6 py-4 font-bold text-sm text-center whitespace-nowrap">اسم المريض</th>
                            <th class="px-6 py-4 font-bold text-sm text-center whitespace-nowrap">رقم الهاتف</th>
                            <th class="px-6 py-4 font-bold text-sm text-center whitespace-nowrap">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($patients as $patient)
                            <tr class="hover:bg-gray-50 transition-colors text-center">
                                <td class="px-6 py-4 text-sm text-gray-900 font-bold">
                                    {{ $patient->user->name ?? 'غير متوفر' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700 font-bold">
                                    {{ $patient->user->phone_number ?? 'غير متوفر' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex justify-center items-center gap-2">
                                        {{-- 🔴 هام جداً: تأكد من اسم الراوت 'patients.show' في ملف web.php --}}
                                        <a href="{{ route('patients.show', $patient->user_id) }}"
                                            class="bg-gray-100 text-red-600 px-4 py-1 rounded shadow-sm hover:bg-gray-200 text-xs border border-gray-200 font-bold transition duration-200">
                                            عرض السجل
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- 2. قسم نتائج الممرضين -->
    @if ($nurses->isNotEmpty())
        <div class="mt-10">
            <h2 class="text-xl font-bold text-[#800000] mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                طاقم التمريض ({{ $nurses->count() }})
            </h2>

            <div class="bg-white shadow-lg overflow-hidden rounded-[1rem] border border-gray-100">
                <table class="min-w-full text-right">
                    <thead class="bg-[#800000] text-white border-collapse">
                        <tr>
                            <th class="px-6 py-4 font-bold text-sm text-center whitespace-nowrap">اسم الممرض</th>
                            <th class="px-6 py-4 font-bold text-sm text-center whitespace-nowrap">رقم الهاتف</th>
                            <th class="px-6 py-4 font-bold text-sm text-center whitespace-nowrap">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($nurses as $nurse)
                            <tr class="hover:bg-gray-50 transition-colors text-center">
                                <td class="px-6 py-4 text-sm text-gray-900 font-bold">
                                    {{ $nurse->name ?? 'غير متوفر' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700 font-bold">
                                    {{ $nurse->phone_number ?? 'غير متوفر' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex justify-center items-center gap-2">
                                        {{-- 🔴 هام: قم بتعديل 'nurses.show' للاسم الصحيح للراوت الخاص بك --}}
                                        <a href="{{ route('nurses.edit', $nurse->id) }}"
                                            class="bg-gray-100 text-red-600 px-4 py-1 rounded shadow-sm hover:bg-gray-200 text-xs border border-gray-200 font-bold transition duration-200">
                                            عرض
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- 3. قسم نتائج الغرف -->
    @if ($rooms->isNotEmpty())
        <div class="mt-10 mb-10">
            <h2 class="text-xl font-bold text-[#800000] mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                الغرف والجلسات ({{ $rooms->count() }})
            </h2>

            <div class="bg-white shadow-lg overflow-hidden rounded-[1rem] border border-gray-100">
                <table class="min-w-full text-right">
                    <thead class="bg-[#800000] text-white border-collapse">
                        <tr>
                            <th class="px-6 py-4 font-bold text-sm text-center whitespace-nowrap">رقم / اسم الغرفة</th>
                            <th class="px-6 py-4 font-bold text-sm text-center whitespace-nowrap">اليوم</th>
                            <th class="px-6 py-4 font-bold text-sm text-center whitespace-nowrap">الوقت</th>
                            <th class="px-6 py-4 font-bold text-sm text-center whitespace-nowrap">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($rooms as $room)
                            <tr class="hover:bg-gray-50 transition-colors text-center">
                                <td class="px-6 py-4 text-sm text-[#800000] font-bold">
                                    {{ $room->room_number ?? ($room->name ?? 'غير محدد') }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700 font-bold">
                                    {{ $room->day_arabic ?? 'غير متوفر' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700 font-bold" dir="ltr">
                                    {{ $room->appointment_time ? \Carbon\Carbon::parse($room->appointment_time)->format('h:i A') : ($room->period_arabic ?? 'غير متوفر') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex justify-center items-center gap-2">
                                     
                                        <a href="{{ route('appointments.rooms.showRoom', $room->id) }}"
                                            class="bg-gray-100 text-red-600 px-4 py-1 rounded shadow-sm hover:bg-gray-200 text-xs border border-gray-200 font-bold transition duration-200">
                                            عرض الغرفة
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- 4. حالة عدم وجود نتائج (Empty State) -->
    @if ($patients->isEmpty() && $rooms->isEmpty() && $nurses->isEmpty())
        <div
            class="mt-10 bg-white rounded-3xl p-16 shadow-lg border border-slate-100/80 text-center flex flex-col items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-gray-300 mb-6" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <h3 class="text-2xl font-bold text-[#800000] mb-3">عذراً، لم يتم العثور على نتائج</h3>
            <p class="text-gray-500 font-bold text-lg">
                لم نتمكن من العثور على أية بيانات تطابق بحثك عن "<span
                    class="text-gray-800">{{ $term }}</span>".
            </p>
            <p class="text-gray-400 mt-2">يرجى التأكد من الكلمة المدخلة أو المحاولة بكلمات أخرى.</p>
        </div>
    @endif

</x-layout>
