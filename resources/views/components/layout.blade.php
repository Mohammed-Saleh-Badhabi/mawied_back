<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>{{ $title ?? ' مركز غسيل الكلى' }}</title>

    <link rel="icon" href="{{ asset('images/header/h2.png') }}" type="image/png" sizes="64x64">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class=" font-cairo h-full ">

    <div class="min-h-screen  flex flex-row-reverse ">
        <nav class="bg-white w-64 fixed inset-y-0 right-0 z-50 shadow-lg flex flex-col">


            <div class="px-4 py-6 overflow-y-auto">

                <div class="flex flex-col">

                    <a href="/dashboard">
                        <div
                            class="flex items-center justify-center shrink-0 h-16 mb-6 px-4 border-b border-gray-200 bg-white hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">

                            <img src="{{ asset('images/logoproject.jpg') }}" alt="logo"
                                class="h-13 w-auto object-contain mx-auto mb-6 px-4">
                        </div>
                    </a>

                    @php
                        $current = 'bg-[#FAE6E6] text-[#800000] shadow-sm';
                        $default = 'text-black hover:bg-gray-100 hover:text-[#800000] transition-all duration-200';
                        $normal = 'flex items-center gap-3 rounded-md px-3 py-2 text-base font-medium ';

                    @endphp

                    <div class="flex flex-col space-y-2 text-right">

                        {{-- الرئيسية --}}
                        <a href="/dashboard"
                            class=" {{ $normal }} {{ request()->is('dashboard') ? $current : $default }}">


                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <rect width="24" height="24" fill="url(#pattern0_276_997)" />
                                <defs>
                                    <pattern id="pattern0_276_997" patternContentUnits="objectBoundingBox"
                                        width="1" height="1">
                                        <use xlink:href="#image0_276_997" transform="scale(0.01)" />
                                    </pattern>
                                    <image id="image0_276_997" width="100" height="100" preserveAspectRatio="none"
                                        xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGQAAABkCAYAAABw4pVUAAAACXBIWXMAAAsTAAALEwEAmpwYAAAEOElEQVR4nO2du4tcdRTHPwoa7X2LhRYaLSJGIhaCr1iIIUElEnSjViLEJtFouVsksnPOnRAfCREbK0EQBP8A89IYC+1ifETYOljELKIWyZWjd9hhmMnusnt/v3P3dz5wmmUYvmc+97X3d+cMBEEQBEEQBEEQBEEQBEGBzMK9CjsF3lJ4ZxXqdYHN78G6lWabhusqeMrec5WyvWm9VrAeT0zD1QqvKPykULdUFxUOC9yy3Hw9uE3hiMB8W/kEzgq8bJ8FOVG4SeBkiyLqUTEC25aaT+DZNkWMEXN8P9xIRhm/JZRRN3XJtsbF8gm8aq/NkO9ccim2aybeM+qRLfFvhU2T8vXhYYV/cuVTOJb08NVsfXXm+q6Gq0az2d8UTuXOJzCVUsjZ3A0r1D14fDRbBU/mztUIOZNEhsJ9uZvVhXp/zMZyyEGuwQZzT+tC7ISau1FdqFNj8p12kOu/quClFELezt2oNiUwNybfXO5cQ7W3dSEKMw4arZs6PybfeQe5BjUTQgghIYQQUoeQEFKHEEJI5y97tTQhtijjSMg3xQuxFTJHQg4WL8TTzUWFx0KIk8OWwLfjbr8XKaRZoDqesdG/KnhwwsZSnhDDliltuTJDk5dsD52Uq1ghQ1KOJWzwQg+2XClT0UKGDl9TCj+21ZjAHwof2oMVi+UpXsgwtkLWyNkrMLuSUpip4DVbkp2Ga5eaIYQ4Q0OILzSE+EJDyAJ9uL4HG+1KSGD7Cuv5Ch6xZ3OXkyGE/P8hbFL4XOHPNhoT+EHhjaWc3IsWYl8TEPhY4HKiBn8R2HClTMUKscNTjtsnAvM9eDSEjCDwacZGf1e4M4QsNP107mYFvgghDXbr28mjmg8UL6SCOxKexOtFal/xQhR2OGi0trKLijH5ciwJTKrdrQsR2OOg0bqpc2OEnHCQa1AvUPpzWQLvOtl7L/fh9uKF9GCjg1xWX7cuowtCDIEvc2ezgQekoAtCDsBdzT+PuWR8kkRGV4QY9sxWyqEBQzKO2hgPUtEVIYbdiBT4OeHTMIeXs9xcnBDjI7hGYJfC9y3tEfMCn9nFBDnompBhDsCttuil8NxKF9AUnunD/UkPT2tNyJokhDgjhDijq0Km1+pEua4J6a31iXJdEiIlTJTrihApZaJcF4T0S5oo511IXdpEOe9CqgInyrkWIqVNlOuAkNMOcqWbKNcBIXMOcg0qJsppgc9lhRBCSB1CQkgdQgghIYSOC/E+UU4KvOzd6XminDj57kqT70VKnygn8EHuXIOq4O7WhXRgotwTRd1c9D5RzrBDWRGHqy5MlDNm4aHmZ5Fy5fsq+fq614lyI79zknwJV+DXCm4gBx4nyg1TwdZm+FmyPSObDK8T5UY5CDfbolWbYuwEbueMSee0oifKLTKXZbO9p733KuSzHqeSXdoGQRAEQRAEQRAEQRAEAb74F5sz3Yghju8uAAAAAElFTkSuQmCC" />
                                </defs>
                            </svg>

                            <span>الرئيسية</span>
                        </a>

                        {{-- الغرف --}}
                        <a href="/rooms"
                            class="{{ $normal }} {{ request()->is('rooms') ? $current : $default }}">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 23 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <rect width="23" height="24" fill="url(#pattern0_365_747)" />
                                <defs>
                                    <pattern id="pattern0_365_747" patternContentUnits="objectBoundingBox"
                                        width="1" height="1">
                                        <use xlink:href="#image0_365_747"
                                            transform="matrix(0.01 0 0 0.00958333 0 0.0208333)" />
                                    </pattern>
                                    <image id="image0_365_747" width="100" height="100" preserveAspectRatio="none"
                                        xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGQAAABkCAYAAABw4pVUAAAACXBIWXMAAAsTAAALEwEAmpwYAAAE6UlEQVR4nO2dy4tcRRSHP19RQUV04yPixrciCOpCQUSMKAgSBEHBhe7EQRAEBcHehelzumcyoy6C/gOO4MJINCSCG00QH4tRo3GlKxeKJDMTDWbSUuY2zlw6Pd19q2+d6j4f1HL6nl/9br1O1a0Bx3Ecx3EcxzGHQqdfSR3f1KFuiC3cEGO4IcZwQ4zhhhjDDTGGG2KswquWuvVkj7ohtnBDjOGGGMMNMYYbYgw3xBhuSGZ4hRvDDTGGGzLthszD5QINgWWBEwJ/Cnwq8EwDzmXK0ToNacFdAr+e7WEC+5pwKVOM1mVIE+4W+GOrBwp8/hZcwpSidRgicL/AsUHn0gIHG3ARU4iO2xCFBxSOj7DI2b8AF0ZR6ZxB4UGBlQorzw8acH5qHROBwmMKf1Uwo1uWluC81HqyRuAJhZMRzOiOKe904JzUurKlGMRXYxlSmPJmal1ZI/CIwN+RTZlLrStrFJ4SOBXTFIU3xhFrA7YpzAgcjt26i5dpVeCQwIvhWaRC4TmB05HFvRIzxiZcI/BNbBP6lK/n4GpSofBSZENOhzctRmwN2FazGV0NX+2BC0iFwOuxTWnC81XjUpip24wNGl4gJQKzkQWdasHTFWM6XPrND0MXRmTacK3C3pKGL0iNwNuR37R/BHZWiGdl4++FimNMzML2UuzHSU1Y4Am8G9mUk014fJR4tPRb8RWnfd5AhFSIwHuRu68TCg8NG4u6IZtmNx9FbilrIbs8TBzqhvxPGy5W+CxySwn7LvcMGoO6IZtZgMsEvozcUn5XuH6Q57shZz/4EHNxdnTQzS11Q3ojcFWoyEjd1sMbf7sF140jP2WhFDmysJaaiZ4jC92Mwi8Vg1zqYfb7qSuupvJt9HVUC24S+G3UtyW0htLv7TBQUbWV0PVHbykCdw5yZKhHebVHSv3H1JWUwJQoiddNzMK9w5xWEThSfjMEXktdOYkMOcQ4aMF9gw7GAo+WDN1e8cRLtiXoHoshhSk7BtgKnuaBvNOrjM2QonJ3hqxun3TJpkVgmPamrhCdZEMCCs8qrJcfHMaJHjmyI6krRCfdkECYPWy1Ip/WgVxTGBJQeLn7UB/ISW9IQGCXD+TYMaSbJZ7mFblaM2QjPpBjy5AqaM1CJqbixoW6IbZQN8QW6gbYQt0QW6gbYgt1Q2yhbogt1A2xhboh42UWbg9f7Cr8UGxedTIva4WWRYXbyIWwLyKwEPt7RrVV1gV2m79ypDjus99AhXVqKh8n/ZJ3KxTmDVRSp85i9pv9FtxS/hZe4CeBJ9twBZkTNAQt5XPPQXMTbsYaCu3S23N0EowoswuuFPi5ZEoLK4QZRzAj3NlYMmRvG25gwmjCjeWveAvt7Vm41cJsqt+VHeEMl07CXVvhcoGgpc+5tP+6rySzr3Dtn8KBIQa+fUlvS4izNf2J2Vv4igXfsDOSeTIl9AQj6F2sJTiFO0Zc9K1ntcLdoLfXSU0zekdsHZ2i61ogM8zrLfI5IwWo8B2ZYV5vxUThGplR3EwxagtZHXuAI9792ykCPEZmmNcr8H2FAJfJDPN6qyQQxVKKYVL0FhtPQ1+oKWf+JrtpbxZ6R5kKCuwmU8zrLVIJB4cI8MAEpE5s6y12Bxe3Si6GN2VPxmZkp7foY+eKf520UpTlYn8kuzFjK6ZNr+M4juM4Dqb5F2MFHXqBA67wAAAAAElFTkSuQmCC" />
                                </defs>
                            </svg>

                            <span>إدارة الغرف</span>
                        </a>

                        {{-- الممرضين --}}
                        <a href="/nurses"
                            class="{{ $normal }}{{ request()->is('nurses') ? $current : $default }}">


                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <rect width="24" height="24" fill="url(#pattern0_276_1017)" />
                                <defs>
                                    <pattern id="pattern0_276_1017" patternContentUnits="objectBoundingBox"
                                        width="1" height="1">
                                        <use xlink:href="#image0_276_1017" transform="scale(0.01)" />
                                    </pattern>
                                    <image id="image0_276_1017" width="100" height="100" preserveAspectRatio="none"
                                        xlink:href="data:image/png;base64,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" />
                                </defs>
                            </svg>

                            <span>إدارة الممرضين</span>
                        </a>

                        {{-- المرضى --}}
                        <a href="/patients"
                            class="{{ $normal }}{{ request()->is('patients') ? $current : $default }}">


                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <rect width="24" height="24" fill="url(#pattern0_276_1016)" />
                                <defs>
                                    <pattern id="pattern0_276_1016" patternContentUnits="objectBoundingBox"
                                        width="1" height="1">
                                        <use xlink:href="#image0_276_1016" transform="scale(0.01)" />
                                    </pattern>
                                    <image id="image0_276_1016" width="100" height="100"
                                        preserveAspectRatio="none"
                                        xlink:href="data:image/png;base64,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" />
                                </defs>
                            </svg>

                            <span>إدارة المرضى</span>
                        </a>

                        {{-- الحجز --}}
                        <a href="/appointments"
                            class="{{ $normal }}{{ request()->is('appointments') ? $current : $default }}">


                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <rect width="24" height="24" fill="url(#pattern0_365_748)" />
                                <defs>
                                    <pattern id="pattern0_365_748" patternContentUnits="objectBoundingBox"
                                        width="1" height="1">
                                        <use xlink:href="#image0_365_748" transform="scale(0.01)" />
                                    </pattern>
                                    <image id="image0_365_748" width="100" height="100"
                                        preserveAspectRatio="none"
                                        xlink:href="data:image/png;base64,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" />
                                </defs>
                            </svg>

                            <span>إدارة الحجوزات</span>
                        </a>

                        <a href="/patient-records"
                            class="{{ $normal }} {{ request()->is('patient-records') ? $current : $default }}">

                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <rect width="24" height="24" fill="url(#pattern0_362_733)" />
                                <defs>
                                    <pattern id="pattern0_362_733" patternContentUnits="objectBoundingBox"
                                        width="1" height="1">
                                        <use xlink:href="#image0_362_733" transform="scale(0.01)" />
                                    </pattern>
                                    <image id="image0_362_733" width="100" height="100"
                                        preserveAspectRatio="none"
                                        xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGQAAABkCAYAAABw4pVUAAAACXBIWXMAAAsTAAALEwEAmpwYAAAFaklEQVR4nO2dWYhcRRSGKyoSHe1zbgen+5zbQ3B80MQNEUV9kOiLICIovrmAiBvG7SEqghkVlO5T3UFRzETjgvjiICJuD8ZH44KCguACvuTBJYIYXJgZs4zUNWNmem7PZOi+t+r2PT/8NA09xdT5bt3aq4xRqVQqlUqlUhVUnUalKjHeZAmetQxvWcJdRbYQvCuMO9uE99oanGqKotbYOraMz1vG/ZZxbmhNuKtNcL4JWW2qXGEJ9nkPFudjYTwkjM05Y9aY0CR1vEEYD/gOkvUBhmC7CUnC0cVCOOM7MNanCe8xIWjCmGOE4CvvAWHfQGC6zdGYbx6mTXi992BwGBbGHb55GGF433cgbCAWwt8nNprjvcGYWG/Wlr7u4C7X8VJvQGSscpr3AHBohpu9AWlzdIn/AGBQbhE+7A2IjWGT7wDY0EzwqALhgDwMQCRpGMA3Q9FAKDoQIdjeaTROcOlNEJ1oCSeX/T3jXmH8Igtbwi+F4c8SA4GPXE8/pee/Ox1e9FDWA3nJQ+GmC0oKZEtaukLwQFrJyGtU1dais0oJRBgfSU2XcWtKRvfl1QvuxNWLSgnEVeQT683aJb1/hm/TX1nwiq2NjGaZp2YtOjOpT8oJJGlhfSgxnjNhzHHu033vN02vLjoQe8QHvQdTgQyhFQiGZQWCYVmBYFhWIBiWFQiGZQWCYbnoQIRwxo34CuHdhz+LPQRfZCBJ8OuVCxam2WxULuwNBX52GW4T3JaFLUd3JIvDCWdLCiR9CaZb37Tkt4wHWnzy6XnkSwhuLSUQS7g5LV33+kopHXvyyte2URgvJZDVlpA2rTsjj3xJvXJ7SYHgjKszFqbpvvd6hwvjL0LwWMZ1yHOlrUPmoVjCyaSV5UpGP8EIwUUHYofNCgTDsgLBsKxAMCwrEAzLCgTDsgLBsDxEQA56D6YCSXrfH3Qa0dluXZb7TI6y8B3U8gJZ7cpFfOmJ+kmnZJqnenWjZfy8lEB0bW+BV79bxl919bun/SGW4ONeGyqzhmJrtREheLukQJJJqkkXhP+DkTIX0l1SMt5B9Vd/+Sk6EE6gzLoKvvBD70MDhIfICgTDsgLBsKxAMCwrEAzLCgTDsgLBsKxAMCwrEAzLCgTDsk8g7tQDSzgVvBnfdAfaCMFPQw2kiOrEeK4wPNn3MUwKZLB6anSkdrj0KJBQNGfMmtTZySIAebparTTr1Q3uioaiuVmvbnD/f6+8CcMzhQFi63CtEHzirmbIraXCGV0t4fJBcE13Ht2KFzc5FTSQZCr1v4tZvAfTDh7Oju6p4+Tuk5CBuIR9B85m663dee61/Mg7kGZcbRR+vzivGLjpTqMaLwaCzSCBCMF93gPG+V/CYmO4LkwgjDu9B4uztzC+MPCz7LMAkkmHKUQTTi0ZClIgqEBWkjC8Wg4g8M7ATnA4kuaDAwdiGVveg8XZ261WXJjvKWOOdYcT9JVuHW8cPBDCzb6DZfMw4WxzPIKFeReO7uwrzRg2DRyIG/vxHizOCwrcsuSBZNhiGf5ebVpuSL97v8vAJITfew8W52HYM39dxqKHcjyCZDglhvstwY9Hmd4bmcDofUTScFoYXltum0Ob4Txvr6t5ud1KlvAH38GyeZnwxV47tJJ5E4Lp5f8e3jNZqxXDZUN/DTcvKilftxivcq2txXGIrlz27wh/c1cImjwkjHf5DpTNHQzuFcLXhXCbKzkrlI79NobLTZ5yh3sJ4T++A2WDM/zRZrza+JB7CkpVp/DyFsJP8zpysKdcpZe0vgi/KyUExkOW8DM3TJ/XjuCjlns6XP3iJnWSsS/fi+EoM79sCR53HcjuCS2VSqVSqVQqlUqlMgXVv8SH7EZ4pJZTAAAAAElFTkSuQmCC" />
                                </defs>
                            </svg>

                            <span>إدارة السجلات</span>
                        </a>

                        {{-- التواصل --}}
                        <a href="/comunations"
                            class="{{ $normal }} {{ request()->is('comunations') ? $current : $default }}">


                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <rect width="24" height="24" fill="url(#pattern0_365_750)" />
                                <defs>
                                    <pattern id="pattern0_365_750" patternContentUnits="objectBoundingBox"
                                        width="1" height="1">
                                        <use xlink:href="#image0_365_750" transform="scale(0.01)" />
                                    </pattern>
                                    <image id="image0_365_750" width="100" height="100"
                                        preserveAspectRatio="none"
                                        xlink:href="data:image/png;base64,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" />
                                </defs>
                            </svg>

                            <span>إدارة التواصل</span>
                        </a>

                    </div>



                </div>
            </div>

            {{--   (الملف الشخصي + تسجيل الخروج) --}}

            <div class="mt-auto border-t border-gray-200 p-4 space-y-2 mb-4 text-right">


                <a href="/settings"
                    class="{{ $normal }} {{ request()->is('settings') ? $current : $default }}">


                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <rect width="24" height="24" fill="url(#pattern0_362_665)" />
                        <defs>
                            <pattern id="pattern0_362_665" patternContentUnits="objectBoundingBox" width="1"
                                height="1">
                                <use xlink:href="#image0_362_665" transform="scale(0.01)" />
                            </pattern>
                            <image id="image0_362_665" width="100" height="100" preserveAspectRatio="none"
                                xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGQAAABkCAYAAABw4pVUAAAACXBIWXMAAAsTAAALEwEAmpwYAAAGuElEQVR4nO2dWahVZRTHf43SANLw1Fz0UEYPTTZYVlYvFUiDUfaiTYgQlSFSlEqanr2+c8wbSZkklaYg0kM9ZkE2QDQbEfVgaIOplV4tNUV3LO6+cDt5r+fs843n7j8sONzhnPXf//3ts781bahQoUKFChUqVKhQoUKFCoOiBqcZGGdgioGZBjKBxQLLBVbo6+JnTxuYWocb6nD64O9YoW1kcK2B9wT+MpCXMYGdBtZmcGtoPknDwGUCe8sKcRBhDmRwc2heyULgVVtiDBBlTWheyULgMweCbA7NK1kI/OZAkAM9MCI0t+QwC442sN+2IGoL4JzQ/JKDgbNdiFHY2ND8kkMG17gSRGBiaH7JoQ73OFwh00PzSw4GpjtcIQtD80sOAgsdrpDVofklBwNvO1whXzAcUIMLDDyvwb46PGDguDLvsxiOMvC7wxWyrwYjy/iWw2F1uEmgrkHMaG+hDVxn4O+mM/EPgZpGadt5L4EHHYrRb0+049MsOFajzALfNb3PDuVOTJgPZwlsHeISsVdgZQ1Gt7LKBHpdCyKwS4OXh/KnAacKzBtqxRbczyQGFGfOl20ciI8EJsyCI5ve53DdHwhs87A6+n3p1c/Uz27mpWIZeKONaPPnDTiG0NDEUMkDsqX434aBZQZ+9CXEQewHgRf1MqZ3dwLrSgr8emgxJgQ8iHmMJnBHEDEacKKLaKxJ3zbpsfEuiIHXIiCfx2gCS72KITAmNGkTsWnORY+RN0G06CA0aRO/rfUihsCNEZDNU7AMrncuiIGPQxM16diHrsW4PAKSeUrWSnSiE0FeDk3QJGZaTelEjBfg+CKQlkdiGwysEugxMEOteL2q+F0eie0oG/UeEgYmR0DuT4E5GVx8KH/1bwzM9RkbG8ImuxDkpYCEdgvIfDihZERBcxd7umqjaGB2IDK/2vhibMAVGtYIxMF+Dl/zAhqh9UzkK/1cWxw0UVY2ktuB7dYcDy5gYJTAt75WRsOiGP3QfhGPK2WL9qjgOiElsMTDWTXaFQeBK11/pwi8m8Ep+IKB2/WuxxGhzLX/Agsc+b5Pv29XwRH4huaRNSVr+cza5iOfoHdsWoRh2feNWgJLSGjJjt6SasjZEqk5vnwXeNaiIG8GSUwNBoHxeu3vlFgdLvLlcx0usSDEfoFpxAgDd3VIboMWovnyVz9LLzMdruhHiRl6d9EBwVUJVc2oferzBCqFDO7r4Gzr8e2vgWc6EGQqsaMIUZQlOMO3vwYeK+tvHa6myzufZqQkiJ58xA6Bh4fLJUtgEjFDa2S1xnW4fKlL7EMIDDzegRh5iNteAz916PNdxAjdHNnYrWctZANtIYNLLSXPxhMLNFygYQMLxPLC5vryvej7sFWpKBpGIiQ0RC6w3nZwcR6c5Nr3OpxsYLtN33Wj2IBz8Y2iz+4Rm6OTmsyk2uWrTUB1uBdf0KRLh+GRVkjtcXmPX4erDPzjmMMSTebhoa7XV159U7vNoq2gBmf46msp0t2jcIEGXGgjvN4moXU2ZyYWYnzjk4OewE5SuUVVoE8ief9K0Ry4Bf/HBOz4mmlHhf8SWhqITK7Xe82Bl7n70v8x8Jzr74yhTGBRV5aSCmzTtKtm+oba0evvdNNX7DO2R+D3pK4vthbYWMShZhdRgmnF65UWwiE2/ex1Umyt8FCPlXebaf87kSafhqVlrmNz2qYVmqRJxAQ+cCpGIci4GMiaNMzPlKCqLZpW7B18odhkWalU7EaTvnB8x5vZlDaKeeT2Cr6hI/IEfo6AfB6TaV9LmdY7KzBwZ+gDYCIzgduCiDFAlGUlnf+6iDFpO/Mige8DHsT1xaMxjE6RK5tiCD7ATKFj7XTsaosO7y0I/2/W4YARf70ehdD+kLubR/zp+EEdztZm70scI/4GNO4MOgRTB0hqoK+VnkHT91SdXR4E2V6D81usG1hxiHT1lmiGYPZDN0HFs54GnoE6UnVKu6nMDJ50LYgWhZd4INn85q4rfTaWPieLGKFDhQ08pT2COmy4bNFbDUYWvXquLlVbm6eitjmF9X797tQcTR3OYzjAtDF6toQgb4XmlxwMrHZ4yWqE5pccxOHTEaLtCRyuzw8xsRZIxwyBia4E0UK50PySg4GxrgTR+qzQ/JLDgr5baBeC7A9epZ4iemCEo5zLL6G5JQuBzQ4E+SQ0r2QhsCb5uezdBAO32LxsaYDQZ8tcN4vyfnPgsk0hdupqS6LRPyXU+iKuWoY0RYOY+sAxHVRcPJpoub7Wn+nv6vCQzl73OtWtQoUKFSpUqFChQoUKFUgP/wIp2vf5O0YmbQAAAABJRU5ErkJggg==" />
                        </defs>
                    </svg>


                    <!-- النص -->
                    <span class="font-semibold text-sm">
                        اعدادات

                    </span>
                </a>

                {{-- تسجيل خروج --}}
                <form method="POST" action="{{ route('logout') }}" id="logout-form" onsubmit="return confirm('هل تريد تسجيل الخروج حقاً؟');">
                    @csrf
                    <button type="submit"
                        class="{{ $normal }} text-red-700 hover:bg-red-50 hover:text-[#800000] transition-all duration-200 flex items-center gap-3">


                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <rect width="24" height="24" fill="url(#pattern0_276_1076)" />
                            <defs>
                                <pattern id="pattern0_276_1076" patternContentUnits="objectBoundingBox"
                                    width="1" height="1">
                                    <use xlink:href="#image0_276_1076"
                                        transform="matrix(0.015 0 0 0.0133333 -0.3125 -0.166667)" />
                                </pattern>
                                <image id="image0_276_1076" width="100" height="100" preserveAspectRatio="none"
                                    xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGQAAABkCAYAAABw4pVUAAAACXBIWXMAAAsTAAALEwEAmpwYAAADA0lEQVR4nO2dPWsUURSGH4iCduIv8KNV9DeIWilR/4N2iqik03RK7smaNqkUxSARLQxGRIL+ACtJCCoIWqUIglppPlYGNuBd4m7iDnNmz74PvOWSM+/DnUlmbmZBCCGEEEIIIYQQQgghhBCRuAuHElxNMGUwa/DaKbPFDMUsxUwMGgmOG7wyaNY0LxtwjEFgHC4l+F2D0ptdsmpwhcgkGKlB0c2dJMENIpLgtMF6HwpZS3CSSMzAUIJF73Lt/6UsjcIuomBwwbtU6zHjcI4oGDz0LtR6XyX3iUKCDwGELBGFBD+9C7Xe84Mo1KDMZhkhCt5FmoTkeBdpEpLjXaRJSI53kSYhOd5FmoTkeBdpEpLjXaRJSI53kSYhOd5FmoTkeBdpEpLjXaRtnW8JPkuIcxIsj8GZtp0vbyTER8bGOJxqn28Kdhs8k5Dqs9DlMfO0hFS7QuY7zVmslARPJKS6rDRgb6dZi80MBjMSUl0mus3bkvJYQqjs1HWz28zFNaV9cwZR8BZgW+dWt7lbF/oHEkLXPbcfE7wrIcM7WSlEoSQR6wluT8C+quffXClEIcKm5xkYIgolCPkSqpAAQh55H0MoSjhdTXsfQyhKEPI11L8DBLmoj3geQ6hrWElCNgzGGrC/6vn1ay8ds5rgk/4wrI+QZpX3s3TrhPrI0M1FKoluv9dAQrOVlVHY02lWPaCq9lQ132lOPcKtXshiFxlPO32eKNRIyEbxRon2+bQNyFfKssHZzdkSHDZ4u53PEgVvCbZ1tJW030MUvIs0CcnxLtIkJMe7SJOQHO8iTUJyvIs0CcnxLtIkJMe7SJOQHO8iTUJyvIs0CcnxLtIkJKd4PZ53mdZjEnwnCnoJZs34e+dGH+ceUUhwPsAKGSYKrS01C30s432oraQFxQvtixfb96GMNYMTRMTgeh8KuUZkElw0+OVdtG1vD/FlBoEGHE0wV4PSm//IC4MjDBoGB4uvFTKYTPDc60vBWj97spjlDhzw7kUIIYQQQgghhBBCCCGEEJTJH3DqF/kk1990AAAAAElFTkSuQmCC" />
                            </defs>
                        </svg>

                        <span>تسجيل الخروج</span>
                    </button>
                </form>

            </div>
        </nav>

        <div class="font-cairo flex-1 mr-64 bg-gray-50 min-h-screen">

            {{-- header --}}
            @if (isset($heder))
                <header
                    class="sticky top-0 z-50 bg-white shadow-sm border-b border-gray-200 mb-2 mt-2 mx-5 rounded-xl">

                    <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6 lg:px-8">

                        <div class="flex items-center justify-between gap-4">

                            <!-- العنوان -->
                            <h1 class="text-3xl font-bold tracking-tight text-[#8B0000] whitespace-nowrap">
                                {{ $heder }}
                            </h1>

                            <!-- البحث -->
                            <form action="{{ route('global.search') }}" method="GET"
                                class="relative w-full max-w-md group">

                                <!-- زر البحث -->
                                <button type="submit" title="بحث"
                                    class="absolute inset-y-0 right-0 flex items-center pr-5 text-gray-400 group-focus-within:text-[#800000] hover:text-[#800000] transition-all duration-300">

                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>

                                </button>

                                <!-- حقل البحث -->
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="ابحث في النظام بالكامل..." required
                                    class="w-full h-11 pr-14 pl-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-[#800000]/10 focus:border-[#800000] text-sm text-gray-700 placeholder-gray-400 transition-all duration-300 hover:border-gray-300 hover:bg-white">

                            </form>

                            <!-- الأيقونات -->
                            <div class="flex items-center gap-6">

                                <a href="/settings"
                                    class="{{ request()->is('settings') ? 'scale-110' : '' }} transition-transform duration-300 hover:scale-110 flex items-center justify-center text-[#8B0000]">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <rect width="24" height="24" fill="url(#pattern0_362_665)" />
                                        <defs>
                                            <pattern id="pattern0_362_665" patternContentUnits="objectBoundingBox"
                                                width="1" height="1">
                                                <use href="#image0_362_665" transform="scale(0.01)" />
                                            </pattern>
                                            <image id="image0_362_665" width="100" height="100"
                                                preserveAspectRatio="none"
                                                href="data:image/png;base64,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" />
                                        </defs>
                                    </svg>
                                </a>

                                <a href="/dashboard"
                                    class="relative flex items-center justify-center transition-transform duration-300 hover:scale-110 text-[#8B0000]">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <rect width="24" height="24" fill="url(#pattern0_343_687)" />
                                        <defs>
                                            <pattern id="pattern0_343_687" patternContentUnits="objectBoundingBox"
                                                width="1" height="1">
                                                <use href="#image0_343_687" transform="scale(0.01)" />
                                            </pattern>
                                            <image id="image0_343_687" width="100" height="100"
                                                preserveAspectRatio="none"
                                                href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGQAAABkCAYAAABw4pVUAAAACXBIWXMAAAsTAAALEwEAmpwYAAADiklEQVR4nO2cTYtURxSGHx0MglHxFyhjgitBIip+RPwF4iYSyF5QEAJJViJjVtr1toNKXLjQEcSFgwzkTyQEFBlBUAxuEpJA1IQQzGIYK9SgSDUq3X175lTXPQ+8MIvu5tT7cKun74UCx3Ecx3Ecx3Ecp28CbBV8I5hJCfD1NEz2/wnOSJiCDwSXBAuC2JOFABeuwBrrOVvBFKwO8P1bRPRmLr3Wet7qEZzoQ8ZSunDMet7qCfCkXyGCn63nrZppmBxAxlLOwhbruaulCwcGFRJgv/Xc1SI4NKiQ9B7ruatFLqQcOvBxgOkhtqyu/1gcEedgY4CTAe4PcWX05m6A4x1Yb72useMibAjwbYC/RiCi94p5FuD0d/Ch9TrHAsHnAX4btYi35JcAn1mvt1jOwqYAt1ZARG9upq3Rev1FcR4+Ejw0kPF6G3vcgW3WPRSBYI/guZUMvcnTLuykzZyD3YK/C5ARX+V5Bz6hjaR7TAH+KEBC7Mnvgs20iSlYK5gvoPz4jtxLM9IWAlwuoPT4voSln0MtuWMb4OUYCHkZYC81MwsTI7oNEldw66r3MXAXviig5DhgjlIjEVYFeFBAwXHAzFMjQz7LiCWkyqeOAa5bF6vhc5UKv8z/LKDYOGSepjVQC13YV0CpsWH2UAuCrwooNDZJgC+phfTMwbpQNc8NakHwUwGFxob5gVpYoUeycTkT4FdqIcC/1oWqef6hFgSLBRQaG2aRWiigzDiKUAvWRcqF5FgXKReSY12kXEiOdZFyITnWRcqF5FgXKReSY12kXEiOdZFyITnWRcqF5FgXKReSY12kXEiOdZFyITnWRcqF5FgXKReSY12kXEiOdZFyITnWRcqF5FgXKReSY12kXEiOdZFyITnWRcqF5FgXKReSY12kXEh+1JJ1kRpR0lqo4NyrH62L1IgS4E46tYhxpDYZGmcptcrQOEqpXYbGSUpbZGgcpLRNhkqW0lYZKlFK22WoNCnpqFXrMlRIijh21oXgQlRoXAhlpQgh6YssnXfrYWcRX+qO4zhORtqfBbNN0vpz3ZfhwP7YMLus11ENgnWC/xr8O/oifYb1OqpCMNfg6rhtPX91nIftQ54qtBhgh/X8VRLg9BDb1SnruaslwiqBBpAR0nus566eLhwJ8Og9Mh524bD1nK1iFiYEBwVnBDMBrqW/O/BpVYceO47jOI7jOI7jsLz8D5b0j7I5KPBkAAAAAElFTkSuQmCC" />
                                        </defs>
                                    </svg>

                                    <span
                                        class="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] flex items-center justify-center bg-red-100 text-[#8b0000] text-[10px] font-bold px-1 rounded-full shadow-sm border border-red-200">
                                        {{ $requestCount ?? '0' }}
                                    </span>
                                </a>

                            </div>
                        </div>

                    </div>

                </header>
            @endif

            {{-- body  --}}

            <main class="font-cairo min-h-screen bg-gray-50 flex flex-col ">

                <div class="flex-1 px-3 py-4 sm:px-4 lg:px-6 ">

                    <div class="w-full bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 text-right  ">

                        {{ $slot }}

                    </div>

                </div>

            </main>
        </div>
    </div>

    <!-- عنصر الإشعار المنبثق المخصص (HTML Toast) -->
    <div id="custom-toast" class="fixed top-5 left-1/2 transform -translate-x-1/2 bg-white border-l-4 border-[#800000] shadow-2xl rounded-xl p-4 flex items-start gap-4 transition-all duration-500 opacity-0 translate-y-[-20px] pointer-events-none z-[9999]" style="min-w-[300px];">
        <div class="flex-shrink-0 bg-red-100 p-2 rounded-full">
            <svg class="w-6 h-6 text-[#800000]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
        </div>
        <div class="flex-1">
            <h3 id="toast-title" class="text-sm font-bold text-gray-900"></h3>
            <p id="toast-body" class="text-sm text-gray-600 mt-1"></p>
        </div>
    </div>

    <!-- Firebase JS SDK -->
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-messaging-compat.js"></script>
    <script>
        const firebaseConfig = {
            apiKey: "AIzaSyATgteOkKnN3K4Dmd1q_LDtTyO6UA4MV-Y",
            authDomain: "kideny-befor-now.firebaseapp.com",
            projectId: "kideny-befor-now",
            storageBucket: "kideny-befor-now.firebasestorage.app",
            messagingSenderId: "392170946581",
            appId: "1:392170946581:web:71a79db962c04476284e1c"
        };

        function showCustomToast(title, body) {
            const toast = document.getElementById('custom-toast');
            document.getElementById('toast-title').innerText = title;
            document.getElementById('toast-body').innerText = body;
            
            toast.classList.remove('opacity-0', 'translate-y-[-20px]', 'pointer-events-none');
            toast.classList.add('opacity-100', 'translate-y-0');
            
            // إخفاء الإشعار بعد 5 ثواني
            setTimeout(() => {
                toast.classList.remove('opacity-100', 'translate-y-0');
                toast.classList.add('opacity-0', 'translate-y-[-20px]', 'pointer-events-none');
            }, 5000);
        }

        if (firebaseConfig.appId) {
            firebase.initializeApp(firebaseConfig);
            const messaging = firebase.messaging();

            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('/firebase-messaging-sw.js')
                .then(function(registration) {
                    console.log('Service Worker registered with scope:', registration.scope);
                    
                    Notification.requestPermission().then((permission) => {
                        if (permission === 'granted') {
                            return messaging.getToken({ vapidKey: 'BB4OZnjyJYR4TD0upASHe4hfattAbaoHfqbk_iuzv_X2qCsL_YgGre6ejwR3aX2Z3snTaK83x9UXtleMGjAgSM0' });
                        } else {
                            throw new Error('Permission not granted');
                        }
                    }).then((token) => {
                        if (token) {
                            fetch("{{ route('save.fcm.token') }}", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                },
                                body: JSON.stringify({ token: token })
                            });
                        }
                    }).catch((err) => {
                        console.error("An error occurred while retrieving token. ", err);
                    });

                    // استقبال الإشعارات والموقع مفتوح
                    messaging.onMessage((payload) => {
                        console.warn("🔔 MESSAGE RECEIVED IN FOREGROUND! 🔔", payload);
                        
                        // إظهار الإشعار داخل الصفحة (Toast)
                        showCustomToast(payload.notification.title, payload.notification.body);

                        // تحديث عداد الإشعارات أو إعادة تحميل البيانات إذا كنت في صفحة الطلبات
                        if (window.location.pathname.includes('/requests')) {
                            // إعادة تحميل الصفحة تلقائياً لرؤية الطلب الجديد
                            setTimeout(() => { window.location.reload(); }, 2000);
                        }
                    });

                }).catch(function(err) {
                    console.error('Service Worker registration failed: ', err);
                });
            }
        }
    </script>
</body>
</html>
