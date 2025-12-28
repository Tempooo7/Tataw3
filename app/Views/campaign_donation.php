<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Image -->
<div class="w-full h-[400px] overflow-hidden relative">
    <?php 
    $imageSrc = $campaign['image'];
    if (strpos($imageSrc, 'http') !== 0) {
        $imageSrc = base_url($imageSrc);
    }
    ?>
    <img src="<?= $imageSrc ?>" alt="<?= $campaign['title'] ?>" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/20"></div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 relative z-10 mb-12">
    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- Sidebar (Previous Donations) -->
        <div class="w-full lg:w-1/3 order-2 lg:order-1">
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-xl font-bold mb-6 text-gray-900 border-b pb-4">إيصالات التبرعات السابقة</h3>
                <p class="text-sm text-gray-500 mb-6">الآن سجل تبرعاتك وقم بتنزيل الإيصالات</p>
                
                <div class="space-y-6">
                    <?php if (empty($previousDonations)): ?>
                        <div class="text-center py-8 text-gray-500">
                            <p>لا توجد تبرعات سابقة لهذه الحملة</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($previousDonations as $donation): ?>
                        <!-- Donation Item -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-primary">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <div class="font-bold text-gray-900">تبرع <?= number_format($donation['amount']) ?> د.ل</div>
                                    <div class="text-xs text-gray-500"><?= date('F d, Y', strtotime($donation['created_at'])) ?></div>
                                </div>
                            </div>
                            <button class="text-primary hover:text-dark" title="تحميل الإيصال">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            </button>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <button class="w-full mt-8 border border-primary text-primary font-bold py-3 rounded-full hover:bg-primary hover:text-white transition">
                    عرض جميع الإيصالات
                </button>
            </div>
        </div>

        <!-- Main Content (Donation Form) -->
        <div class="w-full lg:w-2/3 order-1 lg:order-2">
            <div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100">
                
                <?php if (session()->get('error')): ?>
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                        <?= session()->get('error') ?>
                    </div>
                <?php endif; ?>
                
                <h1 class="text-3xl font-bold text-gray-900 mb-2">هدف <?= $campaign['title'] ?></h1>
                <p class="text-gray-500 mb-8">ساعدنا على الوصول إلى هدفنا لتحقيق تأثير أكبر.</p>

                <!-- Progress Bar -->
                <div class="mb-8">
                    <?php $percent = min(100, round(($campaign['current_amount'] / $campaign['goal_amount']) * 100)); ?>
                    <div class="w-full bg-gray-100 rounded-full h-4 mb-2">
                        <div class="bg-primary h-4 rounded-full" style="width: <?= $percent ?>%"></div>
                    </div>
                    <div class="flex justify-between text-sm font-bold">
                        <span class="text-gray-700">تم جمع: <?= number_format($campaign['current_amount']) ?> د</span>
                        <span class="text-gray-700">الهدف: <?= number_format($campaign['goal_amount']) ?> د</span>
                    </div>
                </div>

                <form action="<?= base_url('campaigns/donate') ?>" method="POST" id="donationForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="campaign_id" value="<?= $campaign['id'] ?>">
                    <input type="hidden" name="card_number" id="hidden-card-number">
                    <input type="hidden" name="card_holder" id="hidden-card-holder">
                    <input type="hidden" name="expiry" id="hidden-expiry">
                    <input type="hidden" name="cvv" id="hidden-cvv">
                    <input type="hidden" name="save_card" id="hidden-save-card">
                    
                    <!-- Choose Amount -->
                    <div class="mb-8">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">اختر المبلغ</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                            <button type="button" onclick="setAmount(25)" class="amount-btn border border-gray-200 rounded-xl py-3 text-gray-700 font-bold hover:border-primary hover:text-primary hover:bg-green-50 transition">25 د</button>
                            <button type="button" onclick="setAmount(50)" class="amount-btn border border-gray-200 rounded-xl py-3 text-gray-700 font-bold hover:border-primary hover:text-primary hover:bg-green-50 transition">50 د</button>
                            <button type="button" onclick="setAmount(100)" class="amount-btn border border-gray-200 rounded-xl py-3 text-gray-700 font-bold hover:border-primary hover:text-primary hover:bg-green-50 transition">100 د</button>
                            <button type="button" onclick="setAmount(250)" class="amount-btn border border-gray-200 rounded-xl py-3 text-gray-700 font-bold hover:border-primary hover:text-primary hover:bg-green-50 transition">250 د</button>
                        </div>
                        
                        <h3 class="text-lg font-bold text-gray-900 mb-4">أو أدخل مبلغاً مخصصاً</h3>
                        <input type="number" name="amount" id="amountInput" placeholder="أدخل المبلغ هنا..." min="1" required class="w-full bg-gray-50 border-none rounded-xl py-4 px-6 text-gray-900 focus:ring-2 focus:ring-primary">
                    </div>

                    <button type="button" onclick="showPaymentModal()" class="w-full bg-primary text-white font-bold text-lg py-4 rounded-full hover:bg-dark transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        اتمام عملية التبرع
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div id="paymentModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Background overlay -->
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closePaymentModal()"></div>

    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <!-- Modal panel -->
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-right shadow-xl transition-all sm:my-4 sm:w-full sm:max-w-4xl">
                
                <!-- Header -->
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <h3 class="text-xl font-bold text-gray-900" id="modal-title">إتمام عملية الدفع</h3>
                    <button onclick="closePaymentModal()" class="text-gray-400 hover:text-gray-500 transition rounded-full p-1 hover:bg-gray-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-6 max-h-[80vh] overflow-y-auto">
                    <!-- Steps Indicator -->
                    <div class="flex justify-center mb-6">
                        <div class="flex items-center">
                            <div id="step1-indicator" class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm transition-colors duration-300">1</div>
                            <div class="w-16 h-1 bg-gray-200 mx-2 rounded-full overflow-hidden">
                                <div id="step-progress" class="h-full bg-primary w-0 transition-all duration-300"></div>
                            </div>
                            <div id="step2-indicator" class="w-8 h-8 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold text-sm transition-colors duration-300">2</div>
                        </div>
                    </div>

                    <!-- Step 1: Select Method -->
                    <div id="step1-content" class="transition-all duration-300">
                        <h4 class="text-lg font-bold text-gray-900 mb-4 text-center">اختر طريقة الدفع</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <!-- Credit Card -->
                            <div onclick="selectMethod('card')" id="method-card" class="payment-method-card cursor-pointer border-2 border-gray-100 rounded-xl p-4 hover:border-primary hover:bg-green-50 transition group">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-white group-hover:text-primary transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                    </div>
                                    <div>
                                        <h5 class="font-bold text-gray-900 text-sm">بطاقة ائتمانية</h5>
                                        <p class="text-xs text-gray-500">Visa, Mastercard</p>
                                    </div>
                                </div>
                            </div>

                            <!-- PayPal -->
                            <div onclick="selectMethod('paypal')" id="method-paypal" class="payment-method-card cursor-pointer border-2 border-gray-100 rounded-xl p-4 hover:border-primary hover:bg-green-50 transition group">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-800 flex items-center justify-center group-hover:bg-white group-hover:text-primary transition">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M7.076 21.337l.756-4.828h3.686c4.1 0 5.974-2.065 6.44-5.426.29-2.109-.64-3.56-2.545-4.402.64-.325 1.22-.716 1.652-1.246 1.05-1.286 1.13-3.23.235-4.665-.79-1.27-2.28-1.902-4.57-1.902H6.692c-.6 0-1.12.45-1.208 1.04l-1.95 12.44h-.002l-.58 3.71c-.08.53.33 1.01.87 1.01h2.46c.46 0 .85-.33.91-.78l.06-.34zM16.92 8.78c-.28 2.3-1.66 3.73-4.5 3.73h-1.59l.83-5.28c.02-.15.15-.26.3-.26h1.22c1.78 0 3.16.36 3.74 1.81z"/></svg>
                                    </div>
                                    <div>
                                        <h5 class="font-bold text-gray-900 text-sm">PayPal</h5>
                                        <p class="text-xs text-gray-500">دفع آمن وسريع</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Bank Transfer -->
                            <div onclick="selectMethod('bank')" id="method-bank" class="payment-method-card cursor-pointer border-2 border-gray-100 rounded-xl p-4 hover:border-primary hover:bg-green-50 transition group">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center group-hover:bg-white group-hover:text-primary transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                                    </div>
                                    <div>
                                        <h5 class="font-bold text-gray-900 text-sm">تحويل بنكي</h5>
                                        <p class="text-xs text-gray-500">مباشرة من حسابك</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Sim Credit -->
                            <div onclick="selectMethod('sim')" id="method-sim" class="payment-method-card cursor-pointer border-2 border-gray-100 rounded-xl p-4 hover:border-primary hover:bg-green-50 transition group">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center group-hover:bg-white group-hover:text-primary transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <div>
                                        <h5 class="font-bold text-gray-900 text-sm">رصيد الهاتف</h5>
                                        <p class="text-xs text-gray-500">المدار، ليبيانا</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button onclick="nextStep()" id="next-btn" disabled class="bg-gray-300 text-white px-8 py-2 rounded-full font-bold transition cursor-not-allowed text-sm">
                                التالي
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Payment Details -->
                    <div id="step2-content" class="hidden transition-all duration-300">
                        
                        <!-- Credit Card Form -->
                        <div id="form-card" class="method-content hidden">
                            <div class="flex flex-col lg:flex-row gap-6">
                                <!-- Visual Card (Left Side) -->
                                <div class="w-full lg:w-1/2 flex items-center justify-center bg-gray-50 rounded-xl p-4">
                                    <div class="w-full max-w-sm h-48 bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl shadow-xl p-5 text-white relative overflow-hidden transform transition-transform hover:scale-105 duration-500">
                                        <!-- Card Chip -->
                                        <div class="w-10 h-7 bg-yellow-400/80 rounded mb-4 flex items-center justify-center">
                                            <div class="w-6 h-4 border border-yellow-600/50 rounded-sm"></div>
                                        </div>
                                        
                                        <!-- Card Number -->
                                        <div class="text-xl tracking-widest font-mono mb-4" id="card-display-number">
                                            #### #### #### ####
                                        </div>
                                        
                                        <div class="flex justify-between items-end">
                                            <div>
                                                <div class="text-[10px] text-gray-400 uppercase mb-0.5">Card Holder</div>
                                                <div class="font-bold tracking-wider uppercase text-sm" id="card-display-name">YOUR NAME</div>
                                            </div>
                                            <div class="flex flex-col items-end">
                                                <div class="text-[10px] text-gray-400 uppercase mb-0.5">Expires</div>
                                                <div class="font-bold tracking-wider text-sm" id="card-display-expiry">MM/YY</div>
                                            </div>
                                        </div>

                                        <!-- Visa Logo -->
                                        <div class="absolute top-4 right-4">
                                            <svg class="w-12 h-auto" viewBox="0 0 48 48" fill="none">
                                                <path fill="#fff" d="M32 10A14 14 0 1 0 32 38A14 14 0 1 0 32 10Z" fill-opacity="0.2"/>
                                                <path fill="#fff" d="M16 10A14 14 0 1 0 16 38A14 14 0 1 0 16 10Z" fill-opacity="0.2"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Form (Right Side) -->
                                <div class="w-full lg:w-1/2">
                                    <h4 class="text-lg font-bold text-gray-900 mb-4">بيانات البطاقة</h4>
                                    
                                    <div class="space-y-3">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-1">رقم البطاقة</label>
                                            <div class="relative">
                                                <input type="text" id="card-number-input" maxlength="19" oninput="updateCardNumber(this)" class="w-full bg-gray-50 border-transparent focus:bg-white focus:border-primary focus:ring-0 rounded-lg px-3 py-2 transition text-left dir-ltr text-sm" placeholder="0000 0000 0000 0000">
                                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-1">تاريخ الانتهاء</label>
                                                <input type="text" id="card-expiry-input" maxlength="5" oninput="updateCardExpiry(this)" class="w-full bg-gray-50 border-transparent focus:bg-white focus:border-primary focus:ring-0 rounded-lg px-3 py-2 transition text-center text-sm" placeholder="MM/YY">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-1">CVV</label>
                                                <input type="text" id="card-cvv-input" maxlength="3" class="w-full bg-gray-50 border-transparent focus:bg-white focus:border-primary focus:ring-0 rounded-lg px-3 py-2 transition text-center text-sm" placeholder="123">
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-1">اسم حامل البطاقة</label>
                                            <input type="text" id="card-holder-input" oninput="updateCardName(this)" class="w-full bg-gray-50 border-transparent focus:bg-white focus:border-primary focus:ring-0 rounded-lg px-3 py-2 transition text-sm" placeholder="الاسم كما يظهر على البطاقة">
                                        </div>

                                        <div class="flex items-center gap-2 mt-1">
                                            <input type="checkbox" id="save-card" class="rounded text-primary focus:ring-primary border-gray-300 w-4 h-4">
                                            <label for="save-card" class="text-xs text-gray-500">حفظ البطاقة للمرة القادمة</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PayPal Content -->
                        <div id="form-paypal" class="method-content hidden text-center py-8">
                            <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M7.076 21.337l.756-4.828h3.686c4.1 0 5.974-2.065 6.44-5.426.29-2.109-.64-3.56-2.545-4.402.64-.325 1.22-.716 1.652-1.246 1.05-1.286 1.13-3.23.235-4.665-.79-1.27-2.28-1.902-4.57-1.902H6.692c-.6 0-1.12.45-1.208 1.04l-1.95 12.44h-.002l-.58 3.71c-.08.53.33 1.01.87 1.01h2.46c.46 0 .85-.33.91-.78l.06-.34zM16.92 8.78c-.28 2.3-1.66 3.73-4.5 3.73h-1.59l.83-5.28c.02-.15.15-.26.3-.26h1.22c1.78 0 3.16.36 3.74 1.81z"/></svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 mb-2">الدفع عبر PayPal</h4>
                            <p class="text-gray-500 mb-6">سيتم تحويلك إلى موقع PayPal لإتمام عملية الدفع بشكل آمن.</p>
                        </div>

                        <!-- Bank Transfer Content -->
                        <div id="form-bank" class="method-content hidden text-center py-8">
                            <div class="w-16 h-16 bg-gray-100 text-gray-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 mb-2">تحويل بنكي</h4>
                            <p class="text-gray-500 mb-6">يرجى تحويل المبلغ إلى الحساب التالي وإرفاق صورة الإيصال.</p>
                            <div class="bg-gray-50 p-4 rounded-xl text-right max-w-md mx-auto">
                                <p class="font-bold text-gray-900">مصرف الجمهورية</p>
                                <p class="text-gray-600">رقم الحساب: 123456789000</p>
                                <p class="text-gray-600">اسم المستفيد: جمعية تطوع</p>
                            </div>
                        </div>

                        <!-- Sim Credit Content -->
                        <div id="form-sim" class="method-content hidden text-center py-8">
                            <div class="w-16 h-16 bg-purple-50 text-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 mb-2">رصيد الهاتف</h4>
                            <p class="text-gray-500 mb-6">يرجى إرسال الرصيد إلى الرقم التالي:</p>
                            <div class="bg-gray-50 p-4 rounded-xl text-center max-w-md mx-auto">
                                <p class="text-2xl font-bold text-primary dir-ltr">091 123 4567</p>
                            </div>
                        </div>

                        <div class="flex justify-between items-center mt-6 pt-4 border-t border-gray-100">
                            <button onclick="prevStep()" class="text-gray-500 hover:text-gray-700 font-bold px-4 py-2 text-sm">
                                رجوع
                            </button>
                            <button onclick="submitPayment()" class="bg-primary text-white px-8 py-2 rounded-full font-bold hover:bg-dark transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 text-sm">
                                تأكيد الدفع
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentStep = 1;
let selectedMethod = null;

