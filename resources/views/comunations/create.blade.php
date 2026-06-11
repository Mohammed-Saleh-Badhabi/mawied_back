<x-layout :title="$pageTitle" :heder="$hedarTitle">
    <div class="max-w-2xl mx-auto py-10 px-4" dir="rtl">
        {{-- لاحظ التغيير في الـ action والـ method --}}
        <form action="{{ route('comunations.store') }}" method="POST" novalidate class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 space-y-6">
            @csrf
            {{-- لا نضع @method('PUT') هنا لأننا نقوم بإنشاء سجل جديد --}}

            <div>
                <label class="block text-gray-700 font-bold mb-2">العنوان (مثل: واتساب)</label>
                <input type="text" name="title" value="{{ old('title') }}"
                    class="w-full border border-gray-200 p-4 rounded-2xl outline-none focus:border-[#800000] transition-all"
                    placeholder="أدخل مسمى الرابط" required>
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-bold mb-2">الرابط الكامل (URL)</label>
                <input type="text" name="url" value="{{ old('url') }}"
                    class="w-full border border-gray-200 p-4 rounded-2xl outline-none focus:border-[#800000] dir-ltr text-left"
                    placeholder="https://example.com" required>
                @error('url')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col md:flex-row gap-4 pt-4">

                <a href="{{ route('comunations.index') }}" class="flex-1 bg-gray-100 text-gray-700 text-center py-4 rounded-2xl font-bold hover:bg-gray-200 transition-all">
                    إلغاء
                </a>
                <button type="submit" class="flex-1 bg-[#800000] text-white py-4 rounded-2xl font-bold hover:bg-[#600000] shadow-lg shadow-red-900/10 transition-all">
                    إضافة وسيلة التواصل
                </button>
            </div>
        </form>
    </div>
</x-layout>
