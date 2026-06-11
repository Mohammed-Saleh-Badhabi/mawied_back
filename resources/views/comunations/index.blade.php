<x-layout :title="$pageTitle" :heder="$hedarTitle">




        <div
                class="bg-white rounded-3xl p-6 lg:p-8 flex flex-wrap lg:flex-nowrap items-center justify-between gap-6 shadow-lg shadow-gray-200/50 border border-slate-100/80 transition-all hover:shadow-xl hover:shadow-gray-200/60">


            <form method="GET" action="{{ route('comunations.index') }}" class="flex items-center w-full max-w-md gap-4">
                <div class="relative w-full group">
                    <button type="submit" title="بحث"
                        class="absolute inset-y-0 right-0 flex items-center pr-5 text-gray-400 group-focus-within:text-[#800000] hover:text-[#800000] hover:scale-110 transition-all duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>

                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="ابحث بالعنوان أو الرابط .."
                        class="w-full h-12 pr-14 pl-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-[#800000]/10 focus:border-[#800000] text-sm text-gray-700 placeholder-gray-400 transition-all duration-300 hover:border-gray-300 hover:bg-white">
                </div>
            </form>


            <div class="flex items-center w-full lg:w-auto">
                <a href="{{ route('comunations.create') }}"
                    class="h-12 px-6 flex-1 lg:flex-none flex items-center justify-center gap-2 bg-[#800000] text-white rounded-2xl text-sm font-bold shadow-lg shadow-red-900/20 hover:bg-[#600000] hover:shadow-xl hover:shadow-red-900/40 hover:-translate-y-1 transition-all duration-300 active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>إضافة جديد</span>
                </a>
            </div>

        </div>




    <div class="bg-white shadow-lg overflow-hidden rounded-[1rem] border mt-7">

        <table class="min-w-full text-right">

            <thead class="bg-[#800000] text-white">
                @php
                    $tableDeHed = 'px-6 py-4 font-bold text-sm text-center whitespace-nowrap';
                @endphp

                <tr>
                    <th class="{{ $tableDeHed }}">العنوان</th>
                    <th class="{{ $tableDeHed }}">الرابط</th>
                    <th class="{{ $tableDeHed }}">الإجراءات</th>
                </tr>
            </thead>

            <tbody class="divide-y">

                @forelse ($comunations as $item)
                    <tr>
                        <td class="px-6 py-4 font-bold text-center">{{ $item->title }}</td>

                        <td class="px-6 py-4 text-blue-600 dir-ltr text-center">
                            {{ $item->url }}
                        </td>

                        <td class="px-6 py-4 flex justify-center gap-4">

                            <a href="{{ route('comunations.edit', $item->id) }}"
                                class="bg-gray-100 text-red-600 px-4 py-1 rounded shadow-sm hover:bg-gray-200 text-xs border border-gray-200">
                                تعديل
                            </a>

                            <form action="{{ route('comunations.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-[#800000] text-white px-4 py-1 rounded shadow-sm hover:bg-red-900 text-xs transition duration-200"
                                    onclick="return confirm('حذف؟')">
                                    حذف
                                </button>
                            </form>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center py-20 text-gray-500">
                            لا توجد بيانات حالياً
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>
    </div>
    </div>

</x-layout>
