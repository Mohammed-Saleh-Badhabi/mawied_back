<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- titel page --}}
    <title>{{ $title ?? ' مركز غسيل الكلى' }}</title>


</head>
<div class="min-h-screen bg-[#fcfcfc] flex items-center justify-center p-4 md:p-8" dir="rtl">

    <div class="w-full max-w-7xl flex flex-col md:flex-row items-center justify-between gap-10">

        
        <div
            class="w-full bg-white p-10 md:p-16 rounded-[3rem] shadow-xl shadow-gray-200/50 border border-gray-50 text-right">

            {{ $slot }}

        </div>
    </div>
</div>

</html>
