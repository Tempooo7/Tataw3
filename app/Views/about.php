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
                <span class="text-primary font-bold">عن Tatwa3</span>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
        <!-- Logo Section -->
        <div class="flex justify-center mb-8">
            <div class="w-20 h-20 bg-[#366E53] rounded-full shadow-sm flex items-center justify-center border border-gray-100 p-4">
                <img class="w-16 h-16" src="<?= base_url('Images/Logo.svg') ?>" alt="Tatwa3">
            </div>
        </div>

        <!-- Content -->
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-[#366E53] mb-8">عن Tatwa3</h1>
            
            <div class="text-right space-y-6 text-gray-600 leading-relaxed text-lg">
                <p>
                    انطلاقاً من إيماننا العميق بأهمية العمل التطوعي والخيري في بناء المجتمعات، تأتي منصة Tatwa3 كجسر يربط بين أصحاب الأيادي البيضاء والمحتاجين، وبين المتطوعين والفرص التي تصنع الأثر.
                </p>
                
                <p>
                    نحن منصة رقمية متكاملة تهدف إلى تسهيل وتنظيم العمل الخيري والتطوعي في ليبيا. نسعى لتمكين الجمعيات الخيرية من الوصول إلى جمهور أوسع، وتوفير بيئة آمنة وموثوقة للمتبرعين والمتطوعين للمساهمة في تنمية المجتمع.
                </p>

                <p>
                    من خلال Tatwa3، يمكن للمستخدمين استكشاف الحملات الخيرية الموثقة، التبرع بكل سهولة وشفافية، والمشاركة في الفرص التطوعية التي تناسب مهاراتهم واهتماماتهم. نحن نؤمن بأن التقنية يمكن أن تكون أداة قوية لخدمة الإنسانية.
                </p>

                <p>
                    رؤيتنا هي أن نكون المنصة الرائدة في ليبيا للعمل الإنساني، حيث تتضافر الجهود وتتوحد الطاقات لصنع مستقبل أفضل للجميع. انضم إلينا اليوم وكن جزءاً من قصة العطاء.
                </p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
