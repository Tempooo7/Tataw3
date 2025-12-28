<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تطوع - منصة الخير والتطوع</title>
    <link rel="icon" type="image/png" href="<?= base_url('favicon.png') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4CAF50',
                        secondary: '#8BC34A',
                        dark: '#2E7D32',
                        light: '#F1F8E9',
                        'accent-green': '#e8f5e9',
                    },
                    fontFamily: {
                        sans: ['"Bahij Helvetica Neue"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: "Bahij Helvetica Neue", sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Header -->
    <nav class="bg-gradient-to-l from-[#366E53] to-[#2d5a42] shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                
                <!-- Right Side: Logo & Links -->
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center ml-8">
                        <div class="flex items-center gap-2">
                            <img class="w-[32px] h-[32px]" src="<?= base_url('Images/Logo.svg') ?>" alt="">
                            <span class="text-2xl font-bold text-white">Tatwa3</span>
                        </div>
                    </div>
                    <div class="hidden sm:ml-6 sm:flex sm:space-x-8 sm:space-x-reverse">
                        <a href="<?= base_url('/') ?>" class="text-white hover:text-primary px-1 pt-1 text-base font-medium transition">الرئيسية</a>
                        <a href="<?= base_url('campaigns') ?>" class="text-white hover:text-primary px-1 pt-1 text-base font-medium transition">حملات التبرع</a>
                        <a href="<?= base_url('volunteers') ?>" class="text-white hover:text-primary px-1 pt-1 text-base font-medium transition">حملات التطوع</a>
                        
                        <!-- Dropdown Menu -->
                        <div class="relative group">
                            <button class="text-white hover:text-primary px-1 pt-1 text-base font-medium transition flex items-center gap-1 outline-none">
                                <span>حول المنصة</span>
                                <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <!-- Dropdown Content -->
                            <div class="absolute top-full right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top-right z-50">
                                <div class="p-4 grid grid-cols-2 gap-4">
                                    <!-- Column 1 -->
                                    <div class="space-y-3">
                                        <a href="<?= base_url('about') ?>" class="block text-sm text-gray-600 hover:text-primary transition">عن Tatwa3</a>
                                        <a href="<?= base_url('privacy') ?>" class="block text-sm text-gray-600 hover:text-primary transition">سياسة الخصوصية</a>
                                        <a href="<?= base_url('stories') ?>" class="block text-sm text-gray-600 hover:text-primary transition">قصص النجاح</a>
                                    </div>
                                    
                                    <!-- Column 2 -->
                                    <div class="space-y-3 border-r border-gray-100 pr-4">
                                        <a href="<?= base_url('terms') ?>" class="block text-sm text-gray-600 hover:text-primary transition">الشروط والأحكام</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Left Side: Auth Buttons / User Menu -->
                <div class="hidden sm:ml-6 sm:flex sm:items-center space-x-4 space-x-reverse">
                    <?php if (session()->get('isLoggedIn')): ?>
                      

                        <!-- User Dropdown -->
                        <div class="relative group">
                            <button class="flex items-center gap-2 bg-primary hover:bg-dark text-white px-4 py-2 rounded-full font-bold transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span>حسابي</span>
                            </button>
                            
                            <!-- Dropdown Content -->
                            <div class="absolute left-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top-left z-50">
                                <div class="py-2">
                                    <?php if (session()->get('role') === 'admin'): ?>
                                        <!-- Admin Menu -->
                                        <a href="<?= base_url('dashboard/admin') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/5 hover:text-primary transition">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                                                نظرة عامة
                                            </div>
                                        </a>
                                        <a href="<?= base_url('admin/campaigns') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/5 hover:text-primary transition">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                                الحملات
                                            </div>
                                        </a>
                                        <a href="<?= base_url('admin/stories') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/5 hover:text-primary transition">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                                القصص
                                            </div>
                                        </a>
                                        <a href="<?= base_url('admin/volunteers') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/5 hover:text-primary transition">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                                المتطوعين (أفراد)
                                            </div>
                                        </a>
                                        <a href="<?= base_url('admin/opportunities') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/5 hover:text-primary transition">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                                فرص التطوع
                                            </div>
                                        </a>
                                    <?php else: ?>
                                        <!-- User Menu -->
                                        <a href="<?= base_url('dashboard/user') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/5 hover:text-primary transition">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                                </svg>
                                                البيانات العامة
                                            </div>
                                        </a>
                                        <a href="<?= base_url('dashboard/my-donations') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/5 hover:text-primary transition">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                مساهماتي
                                            </div>
                                        </a>
                                        <a href="<?= base_url('dashboard/settings') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/5 hover:text-primary transition">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                                الملف الشخصي
                                            </div>
                                        </a>
                                    <?php endif; ?>
                                    <hr class="my-2">
                                    <a href="<?= base_url('logout') ?>" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition rounded-b-xl">
                                        <div class="flex items-center gap-2 font-bold">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                            </svg>
                                            تسجيل الخروج
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Guest Buttons -->
                        <a href="<?= base_url('login') ?>" class="text-white hover:text-primary px-3 py-2 rounded-md text-base font-medium">تسجيل الدخول</a>
                        <a href="<?= base_url('register') ?>" class="bg-primary text-white hover:bg-dark px-6 py-2 rounded-full text-base font-bold transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">سجل معنا</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="bg-[#366D52] text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <!-- Brand -->
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center gap-2 mb-6">
<img class="w-[32px] h-[32px]" src="<?= base_url('Images/Logo.svg') ?>" alt="">
                        <span class="text-2xl font-bold">Tatwa3</span>
                    </div>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        منصة خيرية تهدف إلى ربط المتبرعين بالجهات الخيرية والمتطوعين بطريقة آمنة وشفافة.
                    </p>
                </div>

                <!-- Links 1 -->
                <div>
                    <h3 class="text-lg font-bold mb-6">الروابط الرئيسية</h3>
                    <ul class="space-y-4">
                        <li><a href="#" class="text-gray-300 hover:text-white transition">الرئيسية</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition">حملات التبرع</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition">حملات التطوع</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition">عن المنصة</a></li>
                    </ul>
                </div>

                <!-- Links 2 -->
                <div>
                    <h3 class="text-lg font-bold mb-6">روابط مساعدة</h3>
                    <ul class="space-y-4">
                        <li><a href="#" class="text-gray-300 hover:text-white transition">الأسئلة الشائعة</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition">شروط الاستخدام</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition">سياسة الخصوصية</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition">تواصل معنا</a></li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div>
                    <h3 class="text-lg font-bold mb-6">قم بمتابعتنا</h3>
                    <div class="flex space-x-4 space-x-reverse mb-6">
                        <a href="#" class="text-white hover:text-primary transition"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-white hover:text-primary transition"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-white hover:text-primary transition"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white hover:text-primary transition"><i class="fab fa-linkedin fa-lg"></i></a>
                    </div>
                    <h3 class="text-lg font-bold mb-4">القائمة البريدية</h3>
                    <form class="flex">
                        <input type="email" placeholder="البريد الإلكتروني" class="px-4 py-2 rounded-r-md w-full text-gray-900 focus:outline-none">
                        <button class="bg-primary text-white px-4 py-2 rounded-l-md hover:bg-dark transition">اشتراك</button>
                    </form>
                </div>
            </div>
            
            <div class="mt-16 border-t border-gray-700 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm">جميع الحقوق محفوظة &copy; 2025 Tatwa3</p>
                <div class="flex space-x-6 space-x-reverse mt-4 md:mt-0">
                    <a href="#" class="text-gray-400 hover:text-white text-sm">سياسة الخصوصية</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm">شروط الاستخدام</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
