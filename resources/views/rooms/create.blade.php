<x-layout :title="$pageTitle" :heder="$hedarTitle">

        <form action="{{ route('rooms.store') }}" method="POST" novalidate class="p-8 space-y-6 ">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- رقم الغرفة --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-2">رقم الغرفة</label>
                    <input type="text" name="room_number" required value="{{ old('room_number') }}"
                        placeholder="مثلاً: 101"
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] outline-none">

                    @error('room_number')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- عدد الأسرة --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-2">عدد الأسرة</label>
                    <input type="number" name="beds_count" min="1" max="30" required
                        value="{{ old('beds_count') }}" placeholder="أدخل العدد"
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] outline-none">

                    @error('beds_count')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- اليوم --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-2">اليوم</label>
                    <select name="day" required
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] outline-none">
                        <option value="">اختر اليوم</option>
                        <option value="saturday" {{ old('day') == 'saturday' ? 'selected' : '' }}>السبت</option>
                        <option value="sunday" {{ old('day') == 'sunday' ? 'selected' : '' }}>الأحد</option>
                        <option value="monday" {{ old('day') == 'monday' ? 'selected' : '' }}>الاثنين</option>
                        <option value="tuesday" {{ old('day') == 'tuesday' ? 'selected' : '' }}>الثلاثاء</option>
                        <option value="wednesday" {{ old('day') == 'wednesday' ? 'selected' : '' }}>الأربعاء</option>
                        <option value="thursday" {{ old('day') == 'thursday' ? 'selected' : '' }}>الخميس</option>
                    </select>

                    @error('day')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- الوقت --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-2">الوقت</label>
                    <input type="time" name="appointment_time" required value="{{ old('appointment_time') }}"
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] outline-none text-right">
                    @error('appointment_time')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- الغرفة عزل --}}
            <div class="bg-red-50 p-4 rounded-2xl border border-red-100 flex items-center gap-3">

                <input type="hidden" name="is_infectious" value="0">

                <input type="checkbox" name="is_infectious" value="1"
                    {{ old('is_infectious', 0) == 1 ? 'checked' : '' }}
                    class="w-5 h-5 text-[#800000] rounded focus:ring-[#800000]">

                <span class="text-[#800000] font-medium">هل الغرفة مخصصة للعزل؟</span>

            </div>

     

              <div class="md:col-span-2 mt-6 flex flex-col sm:flex-row items-center justify-end gap-4">
                    <a href="{{ route('rooms.index') }}"
                        class="bg-gray-200 text-gray-700 font-bold px-8 py-3 rounded-full hover:bg-gray-300 transition text-sm">
                        إلغاء
                    </a>
                    <button type="submit"
                        class="bg-[#8b0000] text-white font-bold px-8 py-3 rounded-full hover:bg-red-900 shadow-md transition text-sm">
                        حفظ البيانات
                    </button>
                </div>

        </form>

    </div>

</x-layout>
