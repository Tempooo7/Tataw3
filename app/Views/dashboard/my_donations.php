<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('title') ?>تبرعاتي<?= $this->endSection() ?>

<?= $this->section('sidebar') ?>
    <a href="<?= base_url('dashboard/user') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
        نظرة عامة
    </a>
    <a href="<?= base_url('dashboard/my-donations') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/10 text-primary font-bold">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        تبرعاتي
    </a>
    <a href="<?= base_url('dashboard/settings') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        الإعدادات
    </a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">تبرعاتي</h1>
    <p class="text-gray-500 mt-1">تتبع جميع تبرعاتك ومساهماتك</p>
</div>

<!-- Total Summary -->
<div class="bg-gradient-to-l from-primary to-[#2d5a42] p-8 rounded-2xl shadow-sm mb-8 text-white">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-white/80 mb-2">إجمالي التبرعات</p>
            <h2 class="text-4xl font-bold"><?= number_format($totalDonations) ?> <span class="text-2xl font-normal">دينار</span></h2>
        </div>
        <div class="p-4 bg-white/20 rounded-full">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
        </div>
    </div>
</div>

<!-- Donations List -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <h3 class="font-bold text-gray-900">جميع التبرعات</h3>
    </div>
    
    <?php if (empty($donations)): ?>
        <div class="p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
            <p class="text-gray-500">لم تقم بأي تبرعات بعد</p>
            <a href="<?= base_url('campaigns') ?>" class="inline-block mt-4 bg-primary text-white px-6 py-2 rounded-full font-bold hover:bg-dark transition">تصفح الحملات</a>
        </div>
    <?php else: ?>
        <div class="divide-y divide-gray-100">
            <?php foreach ($donations as $donation): ?>
                <div class="p-6 hover:bg-gray-50 transition">
                    <div class="flex items-center gap-4">
                        <?php 
                            $imageSrc = 'https://via.placeholder.com/100';
                            if (!empty($donation['campaign_image'])) {
                                if (strpos($donation['campaign_image'], 'http') === 0) {
                                    $imageSrc = $donation['campaign_image'];
                                } else {
                                    $imageSrc = base_url($donation['campaign_image']);
                                }
                            }
                        ?>
                        <img src="<?= $imageSrc ?>" 
                             alt="Campaign" 
                             class="w-20 h-20 rounded-lg object-cover">
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-900 mb-1"><?= esc($donation['campaign_title'] ?? 'حملة غير محددة') ?></h4>
                            <p class="text-sm text-gray-500">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <?= date('Y-m-d H:i', strtotime($donation['created_at'])) ?>
                                </span>
                            </p>
                        </div>
                        <div class="text-left">
                            <p class="text-2xl font-bold text-primary"><?= number_format($donation['amount']) ?> د.ل</p>
                            <span class="inline-block mt-1 px-3 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full">
                                <?= $donation['status'] === 'completed' ? 'مكتمل' : 'قيد المعالجة' ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <div class="p-6 border-t border-gray-100">
            <?= $pager->links() ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
