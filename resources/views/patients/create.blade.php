<x-layout :title="$pageTitle" :heder="$hedarTitle">



    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6 font-bold text-center">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('patients.store') }}" method="POST" novalidate>
        @csrf



        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-8">

            <h3 class="text-xl font-bold text-[#8b0000] border-b border-gray-100 pb-3 mb-6">بيانات المريض</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

                <!-- الاسم -->
                <div>
                    <label class="block text-sm font-bold text-black mb-2 text-right">الاسم</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        placeholder="أدخل الاسم الرباعي"
                        class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                    @enderror
                </div>

                <!-- الجنس -->
                <div>
                    <label class="block text-sm font-bold text-black mb-2 text-right">الجنس</label>
                    <select name="gender" required
                        class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000]">
                        <option value="" disabled {{ old('gender') ? '' : 'selected' }}>نوع الجنس</option>
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                    </select>
                    @error('gender')
                        <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                    @enderror
                </div>

                <!-- تاريخ الميلاد -->
                <div>
                    <label class="block text-sm font-bold text-black mb-2 text-right">تاريخ الميلاد</label>
                    <input type="date" name="birth_day" value="{{ old('birth_day') }}" required
                        class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] [&::-webkit-datetime-edit]:block [&::-webkit-datetime-edit]:text-center">
                    @error('birth_day')
                        <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                    @enderror
                </div>

                <!-- رقم الجوال -->
                <div>
                    <label class="block text-sm font-bold text-black mb-2 text-right">رقم الجوال</label>
                    <input type="tel" name="phone_number" value="{{ old('phone_number') }}" required dir="ltr"
                        placeholder="أدخل رقم جوالك"
                        class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                    @error('phone_number')
                        <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                    @enderror
                </div>

                <!-- العنوان -->
                <div>
                    <label class="block text-sm font-bold text-black mb-2 text-right">العنوان</label>
                    <input type="text" name="address" value="{{ old('address') }}" required
                        placeholder="أدخل عنوانك الحالي"
                        class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                    @error('address')
                        <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                    @enderror
                </div>

                <!-- البريد الإلكتروني -->
                <div>
                    <label class="block text-sm font-bold text-black mb-2 text-right">البريد الإلكتروني
                        (اختياري)</label>
                    <input type="email" name="email" value="{{ old('email') }}" dir="ltr"
                        autocomplete="off" placeholder="البريد الإلكتروني"
                        class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                    @enderror
                </div>

                <!-- كلمة المرور -->
                <div>
                    <label class="block text-sm font-bold text-black mb-2 text-right">كلمة المرور</label>
                    <input type="password" name="password" id="password" required dir="ltr"
                        autocomplete="new-password" placeholder="أدخل كلمة المرور"
                        class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1 text-right font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- تأكيد كلمة المرور -->
                <div>
                    <label class="block text-sm font-bold text-black mb-2 text-right">تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        dir="ltr" placeholder="تأكيد كلمة المرور"
                        class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                </div>

                <!-- الحالة -->
                <div>
                    <label class="block text-sm font-bold text-black mb-2 text-right">الحالة</label>
                    <select name="status"
                        class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000]">
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>نشط</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                        <option value="recovered" {{ old('status') == 'recovered' ? 'selected' : '' }}>متعافي</option>
                        <option value="traveling" {{ old('status') == 'traveling' ? 'selected' : '' }}>مسافر</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                    @enderror
                </div>

                <!-- هل المريض مصاب بعدوى؟ -->
                <div class="flex items-center justify-center gap-3 bg-[#e6e6e6] rounded-full p-3 mt-[28px]">
                    <label class="text-sm font-bold text-black cursor-pointer">هل المريض مصاب بعدوى؟</label>
                    <input type="hidden" name="is_infectious" value="0">
                    <input type="checkbox" name="is_infectious" value="1"
                        {{ old('is_infectious') ? 'checked' : '' }}
                        class="w-4 h-4 text-[#8b0000] rounded focus:ring-[#8b0000] bg-white border-gray-300">
                </div>

            </div>

            <h3 class="text-xl font-bold text-[#8b0000] border-b border-gray-100 pb-3 mt-10 mb-6">بيانات المرافق</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

                <!-- اسم المرافق -->
                <div>
                    <label class="block text-sm font-bold text-black mb-2 text-right">الاسم</label>
                    <input type="text" name="name_companion" value="{{ old('name_companion') }}" required
                        placeholder="أدخل الاسم الرباعي"
                        class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                    @error('name_companion')
                        <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                    @enderror
                </div>

                <!-- رقم جوال المرافق -->
                <div>
                    <label class="block text-sm font-bold text-black mb-2 text-right">رقم الجوال</label>
                    <input type="tel" name="phone_number_companion" value="{{ old('phone_number_companion') }}"
                        required dir="ltr" placeholder="أدخل رقم جوالك"
                        class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                    @error('phone_number_companion')
                        <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                    @enderror
                </div>

                <!-- صلة القرابة -->
                <div>
                    <label class="block text-sm font-bold text-black mb-2 text-right">صلة القرابة</label>
                    <input type="text" name="relation_companion" value="{{ old('relation_companion') }}" required
                        placeholder="أدخل صلة القرابة"
                        class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                    @error('relation_companion')
                        <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="flex justify-end gap-3 mt-10 pt-6 border-t border-gray-100">
                <a href="{{ route('patients.index') }}"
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

</x-layout>
