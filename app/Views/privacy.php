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
                <span class="text-primary font-bold">سياسة الخصوصية</span>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
        <!-- Content -->
        <div class="mb-12">
            <h1 class="text-3xl font-bold text-[#366E53] mb-8 text-center">سياسة الخصوصية</h1>
            
            <div class="space-y-8 text-gray-600 leading-relaxed text-lg">
                
                <!-- Section 1 -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-4">1. مقدمة</h2>
                    <p>
                        نحن في منصة Tatwa3 نولي اهتماماً كبيراً لخصوصية زوارنا ومستخدمينا. توضح سياسة الخصوصية هذه كيفية جمعنا واستخدامنا وحمايتنا لمعلوماتك الشخصية عند استخدامك لمنصتنا.
                    </p>
                </section>

                <!-- Section 2 -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-4">2. المعلومات التي نجمعها</h2>
                    <p class="mb-2">قد نقوم بجمع المعلومات التالية:</p>
                    <ul class="list-disc list-inside space-y-2 mr-4">
                        <li>المعلومات الشخصية التي تقدمها عند التسجيل (مثل الاسم، البريد الإلكتروني، رقم الهاتف).</li>
                        <li>معلومات حول استخدامك للمنصة وتفاعلك مع الحملات والفرص التطوعية.</li>
                        <li>معلومات الجهاز والمتصفح الذي تستخدمه للوصول إلى المنصة.</li>
                    </ul>
                </section>

                <!-- Section 3 -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-4">3. كيفية استخدام المعلومات</h2>
                    <p class="mb-2">نستخدم المعلومات التي نجمعها للأغراض التالية:</p>
                    <ul class="list-disc list-inside space-y-2 mr-4">
                        <li>تحسين وتطوير خدمات المنصة وتجربة المستخدم.</li>
                        <li>التواصل معك بشأن حسابك أو الحملات التي تتابعها.</li>
                        <li>ضمان أمان المنصة ومنع الاحتيال.</li>
                        <li>الامتثال للمتطلبات القانونية والتنظيمية.</li>
                    </ul>
                </section>

                <!-- Section 4 -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-4">4. مشاركة المعلومات</h2>
                    <p>
                        نحن لا نبيع أو نؤجر معلوماتك الشخصية لأطراف ثالثة. قد نشارك معلوماتك فقط مع الجهات الموثوقة التي تساعدنا في تشغيل المنصة، وذلك وفقاً لضمانات السرية والأمان المناسبة.
                    </p>
                </section>

                <!-- Section 5 -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-4">5. أمن البيانات</h2>
                    <p>
                        نحن نتخذ تدابير أمنية تقنية وتنظيمية مناسبة لحماية معلوماتك من الوصول غير المصرح به أو التغيير أو الإفصاح أو الإتلاف.
                    </p>
                </section>

                <!-- Section 6 -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-4">6. اتصل بنا</h2>
                    <p>
                        إذا كان لديك أي أسئلة أو استفسارات حول سياسة الخصوصية هذه، يرجى التواصل معنا عبر صفحة "اتصل بنا".
                    </p>
                </section>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
