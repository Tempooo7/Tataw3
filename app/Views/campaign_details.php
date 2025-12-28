<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<div class="relative h-[400px] overflow-hidden">
    <?php 
    $imageSrc = 'https://via.placeholder.com/1200x600?text=No+Image';
    if (isset($campaign['image']) && !empty($campaign['image'])) {
        if (strpos($campaign['image'], 'http') !== 0) {
            $imageSrc = base_url($campaign['image']);
        } else {
            $imageSrc = $campaign['image'];
        }
    }
    ?>
    <img src="<?= $imageSrc ?>" alt="<?= isset($campaign['title']) ? esc($campaign['title']) : 'Campaign' ?>" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
    
    <div class="absolute bottom-0 right-0 w-full p-8 md:p-12">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-2"><?= isset($campaign['title']) ? esc($campaign['title']) : 'حملة' ?></h1>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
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

    <div class="flex flex-col lg:flex-row gap-12">
        
        <!-- Sidebar (Left Column - Donation Card) -->
        <div class="w-full lg:w-1/3 order-2 lg:order-1 space-y-8">
            <!-- Donation Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 ">
                <h3 class="text-xl font-bold text-gray-900 mb-6 text-center">ادعم هذه القضية</h3>
                
                <!-- Progress -->
                <div class="mb-6">
                    <div class="flex justify-between text-sm font-bold mb-2">
                        <span class="text-gray-700">تم جمع: <?= number_format($campaign['current_amount']) ?> د</span>
                        <span class="text-gray-700">الهدف: <?= number_format($campaign['goal_amount']) ?> د</span>
                    </div>
                    <?php 
                        $rawPercent = ($campaign['current_amount'] / $campaign['goal_amount']) * 100;
                        $percent = number_format(min(100, $rawPercent), 1);
                    ?>
                    <div class="w-full bg-gray-100 rounded-full h-3 mb-2">
                        <div class="bg-primary h-3 rounded-full" style="width: <?= $percent ?>%"></div>
                    </div>
                    <div class="text-center text-sm text-gray-500">تم جمع <?= $percent ?>% من الهدف</div>
                </div>

             
                <a href="<?= base_url('campaigns/donate/' . $campaign['id']) ?>" class="block w-full bg-primary text-white font-bold text-center py-3 rounded-full hover:bg-dark transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    تبرع
                </a>

                <!-- Social Sharing -->
                <div class="mt-8 pt-6 border-t border-gray-100">
                    <p class="text-center text-gray-500 text-sm mb-4">شارك الحملة وكن سبباً في الخير</p>
                    <div class="flex justify-center gap-4">
                        <!-- WhatsApp -->
                        <a href="https://wa.me/?text=<?= urlencode('ساهم في هذه الحملة: ' . $campaign['title'] . ' ' . current_url()) ?>" target="_blank" class="w-10 h-10 rounded-full bg-green-50 text-green-600 flex items-center justify-center hover:bg-green-100 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        </a>
                        <!-- Twitter -->
                        <a href="https://twitter.com/intent/tweet?text=<?= urlencode('ساهم في هذه الحملة: ' . $campaign['title']) ?>&url=<?= urlencode(current_url()) ?>" target="_blank" class="w-10 h-10 rounded-full bg-blue-50 text-blue-400 flex items-center justify-center hover:bg-blue-100 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                        <!-- Facebook -->
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(current_url()) ?>" target="_blank" class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-100 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.791-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content (Right Column - Details) -->
        <div class="w-full lg:w-2/3 order-1 lg:order-2">
            
            <!-- About -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">عن هذه الحملة</h2>
                <p class="text-gray-600 leading-relaxed text-lg mb-6">
                    <?= $campaign['description'] ?>
                </p>
                <p class="text-gray-600 leading-relaxed text-lg">
                    تهدف هذه الحملة إلى تقديم دعم مباشر وفعال للفئات الأكثر احتياجاً، من خلال توفير الاحتياجات الأساسية وتحسين جودة الحياة للمستفيدين. نعمل عبر هذه المبادرة على جمع التبرعات لتتمكن من تنفيذ خطة واضحة تشمل التوزيع العادل، المتابعة المستمرة، وضمان وصول المساعدات إلى مستحقيها بالشكل الصحيح.
                </p>
            </div>

            <!-- Goals -->
            <?php if (!empty($campaign['goals'])): ?>
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">أهداف الحملة</h2>
                <ul class="space-y-3">
                    <?php foreach ($campaign['goals'] as $goal): ?>
                    <li class="flex items-start gap-3">
                        <span class="w-2 h-2 mt-2.5 bg-primary rounded-full"></span>
                        <span class="text-gray-700 text-lg"><?= $goal ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Location -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">موقع تأثيرنا</h2>
                <div class="bg-gray-100 rounded-2xl overflow-hidden mb-4 h-[300px] relative">
                    <!-- Placeholder Map Image -->
                    <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80" class="w-full h-full object-cover opacity-80">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="bg-white/90 px-4 py-2 rounded-lg font-bold text-gray-700 shadow-sm">خريطة توضيحية</span>
                    </div>
                </div>
                <h3 class="font-bold text-lg text-gray-900 mb-2"><?= $campaign['location'] ?? 'طرابلس الكبرى' ?></h3>
            </div>

            <!-- Updates -->
            <?php if (!empty($campaign['updates'])): ?>
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">تحديثات الحملة</h2>
                <?php foreach ($campaign['updates'] as $update): ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6 last:mb-0">
                    <?php 
                    $updateImage = $update['image'];
                    if (strpos($updateImage, 'http') !== 0) {
                        $updateImage = base_url($updateImage);
                    }
                    ?>
                    <img src="<?= $updateImage ?>" class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2"><?= $update['date'] ?> - <?= $update['title'] ?></h3>
                        <p class="text-gray-500 leading-relaxed">
                            <?= $update['content'] ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Comments Section -->
            <div class="mt-12">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">التعليقات (<?= count($comments ?? []) ?>)</h3>

                <!-- Comment Form -->
                <?php if (session()->get('isLoggedIn')): ?>
                    <form action="<?= base_url('comments/store') ?>" method="POST" class="bg-gray-50 p-6 rounded-xl mb-8">
                        <?= csrf_field() ?>
                        <input type="hidden" name="related_id" value="<?= $campaign['id'] ?>">
                        <input type="hidden" name="type" value="campaign">
                        
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700 mb-2">أضف تعليقك</label>
                            <textarea name="content" rows="3" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3" placeholder="اكتب تعليقك هنا..." required></textarea>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-primary text-white font-bold py-2 px-6 rounded-lg hover:bg-dark transition">
                                إرسال
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="bg-gray-50 p-6 rounded-xl mb-8 text-center">
                        <p class="text-gray-600 mb-4">يجب عليك تسجيل الدخول لإضافة تعليق.</p>
                        <a href="<?= base_url('login') ?>" class="text-primary font-bold hover:underline">تسجيل الدخول</a>
                    </div>
                <?php endif; ?>

                <!-- Comments List -->
                <div class="space-y-6">
                    <?php if (empty($comments)): ?>
                        <p class="text-gray-500 text-center py-4">لا توجد تعليقات بعد. كن أول من يعلق!</p>
                    <?php else: ?>
                        <?php foreach ($comments as $comment): ?>
                        <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden flex-shrink-0">
                                    <?php if (!empty($comment['avatar']) && $comment['avatar'] !== 'default-avatar.png'): ?>
                                        <img src="<?= base_url($comment['avatar']) ?>" 
                                             alt="<?= esc($comment['username']) ?>" 
                                             class="w-full h-full object-cover"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                        <svg style="display:none;" class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    <?php else: ?>
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <h4 class="font-bold text-gray-900"><?= esc($comment['username']) ?></h4>
                                            <span class="text-xs text-gray-500"><?= date('Y-m-d h:i A', strtotime($comment['created_at'])) ?></span>
                                        </div>
                                    </div>
                                    <p class="text-gray-600 leading-relaxed">
                                        <?= esc($comment['content']) ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