function setAmount(amount) {
    document.getElementById('amountInput').value = amount;
    
    // Highlight selected button
    document.querySelectorAll('.amount-btn').forEach(btn => {
        btn.classList.remove('border-primary', 'bg-green-50', 'text-primary');
        btn.classList.add('border-gray-200', 'text-gray-700');
    });
    event.target.classList.add('border-primary', 'bg-green-50', 'text-primary');
    event.target.classList.remove('border-gray-200', 'text-gray-700');
}

function showPaymentModal() {
    const amount = document.getElementById('amountInput').value;
    if (!amount || amount <= 0) {
        alert('الرجاء اختيار أو إدخال مبلغ للتبرع');
        return;
    }
    document.getElementById('paymentModal').classList.remove('hidden');
    resetModal();
}

function closePaymentModal() {
    document.getElementById('paymentModal').classList.add('hidden');
}

function resetModal() {
    currentStep = 1;
    selectedMethod = null;
    updateStepUI();
    
    // Reset selection styles
    document.querySelectorAll('.payment-method-card').forEach(card => {
        card.classList.remove('border-primary', 'bg-green-50');
        card.classList.add('border-gray-100');
    });
    
    document.getElementById('next-btn').disabled = true;
    document.getElementById('next-btn').classList.add('bg-gray-300', 'cursor-not-allowed');
    document.getElementById('next-btn').classList.remove('bg-primary', 'hover:bg-dark');
}

