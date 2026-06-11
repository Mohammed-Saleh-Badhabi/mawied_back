<x-layout-login>
    <div class="max-w-5xl w-full flex flex-col md:flex-row items-center gap-8 md:gap-16">

        <div class="w-full md:w-1/2">
            <div class="bg-white p-8 md:p-12 rounded-[2rem] shadow-sm border border-gray-100 hover:scale-110 transition-all duration-300">
                <h1 class="text-3xl font-bold text-[#800000] mb-8">تسجيل الدخول</h1>

                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">اسم المستخدم </label>

                        <input type="text"  name="login" value="{{ old('login') }}" autocomplete="off"
                            placeholder="  ادخل اسم المستخدم"
                            class="w-full px-4 py-3 rounded-xl border @error('phone_number') border-red-500 @else border-gray-200 @enderror ...">

                        @error('phone_number')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">كلمة المرور</label>
                        <input type="password" name="password" placeholder="أدخل كلمة المرور" autocomplete="new-password"
                            class="w-full px-4 py-3 rounded-xl border @error('password') border-red-500 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] transition-all text-sm">

                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror


                    </div>

                    <button type="submit"
                        class="w-full bg-[#800000] text-white font-bold py-3 rounded-xl hover:bg-[#600000] transition-colors shadow-lg shadow-red-900/20">
                        تسجيل الدخول
                    </button>
                </form>


            </div>
        </div>

        <div class="w-full md:w-1/2 flex justify-center hover:scale-110 transition-all duration-300">
            <img src="{{ asset('images/logooo.png') }}" alt="logo"
            class="w-full max-w-md drop-shadow-2xl">
        </div>

    </div>
</x-layout-login>
