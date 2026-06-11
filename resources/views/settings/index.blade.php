<x-layout :title="$pageTitle" :heder="$hedarTitle">


    <div class="max-w-5xl mx-auto h-[calc(100vh-140px)] flex flex-col md:overflow-hidden">

        {{-- 1. عرض رسالة النجاح (تظهر عند الحذف الناجح) --}}
        @if (session('success'))
            <x-alert type="success" :timeout="session('timeout', 3000)">
                {{ session('success') }}
            </x-alert>
        @endif

        {{-- 2. عرض رسالة الخطأ المنفردة (تظهر عندما يرفض السيرفس الحذف) --}}
        @if (session('error'))
            <x-alert type="error" :timeout="session('timeout', 7000)">
                {{ session('error') }}
            </x-alert>
        @endif

        {{-- 3. عرض أخطاء التحقق الأخرى (إن وجدت) --}}
        @if ($errors->any())
            <x-alert type="error" :timeout="session('timeout', 7000)">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif



            <div class="flex flex-col items-center justify-center border-b border-gray-100 pb-8 mb-8 shrink-0">
                <div
                    class="w-16 h-16 bg-[#8b0000] text-white rounded-full flex items-center justify-center text-4xl font-bold mb-4 shadow-lg shadow-red-900/20">
                    {{ mb_substr($user->name, 0, 1) }}
                </div>

                <h3 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h3>
                <span class="bg-red-50 text-[#8b0000] px-4 py-1 rounded-full text-sm font-bold mt-2">
                    {{ $user->role == 'admin' ? 'مدير النظام' : ($user->role == 'nurse' ? 'ممرض' : 'مريض') }}
                </span>
            </div>

            <div class="flex justify-center mt-auto pt-6 border-t border-gray-100 shrink-0">
                <a href="{{ route('settings.edit_profile') }}"
                    class="bg-[#8b0000] text-white font-bold px-10 py-3.5 rounded-full hover:bg-red-900 shadow-lg shadow-red-900/20 transition-all transform hover:-translate-y-1 text-sm flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path
                            d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                    </svg>
                    تعديل البيانات
                </a>

            </div>
            <div class="flex justify-center mt-auto pt-6 border-t border-gray-100 shrink-0">
                <a href="{{ route('backups.index') }}"
                    class="bg-[#8b0000] text-white font-bold px-10 py-3.5 rounded-full hover:bg-red-900 shadow-lg shadow-red-900/20 transition-all transform hover:-translate-y-1 text-sm flex items-center gap-2">

                    النسخ الاحتياطي
                </a>
            </div>

        </div>



</x-layout>
