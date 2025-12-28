<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tatwa3 - لوحة التحكم</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;700;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#366E53',
                        secondary: '#F3F4F6',
                        dark: '#1F2937',
                    },
                    fontFamily: {
                        sans: ['"Bahij Helvetica Neue"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        @font-face {
            font-family: "Bahij Helvetica Neue";
            src: url("<?= base_url('fonts/Bahij_Helvetica_Neue_Roman.ttf') ?>") format("truetype");
            font-weight: normal;
            font-style: normal;
        }
        @font-face {
            font-family: "Bahij Helvetica Neue";
            src: url("<?= base_url('fonts/Bahij_Helvetica_Neue_Bold.ttf') ?>") format("truetype");
            font-weight: bold;
            font-style: normal;
        }
        body {
            font-family: "Bahij Helvetica Neue", sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Main Navbar -->
    <?php if (session()->get('role') !== 'admin'): ?>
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
                
                <!-- Left Side: User Menu -->
                <div class="hidden sm:ml-6 sm:flex sm:items-center space-x-4 space-x-reverse">
               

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
                                    <a href="<?= base_url('dashboard/user') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                            </svg>
                                            البيانات العامة
                                        </div>
                                    </a>
                                    <a href="<?= base_url('dashboard/my-donations') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            مساهماتي
                                        </div>
                                    </a>
                                    <a href="<?= base_url('dashboard/settings') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition">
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
                </div>
            </div>
        </div>
    </nav>
    <?php endif; ?>

    <div class="flex overflow-hidden" style="height: calc(100vh - <?= (session()->get('role') === 'admin') ? '0px' : '5rem' ?>);">
        
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-l border-gray-200 hidden md:flex flex-col">
            <!-- Logo -->
            <div class="h-16 flex items-center justify-center border-b border-gray-100 flex-shrink-0">
                <a href="/" class="flex items-center gap-2">
                    <img src="<?= base_url('Images/LogoG.svg') ?>" alt="Tatwa3" class="w-8 h-8">
                    <span class="text-xl font-bold text-primary">Tatwa3</span>
                </a>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 py-4 px-3 space-y-1">
                <?= $this->renderSection('sidebar') ?>
            </nav>

            <!-- User Profile (Bottom) -->
            <div class="border-t border-gray-100 p-4 flex-shrink-0">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 font-bold">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-bold text-gray-900 truncate"><?= session()->get('username') ?? 'المستخدم' ?></p>
                        <p class="text-xs text-gray-500 truncate"><?= session()->get('email') ?? 'user@example.com' ?></p>
                    </div>
                </div>
                <a href="<?= base_url('logout') ?>" class="flex items-center gap-2 text-red-600 hover:text-red-700 text-sm font-bold w-full justify-center py-2 bg-red-50 hover:bg-red-100 rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    تسجيل الخروج
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            
            <!-- Top Header -->
            <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-4 sm:px-6 lg:px-8 z-10">
                <div class="flex items-center gap-4 flex-1">
                   
                    
                    <!-- Search Bar -->

                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50 p-4 sm:p-6 lg:p-8">
                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

    <!-- Custom Confirmation Modal -->
    <div id="confirmModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 hidden opacity-0 transition-opacity duration-200">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 transform scale-95 transition-transform duration-200" id="confirmModalContent">
            <div class="p-6">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-900" id="confirmTitle">تأكيد الإجراء</h3>
                        <p class="text-gray-600 mt-1" id="confirmMessage">هل أنت متأكد؟</p>
                    </div>
                </div>
                <div class="flex gap-3 mt-6">
                    <button onclick="window.confirmModalCancel()" class="flex-1 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-lg transition">
                        إلغاء
                    </button>
                    <button onclick="window.confirmModalConfirm()" class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition">
                        تأكيد
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Custom Confirm Modal Functions
    window.showConfirmModal = function(message, title = 'تأكيد الإجراء') {
        return new Promise((resolve) => {
            const modal = document.getElementById('confirmModal');
            const content = document.getElementById('confirmModalContent');
            
            document.getElementById('confirmTitle').textContent = title;
            document.getElementById('confirmMessage').textContent = message;
            
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            }, 10);
            
            window.confirmModalConfirm = () => {
                modal.classList.add('opacity-0');
                content.classList.remove('scale-100');
                content.classList.add('scale-95');
                setTimeout(() => modal.classList.add('hidden'), 200);
                resolve(true);
            };
            
            window.confirmModalCancel = () => {
                modal.classList.add('opacity-0');
                content.classList.remove('scale-100');
                content.classList.add('scale-95');
                setTimeout(() => modal.classList.add('hidden'), 200);
                resolve(false);
            };
        });
    };

    // Store form confirmation messages and remove onsubmit attributes
    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('form[onsubmit]');
        forms.forEach(form => {
            const onsubmit = form.getAttribute('onsubmit');
            if (onsubmit && onsubmit.includes('confirm(')) {
                // Extract message from confirm() call
                const match = onsubmit.match(/confirm\(['"](.+?)['"]\)/);
                const message = match ? match[1] : 'هل أنت متأكد؟';
                
                // Store message as data attribute
                form.dataset.confirmMessage = message;
                
                // Remove onsubmit to prevent browser confirm
                form.removeAttribute('onsubmit');
                
                // Add submit event listener
                form.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    const confirmed = await window.showConfirmModal(this.dataset.confirmMessage);
                    
                    if (confirmed) {
                        // Create a flag to bypass this listener
                        this.dataset.confirmed = 'true';
                        this.submit();
                    }
                });
            }
        });
    });
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
