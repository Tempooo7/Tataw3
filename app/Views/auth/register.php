<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>انشاء حساب - Tatwa3</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: "Bahij Helvetica Neue", sans-serif; }
    </style>
</head>
<body class="bg-white">

    <div class="grid grid-cols-1 lg:grid-cols-2 min-h-screen">
        
        <!-- Right Side: Form -->
        <div class="flex items-center justify-center p-4 h-screen overflow-hidden">
            <div class="w-full max-w-sm space-y-2">
                <!-- Logo -->
                <div class="flex items-center gap-2 mb-2 justify-end lg:justify-start">
                    <img src="<?= base_url('Images/LogoG.svg') ?>" alt="Tatwa3" class="w-8 h-8">
                    <span class="text-2xl font-bold text-[#366E53]">Tatwa3</span>
                </div>

                <div class="text-center">
                    <h2 class="text-2xl font-bold text-gray-900 mb-1">انشاء حساب</h2>
                    <p class="text-gray-500 text-sm">انضم إلى Tatwa3 اليوم.</p>
                </div>

                <?php if (isset($validation)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 text-sm" role="alert">
                        <?= $validation->listErrors() ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('register') ?>" method="POST" class="mt-2 space-y-2">
                    <?= csrf_field() ?>
                    <div class="space-y-2">
                        <div>
                            <label for="full_name" class="block text-xs font-bold text-gray-700 mb-1">الاسم كامل</label>
                            <div class="relative">
                                <input type="text" name="full_name" id="full_name" value="<?= old('full_name') ?>" class="block w-full pr-9 pl-3 py-2 rounded-lg bg-gray-50 border-transparent focus:bg-white focus:border-primary focus:ring-0 transition text-right text-sm" placeholder="الاسم">
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold text-gray-700 mb-1">البريد الالكتروني</label>
                            <div class="relative">
                                <input type="email" name="email" id="email" value="<?= old('email') ?>" class="block w-full pr-9 pl-3 py-2 rounded-lg bg-gray-50 border-transparent focus:bg-white focus:border-primary focus:ring-0 transition text-right text-sm" placeholder="البريد الالكتروني">
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-bold text-gray-700 mb-1">كلمة المرور</label>
                            <div class="relative">
                                <input type="password" name="password" id="password" class="block w-full pr-9 pl-9 py-2 rounded-lg bg-gray-50 border-transparent focus:bg-white focus:border-primary focus:ring-0 transition text-right text-sm" placeholder="كلمة المرور">
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="confirm_password" class="block text-xs font-bold text-gray-700 mb-1">تأكيد كلمة المرور</label>
                            <div class="relative">
                                <input type="password" name="confirm_password" id="confirm_password" class="block w-full pr-9 pl-9 py-2 rounded-lg bg-gray-50 border-transparent focus:bg-white focus:border-primary focus:ring-0 transition text-right text-sm" placeholder="كلمة المرور">
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input id="terms" name="terms" type="checkbox" class="h-3 w-3 text-[#5CB85C] focus:ring-[#5CB85C] border-gray-300 rounded">
                        <label for="terms" class="mr-2 block text-xs text-gray-900">
                            أوافق على <a href="#" class="text-[#366E53] font-bold hover:underline">شروط الخدمة</a>
                        </label>
                    </div>

                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-full shadow-sm text-sm font-bold text-white bg-[#5CB85C] hover:bg-[#4cae4c] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#5CB85C] transition">
                        تسجيل
                    </button>

                    <div class="relative my-2">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center text-xs">
                            <span class="px-2 bg-white text-gray-500">او</span>
                        </div>
                    </div>

                    <!-- Google Login -->
                    <button type="button" class="w-full flex items-center justify-center gap-2 bg-white border border-gray-300 rounded-lg px-4 py-2 text-gray-700 font-medium hover:bg-gray-50 transition text-sm">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-4 h-4" alt="Google">
                        <span>التسجيل عبر حساب جوجل</span>
                    </button>

                    <div class="text-center mt-2">
                        <span class="text-gray-600 text-sm">هل لديك حساب ؟ </span>
                        <a href="<?= base_url('login') ?>" class="text-[#366E53] font-bold text-sm hover:underline">سجل هنا</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Left Side: Image -->
        <div class="hidden lg:block relative bg-gray-100">
            <img class="absolute inset-0 w-full h-full object-cover" src="Images/signUpCover.svg" alt="Volunteers">
            <div class="absolute inset-0 bg-black/10"></div>
        </div>
        
    </div>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#5CB85C',
                        dark: '#366E53',
                    },
                    fontFamily: {
                        sans: ['"Bahij Helvetica Neue"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</body>
</html>
