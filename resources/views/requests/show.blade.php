<x-layout>
    <div class="p-6">
    <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        {{-- الهيدر --}}
        <div class="bg-[#8b0000] p-6 text-white flex justify-between items-center">
            <h2 class="text-xl font-bold">ملف بيانات الطلب</h2>
            <a href="{{ route('dashboard') }}" class="text-sm bg-white/20 px-4 py-2 rounded-lg hover:bg-white/30 transition">عودة </a>
        </div>

        <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-10">
            {{-- العمود الأول: البيانات الأساسية --}}
            <div class="space-y-4">
                <h3 class="text-[#8b0000] font-bold border-b pb-2">المعلومات الشخصية</h3>
                <div class="flex justify-between text-sm"><span class="text-gray-500">الاسم:</span> <span class="font-bold">{{ $user->name }}</span></div>
                <div class="flex justify-between text-sm"><span class="text-gray-500">رقم الهاتف:</span> <span class="font-bold">{{ $user->phone_number }}</span></div>
                <div class="flex justify-between text-sm"><span class="text-gray-500">الجنس:</span> <span class="font-bold">{{ $user->patientInfo->gender == 'male' ? 'ذكر' : 'أنثى' }}</span></div>
                <div class="flex justify-between text-sm"><span class="text-gray-500">تاريخ الميلاد:</span> <span class="font-bold">{{ $user->patientInfo->birth_day }}</span></div>
                <div class="flex justify-between text-sm"><span class="text-gray-500">العنوان:</span> <span class="font-bold">{{ $user->patientInfo->address }}</span></div>
            </div>

            {{-- العمود الثاني: بيانات الطوارئ والمرافق --}}
            <div class="space-y-4">
                <h3 class="text-[#8b0000] font-bold border-b pb-2">بيانات المرافق</h3>
                <div class="flex justify-between text-sm"><span class="text-gray-500">اسم المرافق:</span> <span class="font-bold">{{ $user->patientInfo->name_companion }}</span></div>
                <div class="flex justify-between text-sm"><span class="text-gray-500">صلة القرابة:</span> <span class="font-bold">{{ $user->patientInfo->relation_companion }}</span></div>
                <div class="flex justify-between text-sm"><span class="text-gray-500">هاتف المرافق:</span> <span class="font-bold">{{ $user->patientInfo->phone_number_companion }}</span></div>
                <div class="mt-4 p-3 bg-red-50 rounded-xl">
                    <span class="text-xs text-red-800 font-bold block mb-1">الحالة الصحية:</span>
                    <span class="text-sm {{ $user->patientInfo->is_infectious ? 'text-red-600' : 'text-green-600' }} font-bold">
                        {{ $user->patientInfo->is_infectious ? '⚠️ مريض معدي' : '✅ مريض غير معدي' }}
                    </span>
                </div>
            </div>
        </div>


    </div>
</div>
</x-layout>
