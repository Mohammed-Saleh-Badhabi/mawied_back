<x-layout :title="$pageTitle" :heder="$hedarTitle">

        <form action="{{ route('nurses.store') }}" method="POST" novalidate>
            @csrf

            <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-8">

                <h3 class="text-xl font-bold text-[#8b0000] border-b border-gray-100 pb-3 mb-6">بيانات الممرض</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

                    <div>
                        <label for="name" class="block text-sm font-bold text-black mb-2 text-right">الاسم</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required
                            autocomplete="name" placeholder="أدخل الاسم الرباعي"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400" />
                        @error('name')
                            <p class="text-red-500 text-xs mt-1 text-right font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone_number" class="block text-sm font-bold text-black mb-2 text-right">رقم
                            الجوال</label>
                        <input id="phone_number" type="text" name="phone_number" value="{{ old('phone_number') }}"
                            required placeholder="أدخل رقم جوالك"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400" />
                        @error('phone_number')
                            <p class="text-red-500 text-xs mt-1 text-right font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-bold text-black mb-2 text-right">البريد
                            الإلكتروني</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                            autocomplete="off" dir="ltr" placeholder="أدخل البريد الإلكتروني"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400" />
                        @error('email')
                            <p class="text-red-500 text-xs mt-1 text-right font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">كلمة المرور</label>
                        <input type="password" name="password" required autocomplete="new-password" placeholder="أدخل كلمة المرور"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1 text-right font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">تأكيد كلمة المرور</label>
                        <input type="password" name="password_confirmation" required placeholder="تأكيد كلمة المرور"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-10 pt-6 border-t border-gray-100">
                    <a href="{{ route('nurses.index') }}"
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
