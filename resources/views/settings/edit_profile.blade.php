<x-layout :title="$pageTitle" :heder="$hedarTitle">

    <div class="max-w-5xl mx-auto">





        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6 font-bold text-center">
                {{ session('error') }}
            </div>
        @endif


        <form action="{{ route('settings.update_profile') }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="bg-white rounded-[2rem] border border-gray-100 shadow-lg shadow-gray-200/50 p-8">



                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

                    <!-- الاسم -->
                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">الاسم الكامل</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            placeholder="أدخل الاسم الرباعي"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-2xl py-3.5 focus:ring-2 focus:ring-[#8b0000]/20 focus:outline-none transition-all placeholder-gray-400">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1.5 text-right">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- رقم الجوال -->
                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">رقم الجوال</label>
                        <input type="tel" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}"
                            required dir="ltr" placeholder="أدخل رقم جوالك"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-2xl py-3.5 focus:ring-2 focus:ring-[#8b0000]/20 focus:outline-none transition-all placeholder-gray-400">
                        @error('phone_number')
                            <p class="text-red-500 text-xs mt-1.5 text-right">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- البريد الإلكتروني -->
                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">البريد الإلكتروني
                            (اختياري)</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" dir="ltr"
                            placeholder="البريد الإلكتروني"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-2xl py-3.5 focus:ring-2 focus:ring-[#8b0000]/20 focus:outline-none transition-all placeholder-gray-400">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1.5 text-right">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- كلمة المرور الحالية -->
                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">
                            كلمة المرور الحالية <span class="text-xs font-normal text-gray-500">(مطلوبة فقط
                                للتغيير)</span>
                        </label>
                        <input type="password" name="current_password" dir="ltr"
                            placeholder="أدخل كلمة المرور القديمة"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-2xl py-3.5 focus:ring-2 focus:ring-[#8b0000]/20 focus:outline-none transition-all placeholder-gray-400">
                        @error('current_password')
                            <p class="text-red-500 text-xs mt-1.5 text-right font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- كلمة المرور الجديدة -->
                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">كلمة المرور الجديدة</label>
                        <input type="password" name="password" dir="ltr" placeholder="أدخل كلمة المرور الجديدة"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-2xl py-3.5 focus:ring-2 focus:ring-[#8b0000]/20 focus:outline-none transition-all placeholder-gray-400">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1.5 text-right font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- تأكيد كلمة المرور الجديدة -->
                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">تأكيد كلمة المرور
                            الجديدة</label>
                        <input type="password" name="password_confirmation" dir="ltr"
                            placeholder="أعد إدخال كلمة المرور الجديدة"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-2xl py-3.5 focus:ring-2 focus:ring-[#8b0000]/20 focus:outline-none transition-all placeholder-gray-400">
                    </div>

                </div>

                <!-- أزرار الإجراءات -->
                <div class="flex flex-wrap md:flex-nowrap justify-end gap-3 mt-10 pt-6 border-t border-gray-100">
                    <a href="{{ route('settings.index') }}"
                        class="w-full md:w-auto bg-gray-200 text-gray-700 text-center font-bold px-10 py-3.5 rounded-full hover:bg-gray-300 transition-all text-sm">
                        إلغاء
                    </a>
                    <button type="submit"
                        class="w-full md:w-auto bg-[#8b0000] text-white font-bold px-10 py-3.5 rounded-full hover:bg-red-900 shadow-lg shadow-red-900/20 transition-all transform hover:-translate-y-1 text-sm">
                        حفظ التعديلات
                    </button>
                </div>

            </div>
        </form>

    </div>

</x-layout>
