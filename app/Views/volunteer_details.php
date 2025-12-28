<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<div class="relative h-[400px] overflow-hidden">
    <?php 
    $imageSrc = $opportunity['image'];
    if (strpos($imageSrc, 'http') !== 0) {
        $imageSrc = base_url($imageSrc);
    }
    ?>
    <img src="<?= $imageSrc ?>" alt="<?= $opportunity['title'] ?>" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
    
    <div class="absolute bottom-0 right-0 w-full p-8 md:p-12">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center gap-4 mb-4">
                <span class="bg-white/20 backdrop-blur-sm px-4 py-1.5 rounded-full text-sm font-bold border border-white/30 text-white">
                    <?= $opportunity['type'] ?>
                </span>
                <span class="bg-white/20 backdrop-blur-sm px-4 py-1.5 rounded-full text-sm font-bold border border-white/30 text-white">
                    <?= $opportunity['status'] ?>
                </span>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-2"><?= $opportunity['title'] ?></h1>
            <div class="flex items-center gap-6 text-gray-100 mt-4">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span><?= $opportunity['location'] ?></span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <span><?= $opportunity['org'] ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col lg:flex-row gap-12">
        
        <!-- Sidebar (Left Column - Action Card) -->
        <div class="w-full lg:w-1/3 order-2 lg:order-1 space-y-8">
            <!-- Action Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sticky top-8">
                <h3 class="text-xl font-bold text-gray-900 mb-6 text-center">كن جزءاً من الحدث</h3>
                
                <!-- Progress -->
                <div class="mb-6">
                    <div class="flex justify-between text-sm font-bold mb-2">
                        <span class="text-gray-700">المتطوعين المطلوبين</span>
                        <span class="text-gray-700"><?= $opportunity['volunteers_needed'] ?></span>
                    </div>
                    <?php 
                        $percentage = ($opportunity['volunteers_needed'] > 0) ? min(100, round(($registeredCount / $opportunity['volunteers_needed']) * 100)) : 0;
                    ?>
                    <div class="w-full bg-gray-100 rounded-full h-3 mb-2">
                        <div class="bg-primary h-3 rounded-full" style="width: <?= $percentage ?>%"></div>
                    </div>
                    <div class="text-center text-sm text-gray-500">تم تسجيل <?= $registeredCount ?> متطوع حتى الآن</div>
                </div>

                <?php if ($opportunity['status'] === 'متاح'): ?>
                    <button onclick="openJoinModal(<?= $opportunity['id'] ?>, '<?= esc($opportunity['title']) ?>')" class="block w-full bg-primary text-white font-bold text-center py-3 rounded-full hover:bg-dark transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5 mb-6">
                        شارك الآن
                    </button>
                <?php else: ?>
                    <button disabled class="block w-full bg-gray-100 text-gray-400 font-bold text-center py-3 rounded-full cursor-not-allowed mb-6">
                        مكتمل
                    </button>
                <?php endif; ?>

                <div class="border-t border-gray-100 pt-6">
                    <h4 class="font-bold text-gray-900 mb-4 text-center">شارك الفرصة</h4>
                    <div class="flex gap-3 justify-center">
                        <button class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100 transition flex items-center justify-center">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                        </button>
                        <button class="w-10 h-10 rounded-full bg-blue-50 text-blue-800 hover:bg-blue-100 transition flex items-center justify-center">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                        </button>
                        <button class="w-10 h-10 rounded-full bg-green-50 text-green-600 hover:bg-green-100 transition flex items-center justify-center">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.463 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content (Right Column - Details) -->
        <div class="w-full lg:w-2/3 order-1 lg:order-2">
            
            <!-- About -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">حول الفرصة التطوعية</h2>
                <div class="prose prose-lg max-w-none text-gray-600 leading-relaxed">
                    <p><?= $opportunity['description'] ?></p>
                    <p class="mt-4">
                        انضم إلينا في هذه المبادرة الرائعة وكن جزءاً من التغيير الإيجابي في مجتمعنا. نحن نبحث عن متطوعين متحمسين وملتزمين للمساعدة في إنجاح هذه الفعالية.
                    </p>
                </div>
            </div>

            <!-- Responsibilities -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">المسؤوليات والمهام</h2>
                <ul class="space-y-3">
                    <li class="flex items-start gap-3">
                        <span class="w-2 h-2 mt-2.5 bg-primary rounded-full"></span>
                        <span class="text-gray-700 text-lg">الالتزام بمواعيد الحضور والانصراف</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-2 h-2 mt-2.5 bg-primary rounded-full"></span>
                        <span class="text-gray-700 text-lg">التعاون مع فريق العمل والمنظمين</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-2 h-2 mt-2.5 bg-primary rounded-full"></span>
                        <span class="text-gray-700 text-lg">اتباع تعليمات السلامة والأمان</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-2 h-2 mt-2.5 bg-primary rounded-full"></span>
                        <span class="text-gray-700 text-lg">المشاركة الفعالة في الأنشطة الموكلة</span>
                    </li>
                </ul>
            </div>

            <!-- Location -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">الموقع</h2>
                <div class="bg-gray-100 rounded-2xl overflow-hidden mb-4 h-[300px] relative">
                    <!-- Placeholder Map Image -->
                    <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80" class="w-full h-full object-cover opacity-80">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="bg-white/90 px-4 py-2 rounded-lg font-bold text-gray-700 shadow-sm">خريطة توضيحية</span>
                    </div>
                </div>
                <h3 class="font-bold text-lg text-gray-900 mb-2"><?= $opportunity['location'] ?></h3>
                <p class="text-gray-500 text-sm">
                    يرجى التواجد في الموقع قبل موعد بدء الفعالية بـ 15 دقيقة. سيتم تزويدك بالتفاصيل الدقيقة للموقع بعد تأكيد انضمامك.
                </p>
            </div>

            <!-- Reviews Section -->
            <div class="mt-12">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">التقييمات والآراء (<?= count($reviews ?? []) ?>)</h3>

                <!-- Review Form -->
                <?php if (session()->get('isLoggedIn')): ?>
                    <form action="<?= base_url('comments/store') ?>" method="POST" class="bg-gray-50 p-6 rounded-xl mb-8">
                        <?= csrf_field() ?>
                        <input type="hidden" name="related_id" value="<?= $opportunity['id'] ?>">
                        <input type="hidden" name="type" value="volunteer">
                        
                        <!-- Rating removed as per request -->
                        <input type="hidden" name="rating" value="5"> <!-- Default to 5 since we removed selection -->

                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700 mb-2">شاركنا تجربتك</label>
                            <textarea name="content" rows="3" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3" placeholder="اكتب رأيك هنا..." required></textarea>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-primary text-white font-bold py-2 px-6 rounded-lg hover:bg-dark transition">
                                إرسال التقييم
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="bg-gray-50 p-6 rounded-xl mb-8 text-center">
                        <p class="text-gray-600 mb-4">يجب عليك تسجيل الدخول لإضافة تقييم.</p>
                        <a href="<?= base_url('login') ?>" class="text-primary font-bold hover:underline">تسجيل الدخول</a>
                    </div>
                <?php endif; ?>

                <!-- Reviews List -->
                <div class="space-y-6">
                    <?php if (empty($reviews)): ?>
                        <p class="text-gray-500 text-center py-4">لا توجد تقييمات بعد. كن أول من يقيم!</p>
                    <?php else: ?>
                        <?php foreach ($reviews as $review): ?>
                        <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden flex-shrink-0">
                                    <?php if ($review['avatar']): ?>
                                        <?php if (strpos($review['avatar'], 'http') === 0): ?>
                                            <img src="<?= $review['avatar'] ?>" alt="<?= esc($review['username']) ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <img src="<?= base_url($review['avatar']) ?>" alt="<?= esc($review['username']) ?>" class="w-full h-full object-cover">
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($review['username']) ?>&background=random" alt="<?= esc($review['username']) ?>" class="w-full h-full object-cover">
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <h4 class="font-bold text-gray-900"><?= esc($review['username']) ?></h4>
                                            <div class="flex items-center gap-1 mt-1">
                                            <!-- Stars removed -->
                                            </div>
                                        </div>
                                        <span class="text-xs text-gray-500"><?= date('Y-m-d', strtotime($review['created_at'])) ?></span>
                                    </div>
                                    <p class="text-gray-600 leading-relaxed mt-2">
                                        <?= esc($review['content']) ?>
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
