<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('title') ?>لوحة التحكم<?= $this->endSection() ?>

<?= $this->section('sidebar') ?>
    <a href="<?= base_url('/dashboard/admin') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/10 text-primary font-bold">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
        نظرة عامة
    </a>
    <a href="<?= base_url('/admin/campaigns') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-primary/10 hover:text-primary transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
        الحملات
    </a>
    <a href="<?= base_url('/admin/stories') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-primary/10 hover:text-primary transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
        القصص
    </a>
    <a href="<?= base_url('/admin/volunteers') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-primary/10 hover:text-primary transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        المتطوعين (أفراد)
    </a>
    <a href="<?= base_url('/admin/opportunities') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-primary/10 hover:text-primary transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
        فرص التطوع
    </a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">مرحباً بعودتك، <?= session()->get('username') ?></h1>
    <p class="text-gray-500 mt-1">إليك ما يحدث في منصتك اليوم.</p>
</div>

<?php if (session()->has('success')): ?>
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
        <span><?= session('success') ?></span>
        <button onclick="this.parentElement.remove()" class="text-green-800 hover:text-green-900">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
<?php endif; ?>

<!-- Completed Campaigns Notification -->
<?php if (!empty($completedCampaigns)): ?>
    <div class="bg-blue-50 border border-blue-200 text-blue-800 px-6 py-4 rounded-lg mb-6">
        <div class="flex items-start gap-3">
            <svg class="w-6 h-6 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div class="flex-1">
                <h3 class="font-bold text-lg mb-2">🎉 حملات وصلت لأهدافها!</h3>
                <p class="mb-3">الحملات التالية وصلت إلى أهدافها المالية:</p>
                <ul class="space-y-2">
                    <?php foreach ($completedCampaigns as $campaign): ?>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span class="font-medium"><?= esc($campaign['title']) ?></span>
                            <span class="text-sm text-blue-600">(<?= number_format($campaign['goal_amount']) ?> د.ل)</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="text-blue-800 hover:text-blue-900">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </div>
<?php endif; ?>

<!-- Completed Volunteer Opportunities Notification -->
<?php if (!empty($completedOpportunities)): ?>
    <div class="bg-purple-50 border border-purple-200 text-purple-800 px-6 py-4 rounded-lg mb-6">
        <div class="flex items-start gap-3">
            <svg class="w-6 h-6 text-purple-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            <div class="flex-1">
                <h3 class="font-bold text-lg mb-2">🎉 فرص تطوعية مكتملة!</h3>
                <p class="mb-3">الفرص التالية وصلت إلى العدد المطلوب من المتطوعين:</p>
                <ul class="space-y-2">
                    <?php foreach ($completedOpportunities as $opp): ?>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span class="font-medium"><?= esc($opp['title']) ?></span>
                            <span class="text-sm text-purple-600">(<?= $opp['volunteers_registered'] ?>/<?= $opp['volunteers_needed'] ?> متطوع)</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="text-purple-800 hover:text-purple-900">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </div>
<?php endif; ?>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
    <!-- Stat Card 1 -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">إجمالي التبرعات</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= number_format($totalDonations) ?><span class="text-lg text-gray-400 font-normal mr-1">د.ل</span></h3>
            </div>
            <div class="p-2 bg-green-50 rounded-lg text-green-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
            </div>
        </div>

    </div>

    <!-- Stat Card 2 -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">المتطوعين النشطين</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= number_format($totalVolunteers) ?></h3>
            </div>
            <div class="p-2 bg-green-50 rounded-lg text-green-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
        </div>

    </div>

    <!-- Stat Card 3 -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">الحملات النشطة</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $activeCampaignsCount ?></h3>
            </div>
            <div class="p-2 bg-orange-50 rounded-lg text-orange-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
        </div>

    </div>


</div>