function selectMethod(method) {
    selectedMethod = method;
    
    // Update UI
    document.querySelectorAll('.payment-method-card').forEach(card => {
        card.classList.remove('border-primary', 'bg-green-50');
        card.classList.add('border-gray-100');
    });
    
    const selectedCard = document.getElementById('method-' + method);
    selectedCard.classList.remove('border-gray-100');
    selectedCard.classList.add('border-primary', 'bg-green-50');
    
    // Enable Next Button
    const nextBtn = document.getElementById('next-btn');
    nextBtn.disabled = false;
    nextBtn.classList.remove('bg-gray-300', 'cursor-not-allowed');
    nextBtn.classList.add('bg-primary', 'hover:bg-dark');
}

function nextStep() {
    if (currentStep === 1 && selectedMethod) {
        currentStep = 2;
        updateStepUI();
    }
}

function prevStep() {
    if (currentStep === 2) {
        currentStep = 1;
        updateStepUI();
    }
}

function updateStepUI() {
    // Progress Bar
    const progress = document.getElementById('step-progress');
    const step1 = document.getElementById('step1-indicator');
    const step2 = document.getElementById('step2-indicator');
    
    if (currentStep === 1) {
        document.getElementById('step1-content').classList.remove('hidden');
        document.getElementById('step2-content').classList.add('hidden');
        
        progress.style.width = '0%';
        step2.classList.remove('bg-primary', 'text-white');
        step2.classList.add('bg-gray-200', 'text-gray-500');
    } else {
        document.getElementById('step1-content').classList.add('hidden');
        document.getElementById('step2-content').classList.remove('hidden');
        
        progress.style.width = '100%';
        step2.classList.remove('bg-gray-200', 'text-gray-500');
        step2.classList.add('bg-primary', 'text-white');

        // Show correct form based on selection
        document.querySelectorAll('.method-content').forEach(el => el.classList.add('hidden'));
        if (selectedMethod) {
            const contentId = 'form-' + selectedMethod;
            const contentEl = document.getElementById(contentId);
            if (contentEl) {
                contentEl.classList.remove('hidden');
            }
        }
    }
}

