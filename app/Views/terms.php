<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="bg-white min-h-screen pb-20">
    <!-- Breadcrumb -->
    <div class="bg-gray-50 py-4 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="/" class="hover:text-primary transition">الرئيسية</a>
                <span class="text-gray-300">/</span>
                <span>حول المنصة</span>
                <span class="text-gray-300">/</span>
                <span class="text-primary font-bold">الشروط والأحكام</span>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
        <!-- Content -->
        <div class="mb-12">
            <h1 class="text-3xl font-bold text-[#366E53] mb-8 text-center">الشروط والأحكام</h1>
            
            <div class="space-y-8 text-gray-600 leading-relaxed text-lg">
                
                <!-- Section 1 -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-4">1. قبول الشروط</h2>
                    <p>
                        مرحباً بك في منصة Tatwa3. باستخدامك لهذه المنصة، فإنك توافق على الالتزام بهذه الشروط والأحكام. إذا كنت لا توافق على أي جزء من هذه الشروط، فلا يحق لك استخدام المنصة.
                    </p>
                </section>

                <!-- Section 2 -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-4">2. استخدام المنصة</h2>
                    <p class="mb-2">يجب عليك استخدام المنصة لأغراض مشروعة فقط. يُحظر عليك:</p>
                    <ul class="list-disc list-inside space-y-2 mr-4">
                        <li>استخدام المنصة بأي طريقة تنتهك القوانين أو اللوائح المحلية أو الدولية.</li>
                        <li>محاولة الوصول غير المصرح به إلى أي جزء من المنصة أو الأنظمة المرتبطة بها.</li>
                        <li>نشر أو نقل أي محتوى ضار أو مسيء أو غير قانوني.</li>
                    </ul>
                </section>

                <!-- Section 3 -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-4">3. حقوق الملكية الفكرية</h2>
                    <p>
                        جميع المحتويات الموجودة على هذه المنصة، بما في ذلك النصوص والرسومات والشعارات والصور والبرمجيات، هي ملك لمنصة Tatwa3 أو مرخصيها ومحمية بموجب قوانين حقوق النشر والملكية الفكرية.
                    </p>
                </section>

                <!-- Section 4 -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-4">4. حدود المسؤولية</h2>
                    <p>
                        يتم تقديم المنصة "كما هي" و"كما هي متاحة". لا تقدم Tatwa3 أي ضمانات، صريحة أو ضمنية، بشأن دقة أو اكتمال أو موثوقية المحتوى أو توفر المنصة. لن نكون مسؤولين عن أي أضرار مباشرة أو غير مباشرة تنشأ عن استخدامك للمنصة.
                    </p>
                </section>

                <!-- Section 5 -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-4">5. التعديلات</h2>
                    <p>
                        نحتفظ بالحق في تعديل هذه الشروط والأحكام في أي وقت. سيتم نشر أي تغييرات على هذه الصفحة، ويعتبر استمرارك في استخدام المنصة بعد نشر التغييرات قبولاً لها.
                    </p>
                </section>

                <!-- Section 6 -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-4">6. القانون الواجب التطبيق</h2>
                    <p>
                        تخضع هذه الشروط والأحكام وتفسر وفقاً لقوانين دولة ليبيا.
                    </p>
                </section>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
