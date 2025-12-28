<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('title') ?><?= $action === 'create' ? 'إضافة قصة جديدة' : 'تعديل القصة' ?><?= $this->endSection() ?>

<?= $this->section('sidebar') ?>
    <a href="<?= base_url('/dashboard/admin') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
        نظرة عامة
    </a>
    <a href="<?= base_url('/admin/campaigns') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
        الحملات
    </a>
    <a href="<?= base_url('/admin/stories') ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/10 text-primary font-bold">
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
    <h1 class="text-2xl font-bold text-gray-900"><?= $action === 'create' ? 'إضافة قصة جديدة' : 'تعديل القصة' ?></h1>
    <p class="text-gray-500 mt-1">املأ النموذج أدناه لمشاركة قصة نجاح ملهمة</p>
</div>

<?php if (session()->has('errors')): ?>
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
        <p class="font-bold mb-2">يرجى تصحيح الأخطاء التالية:</p>
        <ul class="list-disc list-inside space-y-1">
            <?php foreach (session('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= $action === 'create' ? base_url('/admin/stories/store') : base_url('/admin/stories/update/' . $story['id']) ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
    <?= csrf_field() ?>
    
    <div class="space-y-6">
        <!-- Title -->
        <div>
            <label for="title" class="block text-sm font-bold text-gray-700 mb-2">عنوان القصة *</label>
            <input type="text" name="title" id="title" value="<?= old('title', $story['title'] ?? '') ?>" 
                   class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary" 
                   required>
        </div>

        <!-- Category -->
        <div>
            <label for="category" class="block text-sm font-bold text-gray-700 mb-2">التصنيف *</label>
            <select name="category" id="category" 
                    class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary" 
                    required>
                <option value="">اختر التصنيف</option>
                <?php 
                    $categories = ['إغاثة', 'صحة', 'تعليم', 'تنمية', 'إسكان', 'موسمي', 'أخرى'];
                    $selectedCategory = old('category', $story['category'] ?? '');
                ?>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat ?>" <?= $selectedCategory === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Excerpt -->
        <div>
            <label for="excerpt" class="block text-sm font-bold text-gray-700 mb-2">المقتطف (اختياري)</label>
            <textarea name="excerpt" id="excerpt" rows="2" 
                      class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary" 
                      placeholder="ملخص قصير للقصة"><?= old('excerpt', $story['excerpt'] ?? '') ?></textarea>
            <p class="text-xs text-gray-500 mt-1">نص قصير يظهر في قائمة القصص</p>
        </div>

        <!-- Content -->
        <div>
            <label for="content" class="block text-sm font-bold text-gray-700 mb-2">المحتوى *</label>
            <textarea name="content" id="content" rows="15" 
                      class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary" 
                      required><?= old('content', $story['content'] ?? '') ?></textarea>
        </div>

        <!-- Image Upload -->
        <div>
            <label for="image" class="block text-sm font-bold text-gray-700 mb-2">صورة القصة</label>
            <?php if ($action === 'edit' && !empty($story['image'])): ?>
                <div class="mb-3">
                    <img src="<?= base_url($story['image']) ?>" alt="Current image" class="w-48 h-32 object-cover rounded-lg">
                    <p class="text-sm text-gray-500 mt-1">الصورة الحالية</p>
                </div>
            <?php endif; ?>
            <input type="file" name="image" id="image" accept="image/jpeg,image/jpg,image/png" 
                   class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
            <p class="text-xs text-gray-500 mt-1">JPG أو PNG، الحد الأقصى 2 ميجابايت</p>
        </div>

        <!-- Publishing Options -->
        <div class="border-t border-gray-100 pt-6">
            <h3 class="text-sm font-bold text-gray-700 mb-4">خيارات النشر</h3>
            
            <?php 
                $isPublished = isset($story['published_at']) && !empty($story['published_at']);
                $publishedDate = $isPublished ? date('Y-m-d\TH:i', strtotime($story['published_at'])) : '';
            ?>

            <div class="space-y-3">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="radio" name="publish" value="draft" 
                           <?= (!$isPublished || old('publish') === 'draft') ? 'checked' : '' ?> 
                           class="w-4 h-4 text-primary focus:ring-primary">
                    <div>
                        <div class="font-medium text-gray-900">حفظ كمسودة</div>
                        <div class="text-sm text-gray-500">لن تكون القصة مرئية للزوار</div>
                    </div>
                </label>

                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="radio" name="publish" value="now" 
                           <?= ($isPublished && old('publish') !== 'draft') ? 'checked' : '' ?> 
                           class="w-4 h-4 text-primary focus:ring-primary">
                    <div>
                        <div class="font-medium text-gray-900">نشر الآن</div>
                        <div class="text-sm text-gray-500">ستكون القصة مرئية للجميع فوراً</div>
                    </div>
                </label>

                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="radio" name="publish" value="scheduled" 
                           class="w-4 h-4 text-primary focus:ring-primary">
                    <div class="flex-1">
                        <div class="font-medium text-gray-900">جدولة النشر</div>
                        <input type="datetime-local" name="published_at" id="published_at" 
                               value="<?= old('published_at', $publishedDate) ?>" 
                               class="mt-2 w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                    </div>
                </label>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex items-center gap-4 mt-8 pt-6 border-t border-gray-100">
        <button type="submit" class="bg-primary text-white px-8 py-3 rounded-lg font-bold hover:bg-green-700 transition">
            <?= $action === 'create' ? 'إنشاء القصة' : 'حفظ التغييرات' ?>
        </button>
        <a href="<?= base_url('/admin/stories') ?>" class="bg-gray-100 text-gray-700 px-8 py-3 rounded-lg font-bold hover:bg-gray-200 transition">
            إلغاء
        </a>
    </div>
</form>

<?= $this->endSection() ?>