// Live Card Updates
function updateCardNumber(input) {
    let value = input.value.replace(/\D/g, '');
    let formattedValue = '';
    for (let i = 0; i < value.length; i++) {
        if (i > 0 && i % 4 === 0) formattedValue += ' ';
        formattedValue += value[i];
    }
    input.value = formattedValue;
    
    const display = document.getElementById('card-display-number');
    display.textContent = formattedValue || '#### #### #### ####';
}

function updateCardName(input) {
    const display = document.getElementById('card-display-name');
    display.textContent = input.value || 'YOUR NAME';
}

function updateCardExpiry(input) {
    let value = input.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
    }
    input.value = value;
    
    const display = document.getElementById('card-display-expiry');
    display.textContent = value || 'MM/YY';
}

function submitPayment() {
    // Copy values from modal to hidden form inputs
    document.getElementById('hidden-card-number').value = document.getElementById('card-number-input').value;
    document.getElementById('hidden-card-holder').value = document.getElementById('card-holder-input').value;
    document.getElementById('hidden-expiry').value = document.getElementById('card-expiry-input').value;
    document.getElementById('hidden-cvv').value = document.getElementById('card-cvv-input').value;
    
    if (document.getElementById('save-card').checked) {
        document.getElementById('hidden-save-card').value = '1';
    } else {
        document.getElementById('hidden-save-card').value = '';
    }

    // Submit the form
    document.getElementById('donationForm').submit();
}
</script>

<?= $this->endSection() ?>
