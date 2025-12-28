<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Hero Section -->
<div class="relative flex flex-col h-[530px] overflow-hidden">
    <div class="flex">
        <img class="w-[840px] h-[475px] z-[1] relative bottom-[80px] left-[1px] right-[0px]" src="<?= base_url('Images/Donation.svg') ?>" alt="">
        <img class="w-full h-[530px] relative bottom-[110px] left-[110px]" src="<?= base_url('Images/Hero-section-Background.svg') ?>" alt="">
        <div class="absolute bottom-[300px] left-[300px] flex flex-col items-center justify-center">
            <h1 class="text-4xl font-bold text-white">ساهم في صنع تأثير حقيقي اليوم</h1>
            <p class="text-white mt-[16px]">كل تبرع، وكل لحظة تطوع… تصنع فرقاً في حياة شخص يحتاجك.</p>
            <div class="flex gap-4 mt-[16px]">
                <a href="<?= base_url('/campaigns') ?>" class="bg-[#FFFFFF] text-[#51BF60] px-6 py-2 rounded-full mt-4 font-bold hover:bg-gray-100 transition">ابدأ بالتبرع الآن</a>
                <a href="<?= base_url('/volunteers') ?>" class="bg-[#51BF60] text-white px-6 py-2 rounded-full mt-4 font-bold hover:bg-green-700 transition">سجّل كمتطوّع</a>
            </div>
        </div>
    </div>
    <div class="bg-[#7CE393] w-[500px] h-[500px] rounded-[600px] absolute bottom-[100px] right-[-60px]"></div>
</div>

<!-- Features Section -->
<div class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">ماذا يميّز منصّتنا؟</h2>
        <p class="text-gray-500 mb-16 max-w-2xl mx-auto">نسعى لمنحك تجربة تبرع آمنة، سهلة، وموثوقة في كل خطوة.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition border border-gray-100">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 text-primary">
<img src="<?= base_url('Images/feature2.svg') ?>" alt="">       
         </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">حملات موثوقة ومعتمدة</h3>
                <p class="text-gray-500 leading-relaxed">نعمل فقط مع الجهات والجمعيات التي تم التحقق منها، لضمان وصول تبرعك إلى من يستحق فعلاً.</p>
            </div>
            
            <!-- Feature 2 -->
            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition border border-gray-100">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 text-primary">
<img src="<?= base_url('Images/feature1.svg') ?>" alt="">       
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">مجتمع من متطوعين</h3>
                <p class="text-gray-500 leading-relaxed">نوفر مساحة واسعة للمتطوعين للمساهمة في المبادرات المجتمعية.</p>
            </div>
            
            <!-- Feature 3 -->
            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition border border-gray-100">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 text-primary">
<img src="<?= base_url('Images/feature3.svg') ?>" alt="">       
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">سهولة في التبرع والتطوع</h3>
                <p class="text-gray-500 leading-relaxed">بخطوات بسيطة يمكنك التبرع أو التسجيل كمتطوّع دون أي تعقيد.</p>
            </div>
        </div>
    </div>
</div>

<!-- Stats Strip -->
<div class="py-12 bg-cover bg-center" style="background-image: url('<?= base_url('Images/statusCover.svg') ?>')">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center text-white">
            <div>
                <div class="text-4xl font-bold mb-2">+<?= number_format($stats['campaigns']) ?></div>
                <div class="text-green-100 font-medium">عدد الحملات</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">+<?= number_format($stats['volunteers']) ?></div>
                <div class="text-green-100 font-medium">عدد المتطوعين</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">+<?= number_format($stats['donors']) ?></div>
                <div class="text-green-100 font-medium">عدد المساهمين</div>
            </div>
        </div>
    </div>
</div>

