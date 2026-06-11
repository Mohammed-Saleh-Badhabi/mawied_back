<x-layout title="تعديل الغرفة" heder="تعديل بيانات الغرفة والأسرة">



    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">



        <form action="{{ route('rooms.update', $room->id) }}" method="POST" novalidate class="p-8 space-y-6">
            @csrf
            @method('PUT')

            {{-- بيانات الغرفة --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- رقم الغرفة --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-2">رقم الغرفة</label>
                    <input type="text" name="room_number" value="{{ old('room_number', $room->room_number) }}" required
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-[#800000] outline-none">

                    @error('room_number')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- عدد الأسرة --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        عدد الأسرة الحالي: {{ $currentBedsCount }}
                    </label>

                    <input type="number" name="beds_count" value="{{ old('beds_count', $currentBedsCount) }}"
                        min="1" max="30" required
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-[#800000] outline-none">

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
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-[#800000] outline-none">
                        <option value="saturday" {{ old('day', $room->day) == 'saturday' ? 'selected' : '' }}>السبت
                        </option>
                        <option value="sunday" {{ old('day', $room->day) == 'sunday' ? 'selected' : '' }}>الأحد</option>
                        <option value="monday" {{ old('day', $room->day) == 'monday' ? 'selected' : '' }}>الاثنين</option>
                        <option value="tuesday" {{ old('day', $room->day) == 'tuesday' ? 'selected' : '' }}>الثلاثاء
                        </option>
                        <option value="wednesday" {{ old('day', $room->day) == 'wednesday' ? 'selected' : '' }}>الأربعاء
                        </option>
                        <option value="thursday" {{ old('day', $room->day) == 'thursday' ? 'selected' : '' }}>الخميس
                        </option>
                    </select>

                    @error('day')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- الوقت --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-2">الوقت</label>
                    <input type="time" name="appointment_time" required value="{{ old('appointment_time', $room->appointment_time ? \Carbon\Carbon::parse($room->appointment_time)->format('H:i') : '') }}"
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] outline-none text-right">
                    @error('appointment_time')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- العزل --}}
            <div class="bg-red-50 p-4 rounded-2xl border border-red-100 flex items-center gap-3">

                <input type="hidden" name="is_infectious" value="0">

                <input type="checkbox" name="is_infectious" value="1"
                    {{ old('is_infectious', $room->is_infectious) ? 'checked' : '' }}
                    class="w-5 h-5 text-[#800000] rounded">

                <span class="text-[#800000] font-medium">غرفة مخصصة للعزل</span>
            </div>

            {{-- أزرار --}}
            <div class="md:col-span-2 mt-6 flex flex-col sm:flex-row items-center justify-end gap-4">



                <a href="{{ route('rooms.index') }}"
                    class="bg-gray-200 text-gray-700 font-bold px-8 py-3 rounded-full hover:bg-gray-300 transition text-sm">
                    إلغاء
                </a>

                <button type="submit"
                    class="bg-[#8b0000] text-white font-bold px-8 py-3 rounded-full hover:bg-red-900 shadow-md transition text-sm">
                    حفظ التغييرات
                </button>

            </div>

        </form>

    </div>



</x-layout>
