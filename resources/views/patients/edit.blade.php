<x-layout :title="$pageTitle" :heder="$hedarTitle">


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

    <form action="{{ route('patients.update', $patient->id) }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-8">

            <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-8">

                <h3 class="text-xl font-bold text-[#8b0000] text-center mb-8">
                    بيانات المريض
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">
                            الاسم
                        </label>
                        <input type="text" name="name" value="{{ old('name', $patient->name) }}" required
                            placeholder="أدخل الاسم الرباعي"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">
                            الجنس
                        </label>
                        <select name="gender"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000]">
                            <option value="" disabled>نوع الجنس</option>
                            <option value="male"
                                {{ old('gender', optional($patient->patientInfo)->gender) == 'male' ? 'selected' : '' }}>
                                ذكر
                            </option>
                            <option value="female"
                                {{ old('gender', optional($patient->patientInfo)->gender) == 'female' ? 'selected' : '' }}>
                                أنثى
                            </option>
                        </select>
                        @error('gender')
                            <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">تاريخ الميلاد</label>
                        <input type="date" name="birth_day" value="{{ old('birth_day', optional($patient->patientInfo)->birth_day ? \Carbon\Carbon::parse($patient->patientInfo->birth_day)->format('Y-m-d') : '') }}" required
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] [&::-webkit-datetime-edit]:block [&::-webkit-datetime-edit]:text-center">
                        @error('birth_day')
                            <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">
                            رقم الجوال
                        </label>
                        <input type="text" name="phone_number"
                            value="{{ old('phone_number', $patient->phone_number) }}" required
                            placeholder="أدخل رقم الجوال"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                        @error('phone_number')
                            <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">
                            العنوان
                        </label>
                        <input type="text" name="address"
                            value="{{ old('address', optional($patient->patientInfo)->address) }}" required
                            placeholder="أدخل عنوانك الحالي"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000] placeholder-gray-400">
                        @error('address')
                            <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">
                            البريد الإلكتروني (اختياري)
                        </label>
                        <input type="email" name="email" value="{{ old('email', $patient->email) }}" dir="ltr"
                            placeholder="البريد الإلكتروني" autocomplete="off"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000]">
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

                    <div class="col-span-1 md:col-span-2">
                        <hr class="border-gray-200">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">
                            الحالة
                        </label>
                        <select name="status"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000]">
                            <option value="active"
                                {{ old('status', optional($patient->patientInfo)->status) == 'active' ? 'selected' : '' }}>
                                نشط
                            </option>
                            <option value="inactive"
                                {{ old('status', optional($patient->patientInfo)->status) == 'inactive' ? 'selected' : '' }}>
                                غير نشط
                            </option>
                            <option value="recovered"
                                {{ old('status', optional($patient->patientInfo)->status) == 'recovered' ? 'selected' : '' }}>
                                متعافي
                            </option>
                            <option value="traveling"
                                {{ old('status', optional($patient->patientInfo)->status) == 'traveling' ? 'selected' : '' }}>
                                مسافر
                            </option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-xs mt-1 text-right">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-center gap-3 bg-[#e6e6e6] rounded-full p-3 self-end h-[46px]">
                        <label class="text-sm font-bold text-black cursor-pointer">
                            هل المريض مصاب بعدوى؟
                        </label>
                        <input type="hidden" name="is_infectious" value="0">
                        <input type="checkbox" name="is_infectious" value="1"
                            {{ optional($patient->patientInfo)->is_infectious ? 'checked' : '' }}
                            class="w-4 h-4 text-[#8b0000] rounded focus:ring-[#8b0000] bg-white border-gray-300">
                    </div>

                </div>
            </div>

            <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-8">

                <h3 class="text-xl font-bold text-[#8b0000] text-center mb-8">
                    بيانات المرافق
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">
                            الاسم
                        </label>
                        <input type="text" name="name_companion"
                            value="{{ old('name_companion', optional($patient->patientInfo)->name_companion) }}"
                            placeholder="أدخل الاسم الرباعي"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000]">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">
                            رقم الجوال
                        </label>
                        <input type="text" name="phone_number_companion"
                            value="{{ old('phone_number_companion', optional($patient->patientInfo)->phone_number_companion) }}"
                            placeholder="أدخل رقم الجوال"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000]">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2 text-right">
                            صلة القرابة
                        </label>
                        <input type="text" name="relation_companion"
                            value="{{ old('relation_companion', optional($patient->patientInfo)->relation_companion) }}"
                            placeholder="أدخل صلة القرابة"
                            class="w-full bg-[#e6e6e6] border-none text-gray-600 text-center text-sm rounded-full py-3 focus:ring-1 focus:ring-[#8b0000]">
                    </div>

                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('patients.index') }}"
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
