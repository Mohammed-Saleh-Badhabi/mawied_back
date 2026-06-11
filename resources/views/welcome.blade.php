<x-layout :title="$pageTitle" :heder="$hedarTitle">


    <div dir="rtl" class="max-w-7xl mx-auto p-4 flex flex-col lg:flex-row gap-8 min-h-[85vh]">


        <div class="flex-1 w-full h-full">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 h-full">


                {{--  إحصائيات الممرضين --}}
                <div
                    class="bg-white border border-gray-100 shadow-sm rounded-3xl p-6 flex flex-col justify-between hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">

                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">طاقم التمريض</h3>

                        </div>
                        <div class="bg-teal-50 p-2.5 rounded-xl text-teal-600">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                    </div>

                    {{-- الرقم الرئيسي: إجمالي الممرضين --}}
                    <div class="mb-4">
                        <p class="text-4xl font-black text-gray-800">{{ $nursesCount ?? 0 }}</p>
                        <p class="text-sm font-medium text-gray-500 mt-1">إجمالي </p>
                    </div>


                    <div class="grid grid-cols-2 gap-y-4 gap-x-4 border-t border-gray-100 pt-4 mt-auto">

                        {{-- ممرض فعال --}}
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                <span class="text-xs font-bold text-gray-700">ممرض فعال</span>
                            </div>
                            <p class="text-lg font-bold text-gray-900 pr-5">{{ $activeNursesCount ?? 0 }}</p>
                        </div>

                        {{-- ممرض غير فعال --}}
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <div class="w-3 h-3 rounded-full bg-gray-400"></div>
                                <span class="text-xs font-bold text-gray-700">غير فعال</span>
                            </div>
                            <p class="text-lg font-bold text-gray-900 pr-5">{{ $inactiveNursesCount ?? 0 }}</p>
                        </div>
                    </div>
                </div>


                <div
                    class="bg-white border border-gray-100 shadow-sm rounded-3xl p-6 flex flex-col justify-between hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">تفاصيل المرضى</h3>

                        </div>
                        <div class="bg-rose-50 p-2.5 rounded-xl text-[#8b0000]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mb-4">
                        <p class="text-4xl font-black text-gray-800">{{ $totalPatientsCount ?? 0 }}</p>
                        <p class="text-sm font-medium text-gray-500 mt-1">إجمالي المرضى</p>
                    </div>

                    <div class="grid grid-cols-2 gap-y-3 gap-x-2 border-t border-gray-100 pt-4 mt-auto">
                        <div class="flex items-center justify-between bg-blue-50/50 p-2 rounded-lg">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 rounded-full bg-blue-600"></div><span
                                    class="text-xs font-bold text-gray-700">ذكور</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900">{{ $malePatientsCount ?? 0 }}</span>
                        </div>

                        <div class="flex items-center justify-between bg-pink-50/50 p-2 rounded-lg">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 rounded-full bg-pink-500"></div><span
                                    class="text-xs font-bold text-gray-700">إناث</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900">{{ $femalePatientsCount ?? 0 }}</span>
                        </div>

                        <div class="flex items-center justify-between p-2">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 rounded-full bg-blue-500"></div><span
                                    class="text-xs font-bold text-gray-700">نشط</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900">{{ $activePatientsCount ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between p-2">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 rounded-full bg-green-500"></div><span
                                    class="text-xs font-bold text-gray-700">متعافي</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900">{{ $recoveredPatientsCount ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between p-2">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 rounded-full bg-gray-400"></div><span
                                    class="text-xs font-bold text-gray-700">غير نشط</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900">{{ $inactivePatientsCount ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between p-2">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 rounded-full bg-orange-400"></div><span
                                    class="text-xs font-bold text-gray-700">مسافر</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900">{{ $travelingPatientsCount ?? 0 }}</span>
                        </div>
                    </div>
                </div>


                <div
                    class="bg-white border border-gray-100 shadow-sm rounded-3xl p-6 flex flex-col justify-between hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">عدد الغرف</h3>

                        </div>
                        <div class="bg-indigo-50 p-2.5 rounded-xl text-indigo-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1v1H9V7zm5 0h1v1h-1V7zm-5 4h1v1H9v-1zm5 0h1v1h-1v-1zm-5 4h1v1H9v-1zm5 0h1v1h-1v-1z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mb-6">
                        <p class="text-4xl font-black text-gray-800">{{ $totalRooms ?? 0 }}</p>
                        <p class="text-sm font-medium text-gray-500 mt-1">إجمالي الغرف </p>
                    </div>
                    <div class="flex justify-between items-center gap-4 border-t border-gray-100 pt-4 mt-auto">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                                <span class="text-sm font-bold text-gray-700">غرف عادية</span>
                            </div>
                            <p class="text-xl font-bold text-gray-900 pr-5">{{ $regularRoomsCount ?? 0 }}</p>
                        </div>
                        <div class="w-px h-10 bg-gray-200"></div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                                <span class="text-sm font-bold text-gray-700">غرف عزل</span>
                            </div>
                            <p class="text-xl font-bold text-gray-900 pr-5">{{ $isolationRoomsCount ?? 0 }}</p>
                        </div>
                    </div>
                </div>


                <div
                    class="bg-white border border-gray-100 shadow-sm rounded-3xl p-6 flex flex-col justify-between hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">الحالة الفيروسية</h3>

                        </div>
                        <div class="bg-red-50 p-2.5 rounded-xl text-red-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mb-6">
                        <p class="text-4xl font-black text-gray-800">{{ $totalTestedPatients ?? 0 }}</p>
                        <p class="text-sm font-medium text-gray-500 mt-1">إجمالي الحالات </p>
                    </div>
                    <div class="flex justify-between items-center gap-4 border-t border-gray-100 pt-4 mt-auto">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                <span class="text-sm font-bold text-gray-700">مصاب</span>
                            </div>
                            <p class="text-xl font-bold text-gray-900 pr-5">{{ $infectedPatients ?? 0 }}</p>
                        </div>
                        <div class="w-px h-10 bg-gray-200"></div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                <span class="text-sm font-bold text-gray-700">غير مصاب</span>
                            </div>
                            <p class="text-xl font-bold text-gray-900 pr-5">{{ $uninfectedPatients ?? 0 }}</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div
            class="w-full lg:w-[400px] shrink-0 h-full max-h-[85vh] z-30  hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">

            <div
                class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden h-full flex flex-col hover:shadow-md transition-shadow duration-300">

                <div class="p-6 pb-4 shrink-0 border-b border-gray-50">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-gray-800">إدارة الطلبات</h2>

                        <div class="relative inline-block">
                            <svg width="33" height="33" viewBox="0 0 33 33" fill="none"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <rect width="33" height="33" fill="url(#pattern0_343_687)" />
                                <defs>
                                    <pattern id="pattern0_343_687" patternContentUnits="objectBoundingBox"
                                        width="1" height="1">
                                        <use xlink:href="#image0_343_687" transform="scale(0.01)" />
                                    </pattern>
                                    <image id="image0_343_687" width="100" height="100"
                                        preserveAspectRatio="none"
                                        xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGQAAABkCAYAAABw4pVUAAAACXBIWXMAAAsTAAALEwEAmpwYAAADiklEQVR4nO2cTYtURxSGHx0MglHxFyhjgitBIip+RPwF4iYSyF5QEAJJViJjVtr1toNKXLjQEcSFgwzkTyQEFBlBUAxuEpJA1IQQzGIYK9SgSDUq3X175lTXPQ+8MIvu5tT7cKun74UCx3Ecx3Ecx3Ecp28CbBV8I5hJCfD1NEz2/wnOSJiCDwSXBAuC2JOFABeuwBrrOVvBFKwO8P1bRPRmLr3Wet7qEZzoQ8ZSunDMet7qCfCkXyGCn63nrZppmBxAxlLOwhbruaulCwcGFRJgv/Xc1SI4NKiQ9B7ruatFLqQcOvBxgOkhtqyu/1gcEedgY4CTAe4PcWX05m6A4x1Yb72useMibAjwbYC/RiCi94p5FuD0d/Ch9TrHAsHnAX4btYi35JcAn1mvt1jOwqYAt1ZARG9upq3Rev1FcR4+Ejw0kPF6G3vcgW3WPRSBYI/guZUMvcnTLuykzZyD3YK/C5ARX+V5Bz6hjaR7TAH+KEBC7Mnvgs20iSlYK5gvoPz4jtxLM9IWAlwuoPT4voSln0MtuWMb4OUYCHkZYC81MwsTI7oNEldw66r3MXAXviig5DhgjlIjEVYFeFBAwXHAzFMjQz7LiCWkyqeOAa5bF6vhc5UKv8z/LKDYOGSepjVQC13YV0CpsWH2UAuCrwooNDZJgC+phfTMwbpQNc8NakHwUwGFxob5gVpYoUeycTkT4FdqIcC/1oWqef6hFgSLBRQaG2aRWiigzDiKUAvWRcqF5FgXKReSY12kXEiOdZFyITnWRcqF5FgXKReSY12kXEiOdZFyITnWRcqF5FgXKReSY12kXEiOdZFyITnWRcqF5FgXKReSY12kXEiOdZFyITnWRcqF5FgXKReSY12kXEiOdZFyITnWRcqF5FgXKReSY12kXEh+1JJ1kRpR0lqo4NyrH62L1IgS4E46tYhxpDYZGmcptcrQOEqpXYbGSUpbZGgcpLRNhkqW0lYZKlFK22WoNCnpqFXrMlRIijh21oXgQlRoXAhlpQgh6YssnXfrYWcRX+qO4zhORtqfBbNN0vpz3ZfhwP7YMLus11ENgnWC/xr8O/oifYb1OqpCMNfg6rhtPX91nIftQ54qtBhgh/X8VRLg9BDb1SnruaslwiqBBpAR0nus566eLhwJ8Og9Mh524bD1nK1iFiYEBwVnBDMBrqW/O/BpVYceO47jOI7jOI7jsLz8D5b0j7I5KPBkAAAAAElFTkSuQmCC" />
                                </defs>

                            </svg>

                            <!-- العداد -->
                            <span
                                class="absolute -top-2 -right-2 bg-red-50 text-[#8b0000] text-xs font-bold px-2 py-0.5 rounded-full shadow">
                                {{ count($requests ?? []) }}
                            </span>

                        </div>

                    </div>

                    <div class="relative mb-4">
                        <input type="text" placeholder="ابحث عن ..."
                            class="w-full bg-gray-50 border border-gray-200 text-gray-700 text-sm rounded-full py-3 px-5 pr-11 focus:outline-none focus:border-[#8b0000] focus:ring-1 focus:ring-[#8b0000] transition-colors">
                        <div
                            class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    @if (session('success'))
                        <x-alert type="success" :timeout="session('timeout', 4000)">
                            {{ session('success') }}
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
                </div>

                {{-- قائمة الطلبات --}}
                <div class="px-3 py-2 space-y-1.5 overflow-y-auto flex-1 custom-scrollbar pb-4">
                    @forelse($requests ?? [] as $request)
                        <div
                            class="flex items-center justify-between p-3 rounded-2xl hover:bg-gray-50 border border-transparent hover:border-gray-100 transition-all group cursor-pointer">

                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($request->name) }}&background=fdf2f2&color=8b0000&bold=true"
                                    alt="avatar"
                                    class="w-11 h-11 rounded-full object-cover border border-white shadow-sm">
                                <div>
                                    <span
                                        class="block font-bold text-gray-800 text-sm mb-0.5">{{ $request->name }}</span>
                                    <span
                                        class="block text-xs text-gray-400">{{ $request->created_at->diffForHumans() ?? 'منذ قليل' }}</span>
                                </div>
                            </div>

                            <div
                                class="flex items-center gap-1.5 opacity-90 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('requests.show', $request->id) }}"
                                    class="bg-gray-100 text-gray-600 px-3 py-1.5 text-[11px] font-bold rounded-lg hover:bg-gray-200 transition-colors">
                                    تفاصيل
                                </a>
                                <form action="{{ route('requests.accept', $request->id) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    <button type="submit"
                                        class="bg-white border border-[#8b0000] text-[#8b0000] px-3 py-1.5 text-[11px] font-bold rounded-lg hover:bg-[#8b0000] hover:text-white transition-colors">
                                        قبول
                                    </button>
                                </form>
                                <form action="{{ route('requests.reject', $request->id) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-50 text-red-600 px-3 py-1.5 text-[11px] font-bold rounded-lg hover:bg-red-600 hover:text-white transition-colors">
                                        رفض
                                    </button>
                                </form>
                            </div>

                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center h-full text-gray-400 py-10">
                            <div class="bg-gray-50 p-4 rounded-full mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-300" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </div>
                            <p class="text-sm font-medium">لا توجد طلبات جديدة حالياً</p>
                        </div>
                    @endforelse
                </div>

                {{-- التذييل الأحمر --}}
                <div class="bg-[#8b0000] p-4 flex justify-center items-center mt-auto shrink-0 rounded-b-3xl">

                </div>

            </div>

        </div>

    </div>

</x-layout>
