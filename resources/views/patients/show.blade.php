<x-layout :title="$pageTitle" :heder="$hedarTitle">


    <div class="bg-white shadow-md rounded-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-6 border-b pb-4">
            <h2 class="text-2xl font-bold text-gray-800"></h2>
            <a href="{{ url()->previous() }}"
                class="h-12 px-5 flex items-center justify-center gap-2 bg-white border border-slate-200 text-gray-700 rounded-2xl text-sm font-bold hover:bg-slate-50 hover:border-slate-300 hover:text-gray-900 hover:shadow-md hover:-translate-y-1 transition-all duration-300 active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>رجوع</span>
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6">

            {{-- قسم بيانات المريض (مدمج: أساسية + طبية) --}}
            <div class="p-5 bg-gray-50 rounded-lg border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-200 pb-2">بيانات المريض</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <span class="text-sm text-gray-500">الاسم الكامل</span>
                        <div class="font-bold text-gray-800">{{ $patient->name }}</div>
                    </div>

                    <div>
                        <span class="text-sm text-gray-500">رقم الجوال</span>
                        <div class="font-bold text-gray-800">{{ $patient->phone_number ?? '-' }}</div>
                    </div>

                    <div>
                        <span class="text-sm text-gray-500">البريد الإلكتروني</span>
                        <div class="font-bold text-gray-800">{{ $patient->email ?? '-' }}</div>
                    </div>

                    <div>
                        <span class="text-sm text-gray-500">تاريخ الميلاد</span>
                        <div class="font-bold text-gray-800">
                            {{ optional($patient->patientInfo)->birth_day ? optional($patient->patientInfo)->birth_day->format('Y-m-d') : '-' }}
                        </div>
                    </div>

                    <div>
                        <span class="text-sm text-gray-500">العمر</span>
                        <div class="font-bold text-gray-800">
                            {{ optional($patient->patientInfo)->age ? optional($patient->patientInfo)->age . ' سنة' : 'غير معروف' }}
                        </div>
                    </div>

                    <div>
                        <span class="text-sm text-gray-500">الجنس</span>
                        <div class="font-bold text-gray-800">
                            {{ optional($patient->patientInfo)->gender == 'male' ? 'ذكر' : (optional($patient->patientInfo)->gender == 'female' ? 'أنثى' : '-') }}
                        </div>
                    </div>

                    <div>
                        <span class="text-sm text-gray-500">العنوان</span>
                        <div class="font-bold text-gray-800">{{ optional($patient->patientInfo)->address ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <span class="text-sm text-gray-500">حالة العدوى</span>
                        <div class="font-bold mt-1">
                            @if (optional($patient->patientInfo)->is_infectious)
                                <span
                                    class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs">معدي</span>
                            @else
                                <span
                                    class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">غير
                                    معدي</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <span class="text-sm text-gray-500">الحالة العامة</span>
                        <div class="font-bold text-gray-800">{{ $patient->patientInfo->status_label ?? '-' }}</div>
                    </div>
                </div>
            </div>

            {{-- قسم بيانات المرافق --}}
            <div class="p-5 bg-gray-50 rounded-lg border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-200 pb-2">بيانات المرافق</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <span class="text-sm text-gray-500">اسم المرافق</span>
                        <div class="font-bold text-gray-800">
                            {{ optional($patient->patientInfo)->name_companion ?? '-' }}</div>
                    </div>

                    <div>
                        <span class="text-sm text-gray-500">جوال المرافق</span>
                        <div class="font-bold text-gray-800">
                            {{ optional($patient->patientInfo)->phone_number_companion ?? '-' }}</div>
                    </div>

                    <div>
                        <span class="text-sm text-gray-500">صلة القرابة</span>
                        <div class="font-bold text-gray-800">
                            {{ optional($patient->patientInfo)->relation_companion ?? '-' }}</div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</x-layout>