<!-- About Section -->
<div class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="relative">
                <div class="rounded-full overflow-hidden border-8 border-white shadow-2xl w-80 h-80 mx-auto lg:w-96 lg:h-96">
                    <img src="<?= base_url('Images/aboutCover.svg') ?>" alt="Volunteers" class="w-full h-full object-cover">
                </div>
                <!-- Decorative Elements could go here -->
            </div>
            <div>
                <h4 class="text-primary font-bold mb-2">من نحن</h4>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Tatwa3 - حيث يصبح عطاؤك ملموساً</h2>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    نحن منصة عربية حديثة تهدف إلى ربط المتبرعين بالجهات الخيرية والمتطوعين بطريقة آمنة وشفافة.
                    نسعى لتسهيل التبرع والمساهمة في الأعمال الخيرية من خلال حلول رقمية مبتكرة تتيح لك متابعة أثر عطائك خطوة بخطوة.
                </p>
                <ul class="space-y-4">
                    <li class="flex items-center">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white ml-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="text-gray-700 font-medium">اختيار الحملات التي تريد دعمها</span>
                    </li>
                    <li class="flex items-center">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white ml-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="text-gray-700 font-medium">الانضمام كمتطوع والمشاركة في تغيير حياة الآخرين</span>
                    </li>
                    <li class="flex items-center">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white ml-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="text-gray-700 font-medium">التبرع بسهولة وأمان</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Campaigns Section -->
<div class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">الحملات النشطة</h2>
            <p class="text-gray-500">فرص حقيقية لصناعة الأثر الآن</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php if (empty($campaigns)): ?>
                <div class="col-span-3 text-center py-12 text-gray-500">
                    لا توجد حملات نشطة حالياً
                </div>
            <?php else: ?>
                <?php foreach ($campaigns as $campaign): ?>
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-xl transition group">
                    <div class="relative h-56 overflow-hidden">
                        <?php 
                        $imageSrc = $campaign['image'];
                        if ($imageSrc && strpos($imageSrc, 'http') !== 0) {
                            $imageSrc = base_url($imageSrc);
                        } elseif (!$imageSrc) {
                            $imageSrc = 'https://via.placeholder.com/800x600?text=No+Image';
                        }
                        ?>
                        <img src="<?= $imageSrc ?>" alt="<?= esc($campaign['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-primary"><?= esc($campaign['category']) ?></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2"><?= esc($campaign['title']) ?></h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2"><?= esc($campaign['description']) ?></p>
                        
                        <div class="mb-4">
                            <?php 
                            $percent = ($campaign['goal_amount'] > 0) 
                                ? min(100, round(($campaign['current_amount'] / $campaign['goal_amount']) * 100)) 
                                : 0; 
                            ?>
                            <div class="flex justify-between text-sm font-bold text-gray-700 mb-2">
                                <span>تم جمع: <?= number_format($campaign['current_amount']) ?> دينار</span>
                                <span class="text-primary"><?= $percent ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-primary h-2.5 rounded-full" style="width: <?= $percent ?>%"></div>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <a href="<?= base_url('campaigns/' . $campaign['id']) ?>" class="text-primary font-bold hover:underline">اقرأ التفاصيل</a>
                            <a href="<?= base_url('campaigns/' . $campaign['id']) ?>" class="bg-primary text-white px-6 py-2 rounded-full text-sm font-bold hover:bg-dark transition">تبرع الآن</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-12">
            <a href="<?= base_url('campaigns') ?>" class="inline-block border-2 border-primary text-primary px-10 py-3 rounded-full font-bold hover:bg-primary hover:text-white transition">المزيد</a>
        </div>
    </div>
</div>

