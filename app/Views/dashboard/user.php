<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('title') ?>لوحة التحكم<?= $this->endSection() ?>

<?= $this->section('sidebar') ?>
    <a href="<?= base_url('dashboard/user') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/10 text-primary font-bold">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
        نظرة عامة
    </a>
    <a href="<?= base_url('dashboard/my-donations') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        تبرعاتي
    </a>
    <a href="<?= base_url('dashboard/settings') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        الإعدادات
    </a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Profile Picture Upload Section -->
<div class="mb-8 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
    <div class="flex items-center gap-6">
        <div class="relative">
            <img src="<?= isset($user['avatar']) && $user['avatar'] ? base_url($user['avatar']) : 'https://ui-avatars.com/api/?name=' . urlencode($user['full_name']) . '&size=128&background=366E53&color=fff' ?>" 
                 alt="Profile" 
                 class="w-24 h-24 rounded-full object-cover border-4 border-primary">
            <label for="avatar-upload" class="absolute bottom-0 right-0 bg-primary text-white p-2 rounded-full cursor-pointer hover:bg-dark transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </label>
            <form action="<?= base_url('dashboard/upload-avatar') ?>" method="POST" enctype="multipart/form-data" id="avatar-form" class="hidden">
                <?= csrf_field() ?>
                <input type="file" name="avatar" id="avatar-upload" accept="image/*" onchange="document.getElementById('avatar-form').submit()">
            </form>
        </div>
        <div>
            <h2 class="text-2xl font-bold text-gray-900"><?= esc($user['full_name']) ?></h2>
            <p class="text-gray-500"><?= esc($user['email']) ?></p>
            <?php if (session()->get('success')): ?>
                <p class="text-green-600 text-sm mt-2"><?= session()->get('success') ?></p>
            <?php endif; ?>
            <?php if (session()->get('error')): ?>
                <p class="text-red-600 text-sm mt-2"><?= session()->get('error') ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-gray-500 text-sm font-medium">إجمالي التبرعات</h3>
            <div class="p-2 bg-green-50 rounded-lg text-green-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
        <div class="flex items-baseline gap-2">
            <span class="text-3xl font-bold text-gray-900"><?= number_format($totalDonations) ?></span>
            <span class="text-sm text-gray-500">دينار</span>
        </div>
       
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-gray-500 text-sm font-medium">فرص تطوعية شاركت بها</h3>
            <div class="p-2 bg-blue-50 rounded-lg text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
        <div class="flex items-baseline gap-2">
            <span class="text-3xl font-bold text-gray-900"><?= $volunteerCount ?></span>
            <span class="text-sm text-gray-500">فرصة</span>
        </div>
    </div>


</div>

<!-- Recent Activity & Recommendations -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    
    <!-- Activity -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-bold text-gray-900">آخر النشاطات</h3>
            <a href="#" class="text-sm text-primary hover:underline">عرض الكل</a>
        </div>
        <div class="divide-y divide-gray-100">
            <?php if (empty($recentDonations)): ?>
                <div class="p-4 text-center text-gray-500">
                    لا توجد تبرعات بعد
                </div>
            <?php else: ?>
                <?php foreach ($recentDonations as $donation): ?>
                    <div class="p-4 flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-bold text-gray-900">تبرع لحملة "<?= esc($donation['campaign_title'] ?? 'غير محدد') ?>"</p>
                            <p class="text-xs text-gray-500"><?= date('Y-m-d', strtotime($donation['created_at'])) ?></p>
                        </div>
                        <span class="text-sm font-bold text-gray-900"><?= number_format($donation['amount']) ?> د.ل</span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Donation Analytics Chart -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="font-bold text-gray-900">تحليل التبرعات</h3>
        </div>
        <div class="p-6">
            <canvas id="donationsChart" height="200"></canvas>
        </div>
    </div>


</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('donationsChart').getContext('2d');
    
    <?php
    $labels = [];
    $data = [];
    $colors = ['#10B981', '#3B82F6', '#8B5CF6', '#F59E0B', '#EF4444'];
    
    if (isset($donationsByCategory) && !empty($donationsByCategory)) {
        foreach ($donationsByCategory as $item) {
            $labels[] = $item['category'];
            $data[] = $item['total'];
        }
    }
    ?>

    const chartData = {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'التبرعات حسب الفئة',
            data: <?= json_encode($data) ?>,
            backgroundColor: <?= json_encode(array_slice($colors, 0, count($labels))) ?>,
            hoverOffset: 4
        }]
    };

    new Chart(ctx, {
        type: 'doughnut',
        data: chartData,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: {
                            family: 'Cairo'
                        }
                    }
                }
            }
        }
    });
</script>
<?= $this->endSection() ?>
