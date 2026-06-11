<x-layout title="تعديل بيانات الحجز" heder="تعديل بيانات الحجز">



    {{-- أخطاء --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-4 max-w-4xl mx-auto">
            <ul class="text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif



    {{-- بطاقة النموذج --}}
    <form action="{{ route('appointments.update', $appointment->id ?? 0) }}" method="POST" novalidate
        class="bg-white p-8 md:p-12 rounded-[2rem] shadow-sm border border-gray-100 max-w-4xl mx-auto">

        @csrf
        @method('PUT')



        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

            {{-- الممرض المسؤول --}}
            <div class="flex flex-col">
                <label class="text-right font-bold text-gray-800 text-sm mb-2">الممرض المسؤول</label>
                <div class="relative">
                    <select name="nurse_id"
                        class="w-full bg-[#E6E6E6] border-none rounded-xl py-3 px-4 text-gray-500 text-sm focus:ring-2 focus:ring-[#800000] appearance-none cursor-pointer"
                        required>
                        <option value="">اختر الممرض المناسب...</option>

                        @foreach ($nurses as $nurse)
                            <option value="{{ $nurse->id }}"
                                {{ optional($roomAppointments->first())->nurse_id == $nurse->id ? 'selected' : '' }}>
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

            {{-- الوقت --}}
            <div class="flex flex-col">
                <label class="text-right font-bold text-gray-800 text-sm mb-2">الوقت</label>
                <input type="time" name="appointment_time" required value="{{ old('appointment_time', optional($roomAppointments->first())->appointment_time ? \Carbon\Carbon::parse(optional($roomAppointments->first())->appointment_time)->format('H:i') : '') }}"
                    class="w-full px-4 py-3 bg-[#E6E6E6] rounded-xl border border-transparent focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] outline-none text-right">
                @error('appointment_time')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ملاحظات --}}
            <div class="flex flex-col h-full">
                <label class="text-right font-bold text-gray-800 text-sm mb-2">ملاحظات</label>
                <textarea name="notes" rows="1" placeholder="أضف ملاحظتك ..."
                    class="w-full h-full min-h-[46px] bg-[#E6E6E6] border-none rounded-xl py-3 px-4 text-sm text-gray-600 focus:ring-2 focus:ring-[#800000] placeholder-gray-400 resize-none">{{ optional($roomAppointments->first())->notes ?? '' }}</textarea>
            </div>

            {{-- المرضى داخل الغرفة (للحذف) --}}
            <div class="flex flex-col h-full mt-2">
                <label class="text-right font-bold text-gray-800 text-sm mb-2">المرضى داخل الغرفة</label>

                <div class="bg-[#E6E6E6] rounded-xl p-4 h-full">
                    {{-- شريط البحث الداخلي --}}
                    <div class="relative flex items-center border-b border-gray-300 pb-2 mb-3">
                        {{-- 1. أضفنا id="searchRemoveInput" --}}
                        <input type="text" id="searchRemoveInput" placeholder="ابحث عن المريض ..."
                            class="w-full bg-transparent border-none p-0 text-sm text-gray-600 focus:ring-0 placeholder-gray-400">
                        {{-- أيقونة البحث --}}
                        <svg class="absolute left-1 top-0 w-5 h-5 text-[#800000]" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    {{-- قائمة المرضى للحذف --}}
                    <div class="max-h-40 overflow-y-auto pr-1">
                        @forelse ($roomAppointments as $app)
                            {{-- 2. أضفنا كلاس "remove-item" هنا --}}
                            <label
                                class="remove-item flex items-center justify-between bg-white rounded-full px-4 py-2.5 mb-2 cursor-pointer shadow-sm border border-transparent hover:border-red-100 transition-all">
                                {{-- 3. أضفنا كلاس "remove-name" للاسم --}}
                                <span class="remove-name text-sm font-bold text-gray-800">
                                    {{ $app->patient->user->name ?? 'بدون اسم' }}
                                </span>

                                {{-- زر الحذف --}}
                                <div
                                    class="bg-[#800000] text-white text-[11px] font-bold px-2 py-1 rounded-md flex items-center gap-1.5 pointer-events-none">
                                    <span>حذف</span>
                                    <input type="checkbox" name="remove_patients[]" value="{{ $app->id }}"
                                        class="w-3.5 h-3.5 rounded-sm border-white bg-white/20 text-[#800000] focus:ring-0 pointer-events-auto cursor-pointer">
                                </div>
                            </label>
                        @empty
                            <div class="text-center text-sm text-gray-500 py-2">لا يوجد مرضى حالياً.</div>
                        @endforelse

                        {{-- 4. رسالة لا توجد نتائج للحذف --}}
                        <div id="noRemoveResults" class="hidden text-center text-sm text-red-500 py-2">لا توجد نتائج.
                        </div>
                    </div>
                </div>
            </div>

            {{-- إضافة مرضى جدد --}}
            <div class="flex flex-col h-full mt-2">
                <label class="text-right font-bold text-gray-800 text-sm mb-2">إضافة مرضى جدد</label>

                <div class="bg-[#E6E6E6] rounded-xl p-4 h-full">
                    {{-- شريط البحث الداخلي --}}
                    <div class="relative flex items-center border-b border-gray-300 pb-2 mb-3">
                        {{-- 1. أضفنا id="searchAddInput" --}}
                        <input type="text" id="searchAddInput" placeholder="ابحث عن المريض ..."
                            class="w-full bg-transparent border-none p-0 text-sm text-gray-600 focus:ring-0 placeholder-gray-400">
                        {{-- أيقونة البحث --}}
                        <svg class="absolute left-1 top-0 w-5 h-5 text-[#800000]" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    {{-- قائمة المرضى للإضافة --}}
                    <div class="max-h-40 overflow-y-auto pr-1">
                        @forelse ($patients as $patient)
                            {{-- 2. أضفنا كلاس "add-item" هنا --}}
                            <label
                                class="add-item flex items-center justify-between bg-white rounded-full px-4 py-2.5 mb-2 cursor-pointer shadow-sm border border-transparent hover:border-[#800000]/20 transition-all">
                                {{-- 3. أضفنا كلاس "add-name" للاسم --}}
                                <span class="add-name text-sm font-bold text-gray-800">
                                    {{ $patient->user->name ?? 'بدون اسم' }}
                                </span>

                                {{-- زر الإضافة --}}
                                <div
                                    class="bg-white border border-[#800000] text-[#800000] text-[11px] font-bold px-2 py-1 rounded-md flex items-center gap-1.5 pointer-events-none">
                                    <span>إضافة</span>
                                    <input type="checkbox" name="new_patients[]" value="{{ $patient->id }}"
                                        class="w-3.5 h-3.5 rounded-sm border-[#800000] text-[#800000] focus:ring-0 pointer-events-auto cursor-pointer">
                                </div>
                            </label>
                        @empty
                            <div class="text-center text-sm text-gray-500 py-2">لا يوجد مرضى متاحين.</div>
                        @endforelse

                        {{-- 4. رسالة لا توجد نتائج للإضافة --}}
                        <div id="noAddResults" class="hidden text-center text-sm text-red-500 py-2">لا توجد نتائج.</div>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2 mt-6 flex flex-col sm:flex-row items-center justify-end gap-4">
                <a href="{{ route('appointments.index') }}"
                    class="bg-gray-200 text-gray-700 font-bold px-8 py-3 rounded-full hover:bg-gray-300 transition text-sm">
                    إلغاء
                </a>
                <button type="submit"
                    class="bg-[#8b0000] text-white font-bold px-8 py-3 rounded-full hover:bg-red-900 shadow-md transition text-sm">
                    تحديث البيانات
                </button>
            </div>

        </div>


    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // دالة ديناميكية لتفعيل البحث لأي قائمة
            function setupLiveSearch(inputId, itemClass, nameClass, noResultsId) {
                const searchInput = document.getElementById(inputId);
                const items = document.querySelectorAll(itemClass);
                const noResultsMsg = document.getElementById(noResultsId);

                if (searchInput) {
                    searchInput.addEventListener('input', function(e) {
                        const searchTerm = e.target.value.toLowerCase().trim();
                        let hasVisibleItems = false;

                        items.forEach(function(item) {
                            const name = item.querySelector(nameClass).textContent.toLowerCase();

                            if (name.includes(searchTerm)) {
                                item.style.display = 'flex'; // إظهار
                                hasVisibleItems = true;
                            } else {
                                item.style.display = 'none'; // إخفاء
                            }
                        });

                        // إظهار رسالة "لا توجد نتائج" إذا لزم الأمر
                        if (!hasVisibleItems && items.length > 0) {
                            noResultsMsg.classList.remove('hidden');
                        } else {
                            noResultsMsg.classList.add('hidden');
                        }
                    });
                }
            }

            // تفعيل البحث لقائمة الحذف
            setupLiveSearch('searchRemoveInput', '.remove-item', '.remove-name', 'noRemoveResults');

            // تفعيل البحث لقائمة الإضافة
            setupLiveSearch('searchAddInput', '.add-item', '.add-name', 'noAddResults');

        });
    </script>

</x-layout>
