<x-layout :title="$pageTitle" :heder="$hedarTitle">



        <form action="{{ route('nurses.update', $nurse->id) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-8">

                <h3 class="text-xl font-bold text-[#8b0000] border-b border-gray-100 pb-3 mb-6">بيانات الممرض</h3>

                @if ($errors->any())
                    <div
                        class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm font-bold">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">الاسم</label>
                        <input type="text" name="name" value="{{ old('name', $nurse->name) }}" required
                            placeholder="أدخل الاسم الرباعي"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                        @error('name')
                            <p class="mt-1 text-xs text-red-600 font-bold text-right">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">رقم الجوال</label>
                        <input type="text" name="phone_number"
                            value="{{ old('phone_number', $nurse->phone_number) }}" required
                            placeholder="أدخل رقم جوالك"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                        @error('phone_number')
                            <p class="mt-1 text-xs text-red-600 font-bold text-right">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">
                            البريد الإلكتروني (اختياري)
                        </label>
                        <input type="email" name="email" value="{{ old('email', $nurse->email) }}" dir="ltr"
                            placeholder="البريد الإلكتروني" autocomplete="off"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000]">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">حالة التفعيل</label>
                        <select name="is_active"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] outline-none">
                            <option value="1" {{ old('is_active', $nurse->is_active) == 1 ? 'selected' : '' }}>مفعل
                            </option>
                            <option value="0" {{ old('is_active', $nurse->is_active) == 0 ? 'selected' : '' }}>غير
                                مفعل</option>
                        </select>
                        @error('is_active')
                            <p class="mt-1 text-xs text-red-600 font-bold text-right">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">
                            كلمة المرور
                        </label>
                        <input type="password" name="password" autocomplete="new-password"
                            placeholder="كلمة المرور الجديدة (اختياري)"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">
                            تأكيد كلمة المرور
                        </label>
                        <input type="password" name="password_confirmation" autocomplete="new-password"
                            placeholder="تأكيد كلمة المرور الجديدة"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-10 pt-6 border-t border-gray-100">
                    <a href="{{ url()->previous() }}"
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



</x-layout>
