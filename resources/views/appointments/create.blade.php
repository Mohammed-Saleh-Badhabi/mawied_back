<x-layout title="إنشاء موعد جماعي" heder="إضافة مواعيد لعدة مرضى">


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

    <form action="{{ route('appointments.storeGroup') }}" method="POST" novalidate
        class="bg-white p-8 md:p-12 rounded-[2rem] shadow-sm border border-gray-100 max-w-4xl mx-auto">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

            <div class="flex flex-col">
                <label class="text-right font-bold text-gray-800 text-sm mb-2">الغرفة</label>

                <div class="relative">


                    <select name="room_id" id="room"
                        onchange="window.location.href='{{ url()->current() }}?room_id=' + this.value"
                        class="w-full bg-[#E5E7EB] border-none rounded-xl py-3 px-4 text-gray-600 text-sm focus:ring-2 focus:ring-[#800000] appearance-none cursor-pointer"
                        required>

                        <option value="">أختر غرفة</option>

                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}"
                                {{ request('room_id') == $room->id || old('room_id') == $room->id ? 'selected' : '' }}>

                                غرفة {{ $room->room_number }}
                                ({{ $room->day_arabic }} - {{ \Carbon\Carbon::parse($room->appointment_time)->format('h:i A') }})
                                {{ $room->is_infectious ? '🟥 عزل' : '🟦 عادية' }}

                            </option>
                        @endforeach

                    </select>

                    {{-- سهم القائمة --}}
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </div>

                </div>
            </div>

            {{-- الممرض --}}
            <div class="flex flex-col">
                <label class="text-right font-bold text-gray-800 text-sm mb-2">الممرض</label>
                <div class="relative">
                    <select name="nurse_id"
                        class="w-full bg-[#E5E7EB] border-none rounded-xl py-3 px-4 text-gray-600 text-sm focus:ring-2 focus:ring-[#800000] appearance-none cursor-pointer"
                        required>
                        <option value="">حدد الممرض المناسب</option>

                        @foreach ($nurses as $nurse)
                            <option value="{{ $nurse->id }}" {{ old('nurse_id') == $nurse->id ? 'selected' : '' }}>
                                {{ $nurse->name }}
                            </option>
                        @endforeach
                    </select>
                    {{-- أيقونة البحث اليسرى --}}
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <svg class="w-5 h-5 text-[#800000]" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>


            {{-- أسم المريض --}}
            <div class="flex flex-col h-full">
                <label class="text-right font-bold text-gray-800 text-sm mb-2">أسم المريض</label>
                <div class="bg-[#E5E7EB] rounded-xl p-4 h-full">

                    <div class="relative flex items-center border-b border-gray-300 pb-2 mb-3">
                        {{-- 1. أضفنا id="patientSearchInput" هنا --}}
                        <input type="text" id="patientSearchInput" placeholder="حدد أسم المريض"
                            class="w-full bg-transparent border-none p-0 text-sm text-gray-600 focus:ring-0 placeholder-gray-400">
                        {{-- أيقونة البحث --}}
                        <svg class="absolute left-1 top-0 w-5 h-5 text-[#800000]" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    {{-- قائمة المرضى --}}
                    <div class="max-h-40 overflow-y-auto space-y-2 pl-2" id="patientsListContainer">
                        @forelse ($patients as $patient)
                            {{-- 2. أضفنا كلاس "patient-item" للصف بالكامل --}}
                            <label class="patient-item flex items-center justify-between cursor-pointer group">
                                {{-- 3. أضفنا كلاس "patient-name" لاسم المريض --}}
                                <div
                                    class="patient-name text-sm font-medium text-gray-700 group-hover:text-black transition-colors">
                                    {{ optional($patient->user)->name }}
                                </div>
                                <input type="checkbox" name="patients_info_ids[]" value="{{ $patient->id }}"
                                    class="w-4 h-4 bg-white border-transparent rounded-full text-[#800000] focus:ring-[#800000] cursor-pointer shadow-sm">
                            </label>
                        @empty
                            <div class="text-center text-sm text-gray-500 py-2">
                                @if (request('room_id'))
                                    لا يوجد مرضى مناسبين لهذه الغرفة.
                                @else
                                    يرجى اختيار الغرفة أولاً لعرض المرضى.
                                @endif
                            </div>
                        @endforelse

                        {{-- 4. رسالة تظهر فقط عبر الجافاسكربت إذا كان البحث لا يطابق أحداً --}}
                        <div id="noSearchResults" class="hidden text-center text-sm text-red-500 py-2">
                            لا توجد نتائج مطابقة للبحث.
                        </div>
                    </div>
                </div>
            </div>

            {{-- ملاحظات --}}
            <div class="flex flex-col h-full">
                <label class="text-right font-bold text-gray-800 text-sm mb-2">ملاحظات</label>
                <textarea name="notes" placeholder="أضف ملاحظاتك..."
                    class="w-full h-full min-h-[150px] bg-[#E5E7EB] border-none rounded-xl py-3 px-4 text-sm text-gray-600 focus:ring-2 focus:ring-[#800000] placeholder-gray-400 resize-none">{{ old('notes') }}</textarea>
            </div>

            <div class="md:col-span-2 mt-6 flex flex-col sm:flex-row items-center justify-end gap-4">
                <a href="{{ route('appointments.index') }}"
                    class="bg-gray-200 text-gray-700 font-bold px-8 py-3 rounded-full hover:bg-gray-300 transition text-sm">
                    إلغاء
                </a>
                <button type="submit"
                    class="bg-[#8b0000] text-white font-bold px-8 py-3 rounded-full hover:bg-red-900 shadow-md transition text-sm">
                    حفظ البيانات
                </button>
            </div>

        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const searchInput = document.getElementById('patientSearchInput');

            const patientItems = document.querySelectorAll('.patient-item');
            // جلب رسالة "لا توجد نتائج"
            const noResultsMessage = document.getElementById('noSearchResults');

            if (searchInput) {
                // عند كتابة أي حرف في حقل البحث
                searchInput.addEventListener('input', function(e) {
                    // تحويل النص المكتوب إلى أحرف صغيرة للمطابقة الدقيقة، وإزالة المسافات
                    const searchTerm = e.target.value.toLowerCase().trim();
                    let hasVisibleItems = false; // متغير لمعرفة هل وجدنا نتائج أم لا

                    patientItems.forEach(function(item) {
                        // جلب اسم المريض من داخل الصف
                        const patientName = item.querySelector('.patient-name').textContent
                            .toLowerCase();

                        // إذا كان الاسم يحتوي على النص المكتوب في البحث
                        if (patientName.includes(searchTerm)) {
                            item.style.display =
                                'flex'; // إظهار المريض (استخدمنا flex لأنك تستخدمها في التصميم)
                            hasVisibleItems = true;
                        } else {
                            item.style.display = 'none'; // إخفاء المريض
                        }
                    });

                    // إذا لم نجد أي مريض يطابق البحث، نظهر رسالة الخطأ
                    if (!hasVisibleItems && patientItems.length > 0) {
                        noResultsMessage.classList.remove('hidden');
                    } else {
                        noResultsMessage.classList.add('hidden');
                    }
                });
            }
        });
    </script>

</x-layout>
