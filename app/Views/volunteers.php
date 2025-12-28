<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<div class="relative bg-[#366E53] h-[300px] overflow-hidden">
    <!-- Background Image Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="<?= base_url('Images/volunteer.svg') ?>" alt="Campaigns Background" class="w-full h-full object-cover opacity-20">
    </div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col justify-center items-start text-white">
        <h1 class="text-4xl font-bold mb-4">فرص التطوّع المتاحة الآن</h1>
        <p class="text-xl text-gray-100 max-w-2xl">
            شارك معنا في الفعاليات الإنسانية وساهم في صناعة أثر حقيقي.
        </p>
    </div>
</div>


<!-- Search Bar -->
<div class="bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative max-w-2xl mx-auto">
            <input type="text" placeholder="ابحث عن فرص تطوع..." class="w-full px-6 py-4 rounded-full shadow-sm border-none focus:ring-2 focus:ring-primary text-gray-700 text-right pr-12">
            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
    
    <?php if (session()->has('success')): ?>
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
            <span><?= session('success') ?></span>
            <button onclick="this.parentElement.remove()" class="text-green-800 hover:text-green-900">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    <?php endif; ?>

    <div class="flex flex-col lg:flex-row gap-8">
        
       <!-- Sidebar Filters -->
        <div class="w-full lg:w-1/4 space-y-8">
            <form action="<?= base_url('volunteers') ?>" method="get" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="text-xl font-bold mb-6 text-gray-800">تصفية النتائج</h3>
                
                <!-- Category Filter -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">التصنيف</label>
                    <select name="category" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-2.5 bg-gray-50">
                        <option value="">الكل</option>
                        <option value="تنظيم" <?= isset($_GET['category']) && $_GET['category'] == 'تنظيم' ? 'selected' : '' ?>>تنظيم</option>
                        <option value="صحة" <?= isset($_GET['category']) && $_GET['category'] == 'صحة' ? 'selected' : '' ?>>صحة</option>
                        <option value="تعليم" <?= isset($_GET['category']) && $_GET['category'] == 'تعليم' ? 'selected' : '' ?>>تعليم</option>
                        <option value="بيئة" <?= isset($_GET['category']) && $_GET['category'] == 'بيئة' ? 'selected' : '' ?>>بيئة</option>
                    </select>
                </div>

                <!-- City Filter -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">المدينة</label>
                    <select name="city" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-2.5 bg-gray-50">
                        <option value="">الكل</option>
                        <option value="طرابلس" <?= isset($_GET['city']) && $_GET['city'] == 'طرابلس' ? 'selected' : '' ?>>طرابلس</option>
                        <option value="بنغازي" <?= isset($_GET['city']) && $_GET['city'] == 'بنغازي' ? 'selected' : '' ?>>بنغازي</option>
                        <option value="مصراتة" <?= isset($_GET['city']) && $_GET['city'] == 'مصراتة' ? 'selected' : '' ?>>مصراتة</option>
                        <option value="سبها" <?= isset($_GET['city']) && $_GET['city'] == 'سبها' ? 'selected' : '' ?>>سبها</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-primary text-white font-bold py-2 px-4 rounded-lg hover:bg-dark transition">
                    تطبيق
                </button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="w-full lg:w-3/4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php if (empty($opportunities)): ?>
                    <div class="col-span-1 md:col-span-2 text-center py-12">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">لا توجد فرص تطوعية حالياً</h3>
                        <p class="text-gray-500">نعمل على إضافة فرص جديدة قريباً. يرجى التحقق لاحقاً.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($opportunities as $opp): ?>
                    <!-- Opportunity Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition duration-300 flex flex-col">
                        <div class="relative h-48">
                            <a href="<?= base_url('/volunteers/' . $opp['id']) ?>" class="block h-full">
                                <?php 
                                $imageSrc = $opp['image'];
                                if (strpos($imageSrc, 'http') !== 0) {
                                    $imageSrc = base_url($imageSrc);
                                }
                                ?>
                                <img src="<?= $imageSrc ?>" alt="<?= $opp['title'] ?>" class="w-full h-full object-cover">
                                <span class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-gray-700">
                                    <?= $opp['status'] ?>
                                </span>
                            </a>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="text-xs text-gray-500 mb-1"><?= $opp['org'] ?></div>
                            <a href="<?= base_url('/volunteers/' . $opp['id']) ?>" class="hover:text-primary transition">
                                <h3 class="text-lg font-bold text-gray-900 mb-2"><?= $opp['title'] ?></h3>
                            </a>
                            <p class="text-gray-500 text-sm mb-4 line-clamp-2 flex-1">
                                <?= $opp['description'] ?>
                            </p>
                            
                            <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <span>عدد المتطوعين المطلوب: <?= $opp['volunteers_needed'] ?></span>
                            </div>

                            <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-50">
                                <a href="<?= base_url('/volunteers/' . $opp['id']) ?>" class="text-sm font-bold text-gray-600 hover:text-primary transition">
                                    تفاصيل
                                </a>
                                <?php if ($opp['status'] === 'متاح'): ?>
                                    <button onclick="openJoinModal(<?= $opp['id'] ?>, '<?= esc($opp['title']) ?>')" class="px-6 py-2 rounded-full border border-primary text-primary hover:bg-primary hover:text-white transition text-sm font-bold">
                                        شارك الآن
                                    </button>
                                <?php else: ?>
                                    <button disabled class="px-6 py-2 rounded-full border border-gray-300 text-gray-400 cursor-not-allowed text-sm font-bold">
                                        مكتمل
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if (!empty($opportunities)): ?>
            <div class="mt-12">
                <?= $pager->links('default', 'tailwind_full') ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Join Modal -->
<div id="joinModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeJoinModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-right overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:mr-4 sm:text-right w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-2" id="modal-title">
                            تأكيد الانضمام
                        </h3>
                        <p class="text-sm text-gray-500 mb-4">
                            هل أنت متأكد من رغبتك في الانضمام إلى <span id="modal-opp-title" class="font-bold text-gray-900"></span>؟
                        </p>
                        <form id="joinForm" method="POST" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">شهادة الميلاد (اختياري)</label>
                                <input type="file" name="birth_certificate" accept=".pdf,.jpg,.jpeg,.png" class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-primary/10 file:text-primary
                                    hover:file:bg-primary/20
                                "/>
                                <p class="mt-1 text-xs text-gray-500">PDF, JPG, PNG (Max 5MB)</p>
                            </div>

                            <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                                <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:col-start-2 sm:text-sm">
                                    تأكيد الانضمام
                                </button>
                                <button type="button" onclick="closeJoinModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:col-start-1 sm:text-sm">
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

<script>
    function openJoinModal(id, title) {
        document.getElementById('modal-opp-title').textContent = title;
        document.getElementById('joinForm').action = '<?= base_url('/volunteers/join/') ?>' + id;
        document.getElementById('joinModal').classList.remove('hidden');
    }

    function closeJoinModal() {
        document.getElementById('joinModal').classList.add('hidden');
    }
</script>

<?= $this->endSection() ?>