<!-- Steps Section -->
<div class="py-20 bg-cover bg-center text-white relative overflow-hidden" style="background-image: url('<?= base_url('Images/volunteerCover.svg') ?>')">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h2 class="text-3xl font-bold mb-4">كن جزءاً من فريق الخير</h2>
        <p class="text-green-100 mb-16 max-w-2xl mx-auto">لا تدع تبرعاتك تنتظر.. بادر الآن وكن سبباً في تغيير حياة الكثيرين.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 h-[200px] w-[900px] mx-auto">
            <div class="bg-white p-8 rounded-2xl border border-white/20">
                <div class="w-12 h-12 bg-[#51BF60] text-white rounded-full flex items-center justify-center text-xl font-bold mx-auto mb-6">1</div>
                <h3 class="text-black text-xl font-bold mb-2">شهادات وإشادات</h3>
                <p class="text-gray-600 text-sm">بعد كل مشاركة، يمكنك الحصول على شهادة مشاركة من الجهة المنظمة، والتي تُضاف مباشرة إلى ملفك في Tatwa3.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl border border-white/20 z-[5]">
                <div class="w-12 h-12 bg-[#51BF60] text-white rounded-full flex items-center justify-center text-xl font-bold mx-auto mb-6">2</div>
                <h3 class="text-black text-xl font-bold mb-2">التسجيل والمشاركة بسهولة </h3>
                <p class="text-gray-600 text-sm">سجل في أي فرصة بضغطة زر، وتابع حالة طلبك أولًا بأول من ملفّك الشخصي.</p>
                 
            </div>
            <div class="bg-white p-8 rounded-2xl border border-white/20">
                <div class="w-12 h-12 bg-[#51BF60] text-white rounded-full flex items-center justify-center text-xl font-bold mx-auto mb-6">3</div>
                <h3 class="text-black text-xl font-bold mb-2">فرص تطوّعية متنوعة</h3>
                <p class="text-gray-600 text-sm">اكتشف مئات الفرص التطوّعية التي تغطي مجالات التعليم، الصحة، البيئة، الفعاليات، والإغاثة المجتمعية. كل فرصة توضّح المهام، المتطلبات، الوقت، والموقع.</p>
            </div>
            <div class="bg-[#366E53] p-8 rounded-2xl border border-white/20 relative bottom-[240px] right-[308px] w-[256px] h-[216px] rotate-[-6deg]"> 
                </div>
        </div>
        
        <div class="mt-32">
            <a href="#" class="bg-white text-primary px-10 py-3 rounded-full font-bold hover:bg-gray-100 transition shadow-lg">ابدأ التطوع الآن</a>
        </div>
    </div>
</div>

<!-- Stories Section -->
<div class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">قصص تثبت أن الخير يصنع الفرق</h2>
            <p class="text-gray-500">في Tatwa3، لا نعيش حملات فقط.. بل نعيش نتائجها.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php if (empty($stories)): ?>
                <div class="col-span-2 text-center py-12 text-gray-500">
                    لا توجد قصص نجاح منشورة حالياً
                </div>
            <?php else: ?>
                <?php foreach ($stories as $story): ?>
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col md:flex-row">
                    <div class="md:w-2/5">
                        <?php 
                        $imageSrc = $story['image'];
                        if ($imageSrc && strpos($imageSrc, 'http') !== 0) {
                            $imageSrc = base_url($imageSrc);
                        } elseif (!$imageSrc) {
                            $imageSrc = 'https://via.placeholder.com/800x600?text=No+Image';
                        }
                        ?>
                        <img src="<?= $imageSrc ?>" alt="<?= esc($story['title']) ?>" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 md:w-3/5 flex flex-col justify-center">
                        <h3 class="text-xl font-bold text-gray-900 mb-2"><?= esc($story['title']) ?></h3>
                        <p class="text-gray-500 text-sm mb-4 leading-relaxed line-clamp-3"><?= esc($story['content']) ?></p>
                        <a href="<?= base_url('stories/' . $story['id']) ?>" class="text-primary font-bold text-sm hover:underline">اقرأ القصة كاملة</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-12">
            <a href="<?= base_url('stories') ?>" class="inline-block border-2 border-primary text-primary px-10 py-3 rounded-full font-bold hover:bg-primary hover:text-white transition">المزيد</a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
