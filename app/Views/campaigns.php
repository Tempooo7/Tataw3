<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<div class="relative bg-[#366E53] h-[300px] overflow-hidden">
    <!-- Background Image Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="Images/campaignCover.svg" alt="Campaigns Background" class="w-full h-full object-cover opacity-20">
    </div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col justify-center items-start text-white">
        <h1 class="text-4xl font-bold mb-4">الحملات الخيرية المتاحة الآن</h1>
        <p class="text-xl text-gray-100 max-w-2xl">
            اكتشف جميع الحملات النشطة، واختر المبادرة التي ترغب بدعمها لصنع أثر حقيقي
        </p>
    </div>
</div>

<!-- Search Section -->
<div class="bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative max-w-2xl mx-auto">
            <input type="text" placeholder="ابحث عن حملة..." class="w-full px-6 py-4 rounded-full shadow-sm border-none focus:ring-2 focus:ring-primary text-gray-700 text-right pr-12">
            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- Sidebar Filters -->
        <div class="w-full lg:w-1/4 space-y-8">
            <form action="<?= base_url('campaigns') ?>" method="get" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="text-xl font-bold mb-6 text-gray-800">تصفية النتائج</h3>
                
                <!-- Category Filter -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">التصنيف</label>
                    <select name="category" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-2.5 bg-gray-50">
                        <option value="">الكل</option>
                        <option value="إغاثة" <?= isset($_GET['category']) && $_GET['category'] == 'إغاثة' ? 'selected' : '' ?>>إغاثة</option>
                        <option value="تعليم" <?= isset($_GET['category']) && $_GET['category'] == 'تعليم' ? 'selected' : '' ?>>تعليم</option>
                        <option value="صحة" <?= isset($_GET['category']) && $_GET['category'] == 'صحة' ? 'selected' : '' ?>>صحة</option>
                        <option value="بيئة" <?= isset($_GET['category']) && $_GET['category'] == 'بيئة' ? 'selected' : '' ?>>بيئة</option>
                        <option value="موسمي" <?= isset($_GET['category']) && $_GET['category'] == 'موسمي' ? 'selected' : '' ?>>موسمي</option>
                    </select>
                </div>

                <!-- Sort By Filter -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">ترتيب حسب</label>
                    <select name="sort_by" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-2.5 bg-gray-50">
                        <option value="">الأحدث</option>
                        <option value="most_funded" <?= isset($_GET['sort_by']) && $_GET['sort_by'] == 'most_funded' ? 'selected' : '' ?>>الأكثر دعماً</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-primary text-white font-bold py-2 px-4 rounded-lg hover:bg-dark transition">
                    تطبيق
                </button>
            </form>
        </div>

        <!-- Campaign Grid -->
        <div class="w-full lg:w-3/4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php if (empty($campaigns)): ?>
                    <div class="col-span-1 md:col-span-2 text-center py-12">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">لا توجد حملات حالياً</h3>
                        <p class="text-gray-500">نعمل على إضافة حملات جديدة قريباً. يرجى التحقق لاحقاً.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($campaigns as $campaign): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition duration-300 flex flex-col">
                        <div class="relative h-48">
                            <a href="<?= base_url('campaigns/' . $campaign['id']) ?>" class="block h-full">
                                <?php 
                                $imageSrc = $campaign['image'];
                                if ($imageSrc && strpos($imageSrc, 'http') !== 0) {
                                    $imageSrc = base_url($imageSrc);
                                } elseif (!$imageSrc) {
                                    $imageSrc = 'https://via.placeholder.com/400x200?text=No+Image';
                                }
                                ?>
                                <img src="<?= $imageSrc ?>" alt="<?= $campaign['title'] ?>" class="w-full h-full object-cover">
                                <span class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-gray-700">
                                    <?= $campaign['category'] ?>
                                </span>
                            </a>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <a href="<?= base_url('campaigns/' . $campaign['id']) ?>" class="hover:text-primary transition">
                                <h3 class="text-lg font-bold text-gray-900 mb-3"><?= $campaign['title']?></h3>
                            </a>
                            <p class="text-gray-500 text-sm mb-4 line-clamp-2 flex-1">
                                <?= $campaign['description'] ?>
                            </p>
                            
                            <!-- Progress -->
                            <div class="mb-4 mt-auto">
                                <?php $percent = ($campaign['goal_amount'] > 0) ? min(100, round(($campaign['current_amount'] / $campaign['goal_amount']) * 100)) : 0; ?>
                                <div class="flex justify-between text-xs font-bold mb-1">
                                    <span class="text-primary"><?= $percent ?>%</span>
                                    <span class="text-gray-500">تم جمع <?= number_format($campaign['current_amount']) ?> من <?= number_format($campaign['goal_amount']) ?></span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-2">
                                    <div class="bg-primary h-2 rounded-full" style="width: <?= $percent ?>%"></div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                                <span class="text-lg font-bold text-gray-900"><?= number_format($campaign['goal_amount'] - $campaign['current_amount']) ?> <span class="text-xs text-gray-500 font-normal">متبقي</span></span>
                                <a href="<?= base_url('campaigns/' . $campaign['id']) ?>" class="px-6 py-2 rounded-full border border-primary text-primary hover:bg-primary hover:text-white transition text-sm font-bold">
                                    تفاصيل الحملة
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if (!empty($campaigns)): ?>
            <div class="mt-12 flex justify-center">
                <?= $pager->links() ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
