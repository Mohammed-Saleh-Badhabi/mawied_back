<x-layout :title="$pageTitle" :heder="$hedarTitle">

    <div
        class="bg-white rounded-3xl p-6 lg:p-8 flex flex-wrap lg:flex-nowrap items-center justify-between gap-6 shadow-lg shadow-gray-200/50 border border-slate-100/80 transition-all hover:shadow-xl hover:shadow-gray-200/60">

        <!-- قسم البحث والفلترة -->
        <form method="GET" action="{{ route('appointments.index') }}"
            class="flex items-center flex-1 w-full max-w-3xl gap-4">

            <div class="relative flex-1 group">
                <button type="submit" title="بحث"
                    class="absolute inset-y-0 right-0 flex items-center pr-5 text-gray-400 group-focus-within:text-[#800000] hover:text-[#800000] hover:scale-110 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>

                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="ابحث برقم الغرفة أو اسم الممرض .."
                    class="w-full h-12 pr-14 pl-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-[#800000]/10 focus:border-[#800000] text-sm text-gray-700 placeholder-gray-400 transition-all duration-300 hover:border-gray-300 hover:bg-white">
            </div>

            <!-- زر وصندوق الفلترة -->
            <div class="relative">
                <button id="filterBtn" type="button" title="تصفية متقدمة"
                    class="w-12 h-12 shrink-0 flex items-center justify-center text-[#800000] bg-red-50/80 border border-red-100/50 rounded-2xl hover:bg-[#800000] hover:text-white hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 4.5h14.25M3 9h9.75M3 13.5h5.25m5.25-.75L17.25 9m0 0L21 12.75M17.25 9v12" />
                    </svg>
                </button>

                <!-- صندوق الفلاتر -->
                <div id="filterBox"
                    class="hidden absolute left-0 mt-4 w-72 bg-white border border-slate-100 rounded-3xl shadow-2xl shadow-gray-200/50 p-6 z-50 animate-in fade-in zoom-in duration-200">
                    <div class="space-y-5">
                        <h4 class="font-bold text-gray-800 border-b border-slate-100 pb-3 mb-3">خيارات التصفية</h4>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">نوع الغرفة</label>
                            <select name="is_infectious"
                                class="w-full h-11 bg-slate-50 border-slate-200 rounded-xl px-4 text-sm focus:ring-[#800000] focus:border-[#800000] transition-colors hover:bg-white hover:border-gray-300">
                                <option value="">الكل</option>
                                <option value="1" {{ request('is_infectious') == '1' ? 'selected' : '' }}>معدي
                                </option>
                                <option value="0" {{ request('is_infectious') == '0' ? 'selected' : '' }}>غير معدي
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">الترتيب حسب
                                الإشغال</label>
                            <select name="sort_fullness"
                                class="w-full h-11 bg-slate-50 border-slate-200 rounded-xl px-4 text-sm focus:ring-[#800000] focus:border-[#800000] transition-colors hover:bg-white hover:border-gray-300">
                                <option value="">الافتراضي (الأحدث)</option>
                                <option value="full" {{ request('sort_fullness') == 'full' ? 'selected' : '' }}>من
                                    المليانة إلى الفارغة</option>
                                <option value="empty" {{ request('sort_fullness') == 'empty' ? 'selected' : '' }}>من
                                    الفارغة إلى المليانة</option>
                            </select>
                        </div>

                        <button type="submit"
                            class="w-full h-11 mt-2 bg-[#800000] text-white rounded-xl font-bold hover:bg-[#600000] hover:shadow-lg hover:shadow-red-900/40 hover:-translate-y-1 transition-all duration-300 active:scale-95">
                            تطبيق الفرز
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <!-- قسم أزرار الإجراءات -->
        <div class="flex items-center gap-3 w-full lg:w-auto">
            <a href="{{ route('appointments.pdf') }}"
                class="h-12 px-5 flex items-center justify-center gap-2 bg-white border border-slate-200 text-gray-700 rounded-2xl text-sm font-bold hover:bg-slate-50 hover:border-slate-300 hover:text-gray-900 hover:shadow-md hover:-translate-y-1 transition-all duration-300 active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>PDF</span>
            </a>

            <a href="{{ route('appointments.create') }}"
                class="h-12 px-6 flex-1 lg:flex-none flex items-center justify-center gap-2 bg-[#800000] text-white rounded-2xl text-sm font-bold shadow-lg shadow-red-900/20 hover:bg-[#600000] hover:shadow-xl hover:shadow-red-900/40 hover:-translate-y-1 transition-all duration-300 active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>إنشاء موعد</span>
            </a>
        </div>
    </div>
    <script>
        const filterBtn = document.getElementById('filterBtn');
        const filterBox = document.getElementById('filterBox');


        filterBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            filterBox.classList.toggle('hidden');
        });


        document.addEventListener('click', function(e) {
            if (!filterBox.contains(e.target) && e.target !== filterBtn) {
                filterBox.classList.add('hidden');
            }
        });
    </script>

    @if (session('success'))
        <x-alert type="success" :timeout="session('timeout', 3000)">
            {{ session('success') }}
        </x-alert>
    @endif


    @if (session('error'))
        <x-alert type="error" :timeout="session('timeout', 7000)">
            {{ session('error') }}
        </x-alert>
    @endif


    @if ($errors->any())
        <x-alert type="error" :timeout="session('timeout', 7000)">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif


    {{-- رسالة النجاح --}}

    <div class="bg-white shadow-lg overflow-hidden rounded-[1rem] border border-100 mt-7 ">

        <table class="min-w-full text-right">

            <thead class="bg-[#800000] text-white mt-10 border-collapse">
                <tr>
                    @php
                        $tableDeHed = 'px-6 py-4 font-bold text-sm  text-center whitespace-nowrap  text-center';
                    @endphp
                    <th class="{{ $tableDeHed }} w-12">م</th>
                    <th class="{{ $tableDeHed }} ">رقم الغرفة</th>
                    <th class="{{ $tableDeHed }} ">الممرض</th>
                    <th class="{{ $tableDeHed }}">اليوم / الوقت</th>
                    <th class="{{ $tableDeHed }} ">عدد الأسرة</th>
                    <th class="{{ $tableDeHed }} ">المتبقي</th>
                    <th class="{{ $tableDeHed }} ">نوع الغرفة</th>
                    <th class="{{ $tableDeHed }}  ">الإجراءات</th>
                </tr>
            </thead>

            <tbody>

                @php
                    $roomsGrouped = $appointments
                        ->filter(fn($a) => $a->bed && $a->bed->room)
                        ->groupBy(fn($a) => $a->bed->room->id)
                        ->sort(function ($a, $b) {
                            $roomA = $a->first()->bed->room;
                            $roomB = $b->first()->bed->room;

                            $daysOrder = ['saturday' => 1, 'sunday' => 2, 'monday' => 3, 'tuesday' => 4, 'wednesday' => 5, 'thursday' => 6, 'friday' => 7];
                            $dayA = $daysOrder[strtolower($roomA->day)] ?? 99;
                            $dayB = $daysOrder[strtolower($roomB->day)] ?? 99;

                            if ($dayA != $dayB) return $dayA - $dayB;

                            return strcmp($roomA->appointment_time, $roomB->appointment_time);
                        });
                @endphp

                @forelse($roomsGrouped as $roomId => $roomAppointments)
                    @php
                        $room = $roomAppointments->first()->bed->room;
                        $nurse = $roomAppointments->first()->nurse;

                        $totalBeds = $room->beds->count();
                        $booked = $roomAppointments->count();
                        $remaining = $totalBeds - $booked;
                    @endphp

                    <tr class="hover:bg-gray-50 transition-colors  text-center px-5 py-2 ">

                        <td class="p-4 text-center ">
                            {{ $loop->iteration }}</td>

                        <td class="p-4 text-center"> {{ $room->room_number }}</td>

                        <td class="p-4 text-center">{{ $nurse->name ?? '—' }}</td>

                        <td class="p-4 text-center" dir="ltr">
                            {{ $room->day_arabic }} - {{ $room->appointment_time ? \Carbon\Carbon::parse($room->appointment_time)->format('h:i A') : $room->period_arabic }}
                        </td>

                        <td class="p-4 text-center">{{ $totalBeds }}</td>



                        <td class="p-4 text-green-600 font-bold text-center">{{ $remaining }}</td>

                        <td class="p-4 text-center">
                            @if ($room->is_infectious)
                                <span
                                    class="text-red-600 bg-red-100 px-3 py-1 rounded-full text-xs shadow-sm">عزل</span>
                            @else
                                <span
                                    class="text-green-600 bg-green-100 px-3 py-1 rounded-full text-xs shadow-sm">عادية</span>
                            @endif
                        </td>

                        <td class="p-4 text-center flex justify-center gap-3 text-center">

                            {{-- عرض الغرفة --}}
                            <a href="{{ route('appointments.rooms.showRoom', $room->id) }}"
                                class="bg-gray-100 text-red-600 px-4 py-1 rounded shadow-sm hover:bg-gray-200 text-xs border border-gray-200">عرض</a>


                            {{-- تعديل (أول موعد في الغرفة فقط للتعديل السريع) --}}
                            <a href="{{ route('appointments.edit', $roomAppointments->first()->id) }}"
                                class="bg-gray-100 text-red-600 px-4 py-1 rounded shadow-sm hover:bg-gray-200 text-xs border border-gray-200">تعديل</a>

                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="text-center py-20 text-gray-500">
                            لا توجد غرف
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</x-layout>