<!-- Tabs for Recent Items -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="border-b border-gray-100">
        <div class="flex">
            <button onclick="switchTab('campaigns')" id="tab-campaigns" class="flex-1 px-6 py-4 text-sm font-bold text-primary border-b-2 border-primary bg-green-50">
                الحملات الأخيرة
            </button>
            <button onclick="switchTab('stories')" id="tab-stories" class="flex-1 px-6 py-4 text-sm font-bold text-gray-500 border-b-2 border-transparent hover:text-gray-700 hover:bg-gray-50">
                القصص الأخيرة
            </button>
        </div>
    </div>

    <!-- Campaigns Tab Content -->
    <div id="content-campaigns" class="p-6">
        <div class="space-y-4">
            <?php if (empty($activeCampaigns)): ?>
                <div class="text-center py-8 text-gray-500">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    لا توجد حملات حالياً
                </div>
            <?php else: ?>
                <?php foreach ($activeCampaigns as $campaign): ?>
                    <?php $percent = ($campaign['goal_amount'] > 0) ? round(($campaign['current_amount'] / $campaign['goal_amount']) * 100) : 0; ?>
                    <div class="flex items-center gap-4 p-4 rounded-lg border border-gray-100 hover:border-primary hover:bg-green-50/30 transition">
                        <img src="<?= $campaign['image'] ? base_url($campaign['image']) : 'https://via.placeholder.com/100' ?>" alt="<?= esc($campaign['title']) ?>" class="w-20 h-20 rounded-lg object-cover">
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-900 mb-1"><?= esc($campaign['title']) ?></h4>
                            <p class="text-sm text-gray-500 mb-2"><?= esc(substr($campaign['description'], 0, 80)) ?>...</p>
                            <div class="flex items-center gap-4 text-sm">
                                <span class="font-bold text-green-600"><?= number_format($campaign['current_amount']) ?> د.ل</span>
                                <span class="text-gray-400">من <?= number_format($campaign['goal_amount']) ?> د.ل</span>
                                <span class="text-gray-400"><?= $percent ?>%</span>
                            </div>
                        </div>
                        <!-- Actions removed -->
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Stories Tab Content -->
    <div id="content-stories" class="p-6 hidden">
        <div class="space-y-4">
            <?php if (empty($recentStories)): ?>
                <div class="text-center py-8 text-gray-500">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    لا توجد قصص حالياً
                </div>
            <?php else: ?>
                <?php foreach ($recentStories as $story): ?>
                    <div class="flex items-center gap-4 p-4 rounded-lg border border-gray-100 hover:border-primary hover:bg-green-50/30 transition">
                        <img src="<?= $story['image'] ? base_url($story['image']) : 'https://via.placeholder.com/100' ?>" alt="<?= esc($story['title']) ?>" class="w-20 h-20 rounded-lg object-cover">
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-900 mb-1"><?= esc($story['title']) ?></h4>
                            <p class="text-sm text-gray-500 mb-2"><?= esc($story['excerpt'] ?? substr($story['content'], 0, 80)) ?>...</p>
                            <div class="flex items-center gap-4 text-sm">
                                <span class="text-primary font-bold"><?= esc($story['category']) ?></span>
                                <span class="text-gray-400"><?= date('Y-m-d', strtotime($story['created_at'])) ?></span>
                            </div>
                        </div>
                        <!-- Actions removed -->
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="campaignModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeModal()"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-lg text-right overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:mr-4 sm:text-right w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                            إضافة حملة جديدة
                        </h3>
                        <div class="mt-2">
                            <form action="<?= base_url('admin/campaigns/store') ?>" method="POST" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <div class="space-y-4">
                                    <div>
                                        <label for="title" class="block text-sm font-medium text-gray-700">عنوان الحملة</label>
                                        <input type="text" name="title" id="title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 sm:text-sm border p-2" required>
                                    </div>
                                    
                                    <div>
                                        <label for="description" class="block text-sm font-medium text-gray-700">وصف الحملة</label>
                                        <textarea name="description" id="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 sm:text-sm border p-2" required></textarea>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label for="goal_amount" class="block text-sm font-medium text-gray-700">المبلغ المستهدف</label>
                                            <input type="number" name="goal_amount" id="goal_amount" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 sm:text-sm border p-2" required>
                                        </div>
                                        <div>
                                            <label for="end_date" class="block text-sm font-medium text-gray-700">تاريخ الانتهاء</label>
                                            <input type="date" name="end_date" id="end_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 sm:text-sm border p-2">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="image" class="block text-sm font-medium text-gray-700">صورة الحملة</label>
                                        <input type="file" name="image" id="image" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                                    </div>
                                </div>
                                <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:col-start-2 sm:text-sm">
                                        إنشاء الحملة
                                    </button>
                                    <button type="button" onclick="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:col-start-1 sm:text-sm">
                                        إلغاء
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('campaignModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('campaignModal').classList.add('hidden');
    }

    function switchTab(tabName) {
        // Hide all content
        document.getElementById('content-campaigns').classList.add('hidden');
        document.getElementById('content-stories').classList.add('hidden');
        
        // Reset tab styles
        document.getElementById('tab-campaigns').classList.remove('text-primary', 'border-primary', 'bg-green-50');
        document.getElementById('tab-campaigns').classList.add('text-gray-500', 'border-transparent');
        
        document.getElementById('tab-stories').classList.remove('text-primary', 'border-primary', 'bg-green-50');
        document.getElementById('tab-stories').classList.add('text-gray-500', 'border-transparent');
        
        // Show selected content and style tab
        document.getElementById('content-' + tabName).classList.remove('hidden');
        document.getElementById('tab-' + tabName).classList.remove('text-gray-500', 'border-transparent');
        document.getElementById('tab-' + tabName).classList.add('text-primary', 'border-primary', 'bg-green-50');
    }
</script>

<?= $this->endSection() ?>
