<x-layout :title="$pageTitle" :heder="$hedarTitle">

    <div
        class="bg-white rounded-3xl p-6 lg:p-8 flex flex-wrap lg:flex-nowrap items-center justify-between gap-6 shadow-lg shadow-gray-200/50 border border-slate-100/80 transition-all hover:shadow-xl hover:shadow-gray-200/60">

        <!-- قسم البحث والفلترة -->
        <form method="GET" action="{{ route('patient_records.index') }}"
            class="flex items-center flex-1 w-full max-w-3xl gap-4">

            <!-- حقل البحث -->
            <div class="relative flex-1 group">
                <button type="submit" title="بحث"
                    class="absolute inset-y-0 right-0 flex items-center pr-5 text-gray-400 group-focus-within:text-[#800000] hover:text-[#800000] hover:scale-110 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
                <!-- تم تحديث النص التوضيحي -->
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="ابحث باسم المريض، الممرض،رقم الغرفة..."
                    class="w-full h-12 pr-14 pl-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-[#800000]/10 focus:border-[#800000] text-sm text-gray-700 placeholder-gray-400 transition-all duration-300 hover:border-gray-300 hover:bg-white">
            </div>

            <!-- زر وخيارات التصفية -->
            <div class="relative">
                <button id="filterBtn" type="button" title="تصفية متقدمة"
                    class="w-12 h-12 shrink-0 flex items-center justify-center text-[#800000] bg-red-50/80 border border-red-100/50 rounded-2xl hover:bg-[#800000] hover:text-white hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 4.5h14.25M3 9h9.75M3 13.5h5.25m5.25-.75L17.25 9m0 0L21 12.75M17.25 9v12" />
                    </svg>
                </button>

                <!-- صندوق الفلاتر الجديد -->
                <div id="filterBox"
                    class="hidden absolute left-0 mt-4 w-72 bg-white border border-slate-100 rounded-3xl shadow-2xl shadow-gray-200/50 p-6 z-50 animate-in fade-in zoom-in duration-200">
                    <div class="space-y-5">
                        <h4 class="font-bold text-gray-800 border-b border-slate-100 pb-3 mb-3">تصفية الجلسات</h4>

                        <!-- فلتر اليوم -->
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">اليوم</label>
                            <select name="filter_day"
                                class="w-full h-11 bg-slate-50 border-slate-200 rounded-xl px-4 text-sm focus:ring-[#800000] focus:border-[#800000] transition-colors hover:bg-white hover:border-gray-300">
                                <option value="">جميع الأيام</option>
                                <option value="السبت" {{ request('filter_day') == 'السبت' ? 'selected' : '' }}>السبت
                                </option>
                                <option value="الأحد" {{ request('filter_day') == 'الأحد' ? 'selected' : '' }}>الأحد
                                </option>
                                <option value="الإثنين" {{ request('filter_day') == 'الإثنين' ? 'selected' : '' }}>
                                    الإثنين</option>
                                <option value="الثلاثاء" {{ request('filter_day') == 'الثلاثاء' ? 'selected' : '' }}>
                                    الثلاثاء</option>
                                <option value="الأربعاء" {{ request('filter_day') == 'الأربعاء' ? 'selected' : '' }}>
                                    الأربعاء</option>
                                <option value="الخميس" {{ request('filter_day') == 'الخميس' ? 'selected' : '' }}>الخميس
                                </option>
                                <option value="الجمعة" {{ request('filter_day') == 'الجمعة' ? 'selected' : '' }}>الجمعة
                                </option>
                            </select>
                        </div>

                        <!-- فلتر الوقت -->
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">الوقت</label>
                            <select name="filter_period"
                                class="w-full h-11 bg-slate-50 border-slate-200 rounded-xl px-4 text-sm focus:ring-[#800000] focus:border-[#800000] transition-colors hover:bg-white hover:border-gray-300">
                                <option value="">جميع الفترات</option>
                                <option value="صباحي" {{ request('filter_period') == 'صباحي' ? 'selected' : '' }}>صباحي
                                </option>
                                <option value="مسائي" {{ request('filter_period') == 'مسائي' ? 'selected' : '' }}>
                                    مسائي</option>
                            </select>
                        </div>

                        <button type="submit"
                            class="w-full h-11 mt-2 bg-[#800000] text-white rounded-xl font-bold hover:bg-[#600000] hover:shadow-lg hover:shadow-red-900/40 hover:-translate-y-1 transition-all duration-300 active:scale-95">
                            تطبيق التصفية
                        </button>
                    </div>
                </div>
            </div>
        </form>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const filterBtn = document.getElementById('filterBtn');
                const filterBox = document.getElementById('filterBox');

                if (filterBtn && filterBox) {
                    // فتح وإغلاق الصندوق عند الضغط على الزر
                    filterBtn.addEventListener('click', function(e) {
                        e.stopPropagation(); // منع انتقال النقر للعناصر الأخرى
                        filterBox.classList.toggle('hidden');
                    });

                    // إغلاق الصندوق عند الضغط في أي مكان خارج الصندوق
                    document.addEventListener('click', function(e) {
                        if (!filterBox.contains(e.target) && !filterBtn.contains(e.target)) {
                            filterBox.classList.add('hidden');
                        }
                    });

                    // منع إغلاق الصندوق عند النقر بداخله
                    filterBox.addEventListener('click', function(e) {
                        e.stopPropagation();
                    });
                }
            });
        </script>

    </div>

    {{-- رسائل النجاح والخطأ (تمت إضافتها لتطابق التصميم الأساسي) --}}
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

    <!-- بداية الجدول بالتصميم الجديد -->
    <div class="bg-white shadow-lg overflow-hidden rounded-[1rem] border border-100 mt-7">

        <table class="min-w-full text-right">

            <thead class="bg-[#800000] text-white mt-10 border-collapse">
                @php
                    $tableDeHed = 'px-6 py-4 font-bold text-sm text-center whitespace-nowrap ';
                @endphp
                <tr>
                    <th class="{{ $tableDeHed }}">الغرفة</th>
                    <th class="{{ $tableDeHed }}">اليوم</th>
                    <th class="{{ $tableDeHed }}">الوقت</th>
                    <th class="{{ $tableDeHed }}">تاريخ الجلسة</th>
                    <th class="{{ $tableDeHed }}">عدد المرضى</th>
                    <th class="{{ $tableDeHed }}">الإجراءات</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @php
                    $trDe = 'px-6 py-4 text-sm text-gray-700';

                    $sessionsGrouped = $appointments
                        ->filter(fn($a) => $a->bed && $a->bed->room)
                        ->groupBy(
                            fn($a) => $a->bed->room->id .
                                '_' .
                                \Carbon\Carbon::parse($a->appointment_date)->format('Y-m-d'),
                        );
                @endphp

                @forelse($sessionsGrouped as $key => $sessionAppointments)
                    @php
                        $room = $sessionAppointments->first()->bed->room;
                        $date = \Carbon\Carbon::parse($sessionAppointments->first()->appointment_date)->format('Y-m-d');
                        $patientsCount = $sessionAppointments->count();
                    @endphp

                    <tr class="hover:bg-gray-50 transition-colors text-center">
                        <td class="{{ $trDe }} font-bold text-[#800000]">
                            {{ $room->room_number ?? ($room->name ?? 'غير محدد') }}
                        </td>
                        <td class="{{ $trDe }} font-semibold text-gray-800">
                            {{ $room->day_arabic }}
                        </td>
                        <td class="{{ $trDe }} font-semibold text-gray-800" dir="ltr">
                            {{ $room->appointment_time ? \Carbon\Carbon::parse($room->appointment_time)->format('h:i A') : $room->period_arabic }}
                        </td>
                        <td class="{{ $trDe }} font-bold text-gray-900">
                            {{ $date }}
                        </td>
                        <td class="{{ $trDe }} font-bold">
                            <span class="bg-blue-100 text-blue-800 font-bold px-3 py-1 rounded-full text-xs">
                                {{ $patientsCount }} مريض
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex justify-center items-center gap-2">
                                <a href="{{ route('patient_records.showSession', ['roomId' => $room->id, 'date' => $date]) }}"
                                    class="bg-gray-100 text-red-600 px-4 py-1 rounded shadow-sm hover:bg-gray-200 text-xs border border-gray-200 transition duration-200">
                                    عرض الجلسة (المرضى)
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-20 text-gray-500">
                            لا توجد جلسات تطابق بحثك.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- الترقيم (Pagination) -->
        @if ($appointments->hasPages())
            <div class="px-5 py-4 bg-white border-t border-gray-200">
                {{ $appointments->links() }}
            </div>
        @endif

    </div>
</x-layout>
