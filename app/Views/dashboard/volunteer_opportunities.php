<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('title') ?>فرص التطوع<?= $this->endSection() ?>

<?= $this->section('sidebar') ?>
    <a href="<?= base_url('dashboard/user') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
        نظرة عامة
    </a>
    <a href="<?= base_url('dashboard/my-donations') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        تبرعاتي
    </a>
    <a href="<?= base_url('dashboard/volunteer-opportunities') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/10 text-primary font-bold">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
        فرص التطوع
    </a>
    <a href="<?= base_url('dashboard/settings') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        الإعدادات
    </a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">فرص التطوع</h1>
    <p class="text-gray-500 mt-1">اكتشف الحملات التي تحتاج إلى متطوعين</p>
</div>

<!-- Opportunities Grid -->
<?php if (empty($opportunities)): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
        <p class="text-gray-500">لا توجد فرص تطوع متاحة حالياً</p>
        <a href="<?= base_url('campaigns') ?>" class="inline-block mt-4 bg-primary text-white px-6 py-2 rounded-full font-bold hover:bg-dark transition">تصفح الحملات</a>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($opportunities as $campaign): ?>
            <?php 
                $percent = ($campaign['goal_amount'] > 0) ? round(($campaign['current_amount'] / $campaign['goal_amount']) * 100) : 0;
                $daysLeft = 0;
                if ($campaign['end_date']) {
                    $end = new DateTime($campaign['end_date']);
                    $now = new DateTime();
                    $diff = $now->diff($end);
                    $daysLeft = ($diff->invert == 0) ? $diff->days : 0;
                }
                
                // Handle image path
                $imageSrc = 'https://via.placeholder.com/400x300';
                if (!empty($campaign['image'])) {
                    if (strpos($campaign['image'], 'http') === 0) {
                        $imageSrc = $campaign['image'];
                    } else {
                        $imageSrc = base_url($campaign['image']);
                    }
                }
            ?>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition">
                <div class="relative h-48">
                    <img src="<?= $imageSrc ?>" 
                         alt="<?= esc($campaign['title']) ?>"
                         class="w-full h-full object-cover">
                    <span class="absolute top-3 right-3 bg-primary text-white text-xs font-bold px-3 py-1 rounded-full">
                        متاح للتطوع
                    </span>
                </div>
                
                <div class="p-5">
                    <h3 class="font-bold text-gray-900 mb-2 line-clamp-1"><?= esc($campaign['title']) ?></h3>
                    <p class="text-gray-500 text-sm mb-4 line-clamp-2"><?= esc($campaign['description']) ?></p>
                    
                    <div class="flex justify-between text-sm mb-3">
                        <span class="text-gray-500">تقدم الحملة</span>
                        <span class="font-bold text-primary"><?= $percent ?>%</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2 mb-4">
                        <div class="bg-primary h-2 rounded-full" style="width: <?= $percent ?>%"></div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            باقي <?= $daysLeft ?> يوم
                        </span>
                        <a href="<?= base_url('campaigns/' . $campaign['id']) ?>" 
                           class="bg-primary text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-dark transition">
                            سجّل الآن
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Pagination -->
    <div class="mt-8">
        <?= $pager->links() ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
