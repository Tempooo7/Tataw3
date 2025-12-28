<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<div class="relative bg-[#366E53] h-[300px] overflow-hidden">
    <!-- Background Image Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="<?= base_url('Images/campaignCover.svg') ?>" alt="Stories Background" class="w-full h-full object-cover opacity-20">
    </div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col justify-center items-start text-white">
        <h1 class="text-4xl font-bold mb-4">قصص تثبت أن الخير يصنع الفرق</h1>
        <p class="text-xl text-gray-100 max-w-2xl">
            في Tatwa3، لا نعيش حملات فقط.. بل نعيش نتائجها. اكتشف قصص النجاح التي صنعتها مساهماتكم.
        </p>
    </div>
</div>

<!-- Main Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php if (empty($stories)): ?>
            <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">لا توجد قصص نجاح حالياً</h3>
                <p class="text-gray-500">نعمل على إضافة قصص نجاح ملهمة قريباً. يرجى التحقق لاحقاً.</p>
            </div>
        <?php else: ?>
            <?php foreach ($stories as $story): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition duration-300 flex flex-col">
                <div class="relative h-56 overflow-hidden">
                    <?php 
                    $imageSrc = $story['image'];
                    if ($imageSrc && strpos($imageSrc, 'http') !== 0) {
                        $imageSrc = base_url($imageSrc);
                    } elseif (!$imageSrc) {
                        $imageSrc = 'https://via.placeholder.com/400x300?text=Story+Image';
                    }
                    ?>
                    <img src="<?= $imageSrc ?>" alt="<?= esc($story['title']) ?>" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    <span class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-primary">
                        <?= esc($story['category']) ?>
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col">
                    <h3 class="text-xl font-bold text-gray-900 mb-3"><?= esc($story['title']) ?></h3>
                    <p class="text-gray-500 text-sm mb-4 leading-relaxed flex-1">
                        <?= esc($story['excerpt']) ?>
                    </p>
                    
                    <div class="mt-auto pt-4 border-t border-gray-50 flex justify-end">
                        <a href="<?= base_url('stories/' . $story['id']) ?>" class="text-primary font-bold text-sm hover:underline flex items-center gap-1">
                            اقرأ القصة كاملة
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
