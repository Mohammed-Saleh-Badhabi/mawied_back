<x-layout :title="$pageTitle" :heder="$hedarTitle">
    <div class="max-w-3xl mx-auto py-10 px-4" dir="rtl">
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">

            <div class="bg-gray-50/50 p-6 border-b border-gray-100">
                <h3 class="text-xl font-bold text-gray-800">تعديل بيانات وسيلة التواصل</h3>
                <p class="text-gray-500 text-sm mt-1">قم بتعديل المسمى أو الرابط الخاص بهذه الوسيلة</p>
            </div>

            <form action="{{ route('comunations.update', $comunation->id) }}" method="POST"  novalidate class="p-8 space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">المسمى (مثلاً: واتساب، فيسبوك، الموقع)</label>
                        <input type="text" name="title" value="{{ old('title', $comunation->title) }}" required
                            class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] outline-none transition-all @error('title') border-red-500 @enderror"
                            placeholder="أدخل مسمى الرابط">
                        @error('title')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2">الرابط الكامل (URL)</label>
                        <div class="relative">
                            <input type="url" name="url" value="{{ old('url', $comunation->url) }}" required
                                class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] outline-none transition-all dir-ltr text-left @error('url') border-red-500 @enderror"
                                placeholder="https://example.com">
                        </div>
                        <p class="text-gray-400 text-xs mt-2">يجب أن يبدأ الرابط بـ http:// أو https://</p>
                        @error('url')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex flex-col md:flex-row gap-4 pt-4">
                    <a href="{{ route('comunations.index') }}" class="flex-1 bg-gray-100 text-gray-700 text-center font-bold py-4 rounded-2xl hover:bg-gray-200 transition-all">
                        إلغاء
                    </a>
                    <button type="submit" class="flex-1 bg-[#800000] text-white font-bold py-4 rounded-2xl hover:bg-[#600000] transition-all shadow-lg shadow-red-900/20 transform hover:-translate-y-1">
                        حفظ التغييرات
                    </button>

                </div>
            </form>
        </div>
    </div>
</x-layout>
