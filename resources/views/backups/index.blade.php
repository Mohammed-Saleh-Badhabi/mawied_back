<x-layout :title="$pageTitle" :heder="$hedarTitle">

    <div
        class="bg-white rounded-3xl p-6 lg:p-8 flex flex-wrap lg:flex-nowrap items-center justify-between gap-6 shadow-lg shadow-gray-200/50 border border-slate-100/80 transition-all hover:shadow-xl hover:shadow-gray-200/60">

        <!-- قسم البحث والفلترة -->
        <form method="GET" action="{{ route('backups.index') }}" class="flex items-center flex-1 w-full max-w-3xl gap-4">

            <div class="relative flex-1 group">
                <button type="submit" title="بحث"
                    class="absolute inset-y-0 right-0 flex items-center pr-5 text-gray-400 group-focus-within:text-[#800000] hover:text-[#800000] hover:scale-110 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>

                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="ابحث باسم الملف (مثال: daily, monthly).."
                    class="w-full h-12 pr-14 pl-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-[#800000]/10 focus:border-[#800000] text-sm text-gray-700 placeholder-gray-400 transition-all duration-300 hover:border-gray-300 hover:bg-white">
            </div>

            <!-- زر وصندوق الفلترة -->
            <div class="relative">
                <button id="filterBtn" type="button" title="تصفية متقدمة"
                    class="w-12 h-12 shrink-0 flex items-center justify-center text-[#800000] bg-red-50/80 border border-red-100/50 rounded-2xl hover:bg-[#800000] hover:text-white hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 4.5h14.25M3 9h9.75M3 13.5h5.25m5.25-.75L17.25 9m0 0L21 12.75M17.25 9v12" />
                    </svg>
                </button>

                <!-- صندوق الفلاتر -->
                <div id="filterBox"
                    class="hidden absolute left-0 mt-4 w-72 bg-white border border-slate-100 rounded-3xl shadow-2xl shadow-gray-200/50 p-6 z-50 animate-in fade-in zoom-in duration-200">
                    <div class="space-y-5">
                        <h4 class="font-bold text-gray-800 border-b border-slate-100 pb-3 mb-3">خيارات التصفية</h4>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">نوع النسخة</label>
                            <select name="type"
                                class="w-full h-11 bg-slate-50 border-slate-200 rounded-xl px-4 text-sm focus:ring-[#800000] focus:border-[#800000] transition-colors hover:bg-white hover:border-gray-300">
                                <option value="">الكل</option>
                                <option value="daily" {{ request('type') == 'daily' ? 'selected' : '' }}>يومي</option>
                                <option value="monthly" {{ request('type') == 'monthly' ? 'selected' : '' }}>شهري
                                </option>
                                <option value="yearly" {{ request('type') == 'yearly' ? 'selected' : '' }}>سنوي</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">الترتيب حسب</label>
                            <select name="sort"
                                class="w-full h-11 bg-slate-50 border-slate-200 rounded-xl px-4 text-sm focus:ring-[#800000] focus:border-[#800000] transition-colors hover:bg-white hover:border-gray-300">
                                <option value="newest"
                                    {{ request('sort') == 'newest' || !request('sort') ? 'selected' : '' }}>الأحدث
                                    (الافتراضي)</option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>الأقدم
                                </option>
                                <option value="largest" {{ request('sort') == 'largest' ? 'selected' : '' }}>الأكبر
                                    حجماً</option>
                                <option value="smallest" {{ request('sort') == 'smallest' ? 'selected' : '' }}>الأصغر
                                    حجماً</option>
                            </select>
                        </div>

                        <button type="submit"
                            class="w-full h-11 mt-2 bg-[#800000] text-white rounded-xl font-bold hover:bg-[#600000] hover:shadow-lg hover:shadow-red-900/40 hover:-translate-y-1 transition-all duration-300 active:scale-95">
                            تطبيق الفرز
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <!-- قسم أزرار الإجراءات -->
        <div class="flex items-center gap-3 w-full lg:w-auto">

            <form action="{{ route('backups.create') }}" method="POST">
                @csrf

                <button
                    class="h-12 px-6 flex-1 lg:flex-none flex items-center justify-center gap-2 bg-[#800000] text-white rounded-2xl text-sm font-bold shadow-lg shadow-red-900/20 hover:bg-[#600000] hover:shadow-xl hover:shadow-red-900/40 hover:-translate-y-1 transition-all duration-300 active:scale-95">
                    إنشاء نسخة احتياطية
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterBtn = document.getElementById('filterBtn');
            const filterBox = document.getElementById('filterBox');

            if (filterBtn && filterBox) {

                filterBtn.addEventListener('click', function(e) {
                    filterBox.classList.toggle('hidden');
                });


                document.addEventListener('click', function(e) {
                    if (!filterBtn.contains(e.target) && !filterBox.contains(e.target)) {
                        filterBox.classList.add('hidden');
                    }
                });
            }
        });
    </script>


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


    <div class="p-6">

        <div class="mt-6 bg-white rounded-2xl shadow overflow-hidden">

            <table class="w-full text-center">

                <thead class="bg-[#800000] text-white">

                    <tr>
                        <th class="p-4">اسم الملف</th>
                        <th class="p-4">النوع</th>
                        <th class="p-4">الحجم</th>
                        <th class="p-4">تاريخ الإنشاء</th>
                        <th class="p-4">العمليات</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($files as $file)
                        @php
                            $name = $file->getFilename();

                            if (str_contains($name, 'daily')) {
                                $type = 'يومي';
                            } elseif (str_contains($name, 'monthly')) {
                                $type = 'شهري';
                            } elseif (str_contains($name, 'yearly')) {
                                $type = 'سنوي';
                            } else {
                                $type = 'يدوي';
                            }
                        @endphp

                        <tr class="border-b hover:bg-gray-50 transition-colors">

                            <td class="p-4">
                                {{ $name }}
                            </td>

                            <td class="p-4">
                                {{ $type }}
                            </td>

                            <td class="p-4">
                                {{ round($file->getSize() / 1024 / 1024, 2) }} MB
                            </td>

                            <td class="p-4">
                                {{ date('Y-m-d H:i', $file->getMTime()) }}
                            </td>

                            <td class="p-4 flex justify-center gap-2">

                                <a href="{{ route('backups.download', $name) }}"
                                    class="bg-gray-100 text-red-600 px-4 py-1 rounded shadow-sm hover:bg-gray-200 text-xs border border-gray-200">
                                    تنزيل
                                </a>

                                <form action="{{ route('backups.delete', $name) }}" method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="bg-[#800000] text-white px-4 py-1 rounded shadow-sm hover:bg-red-900 text-xs transition duration-200">
                                        حذف
                                    </button>

                                </form>

                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-20 text-gray-500">


                                    لا توجد ملفات نسخ احتياطي حالياً.

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
</x-layout>
