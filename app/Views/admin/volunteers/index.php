<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('title') ?>إدارة المتطوعين<?= $this->endSection() ?>

<?= $this->section('sidebar') ?>
    <a href="<?= base_url('/dashboard/admin') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-primary/10 hover:text-primary transition">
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
    <a href="<?= base_url('/admin/volunteers') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/10 text-primary font-bold">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        المتطوعين (أفراد)
    </a>
    <a href="<?= base_url('/admin/opportunities') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-primary/10 hover:text-primary transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
        فرص التطوع
    </a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">إدارة المتطوعين</h1>
        <p class="text-gray-500 mt-1">عرض وإدارة جميع المتطوعين المسجلين في المنصة</p>
    </div>
    <div class="flex gap-3">
        <a href="<?= base_url('/admin/volunteers/export') ?>" class="bg-purple-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-purple-700 transition flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            تصدير القائمة
        </a>

    </div>
</div>

<?php if (session()->has('success')): ?>
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
        <span><?= session('success') ?></span>
        <button onclick="this.parentElement.remove()" class="text-green-800 hover:text-green-900">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
<?php endif; ?>

<?php if (session()->has('error')): ?>
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
        <span><?= session('error') ?></span>
        <button onclick="this.parentElement.remove()" class="text-red-800 hover:text-red-900">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
<?php endif; ?>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 text-right text-sm font-bold text-gray-500">المتطوع</th>
                    <th class="px-6 py-4 text-right text-sm font-bold text-gray-500">الفرصة التطوعية</th>
                    <th class="px-6 py-4 text-right text-sm font-bold text-gray-500">الحالة</th>
                    <th class="px-6 py-4 text-right text-sm font-bold text-gray-500">تاريخ التسجيل</th>
                    <th class="px-6 py-4 text-right text-sm font-bold text-gray-500">شهادة الميلاد</th>
                    <th class="px-6 py-4 text-right text-sm font-bold text-gray-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($volunteers)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            لا يوجد طلبات تطوع حالياً
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($volunteers as $volunteer): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 font-bold text-lg">
                                        <?= strtoupper(substr($volunteer['username'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900"><?= esc($volunteer['full_name']) ?></div>
                                        <div class="text-xs text-gray-500">@<?= esc($volunteer['username']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-900"><?= esc($volunteer['campaign_title']) ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <?php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'approved' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                    'completed' => 'bg-blue-100 text-blue-800'
                                ];
                                $statusLabels = [
                                    'pending' => 'قيد الانتظار',
                                    'approved' => 'مقبول',
                                    'rejected' => 'مرفوض',
                                    'completed' => 'مكتمل'
                                ];
                                $status = $volunteer['status'];
                                ?>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $statusColors[$status] ?? 'bg-gray-100 text-gray-800' ?>">
                                    <?= $statusLabels[$status] ?? $status ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-500"><?= date('Y/m/d', strtotime($volunteer['created_at'])) ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <?php if (!empty($volunteer['birth_certificate'])): ?>
                                    <a href="<?= base_url($volunteer['birth_certificate']) ?>" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm font-bold flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        عرض الملف
                                    </a>
                                <?php else: ?>
                                    <span class="text-gray-400 text-sm">غير مرفق</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="<?= base_url('/admin/volunteers/edit/' . $volunteer['id']) ?>" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="تعديل">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form action="<?= base_url('/admin/volunteers/delete/' . $volunteer['id']) ?>" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الطلب؟');" class="inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="حذف">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if (!empty($volunteers)): ?>
    <div class="px-6 py-4 border-t border-gray-100">
        <?= $pager->links() ?>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
