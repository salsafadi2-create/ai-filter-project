<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> AI Filter</title>
    <link rel="icon"
        href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2280%22>🪄</text></svg>">
    <!--- link bootstrap ----->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- font aweysome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- custem css file link -->
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
</head>

<body>
    <header class="header">
        <a href="#" class="icons">
            <div> <i class="fas fa-wand-magic-sparkles"></i>
            </div>
        </a>
        <nav class="navbar">
            <a href="#home">Home</a>
            <a href="#features">Filter features</a>
            <a href="#demo">Try AI</a>
            <a href="#pricing">Packages</a>
            <a href="#contact">Contact</a>
        </nav>
        <div class="icons">
            <a href="#pricing" class="fas fa-shopping-cart" title="فحص الباقات"></a>

            <a href="{{ url('/login') }}" class="fas fa-right-to-bracket" title="تسجيل الدخول">
            </a>

            <div class="fas fa-bars" id="menu-btn" title="القائمة"></div>
        </div>



        </div>
    </header>
    <div id="container">
        <div id="home" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active bg-dark"></button>
                <button type="button" data-bs-target="#demo" data-bs-slide-to="1" class=" bg-dark"></button>
                <button type="button" data-bs-target="#demo" data-bs-slide-to="2" class=" bg-dark"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('images/4.jpg') }}" alt="Chicago" class="d-block" style="width:95%">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/5.jpg') }}" alt="Chicago" class="d-block" style="width:95%">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/6.jpg') }}" alt="Chicago" class="d-block" style="width:95%">
                </div>
            </div>

            <button class="carousel-control-prev " type="button" data-bs-target="#demo" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next " type="button" data-bs-target="#demo" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
        <div class="action-container">
            <a href="#demo" class="main-btn">
                <i class="fas fa-bolt"></i> ابدأ الفلترة الآن
            </a>
            <p class="sub-text"> بضغطة واحدة.. اكشف بصمة الـ AI في أي نص تعليمي </p>
        </div>
        <section class="features" id="features">
            <h1 class="heading"> مميزات <span>الفلترة الذكية</span> </h1>

            <div class="box-container">
                <div class="box">
                    <i class="fas fa-bolt"></i>
                    <h3>معالجة فورية</h3>
                    <p>يتم فحص وتصفية البيانات في أجزاء من الثانية بفضل تقنياتنا المتطورة.</p>
                </div>

                <div class="box">
                    <i class="fas fa-shield-virus"></i>
                    <h3>أمان فائق</h3>
                    <p>نضمن حماية خصوصية بياناتك وتشفيرها بالكامل أثناء عملية الفلترة.</p>
                </div>

                <div class="box">
                    <i class="fas fa-brain"></i>
                    <h3>دقة ذكية</h3>
                    <p>خوارزمياتنا تتعلم باستمرار لتقليل الأخطاء وزيادة دقة النتائج بنسبة 99%.</p>
                </div>

                <div class="box">
                    <i class="fas fa-file-signature"></i>
                    <h3>تقارير تفصيلية</h3>
                    <p>لا نكتفي بالنسبة المئوية، بل نقدم تقريراً يوضح الأجزاء المشبوهة وأنماط الكتابة الآلية في النص.
                    </p>
                </div>
            </div>
        </section>
        <section class="analysis" id="demo">
            <h1 class="heading"> محرك <span>التحليل الذكي</span> </h1>

            <div class="analysis-container">
                <div class="input-area">
                    <h3>ضع نص إجابة الطالب هنا </h3>
                    <textarea placeholder="أصق النص الذي تريد فحصه هنا... (بحد أدنى 50 كلمة)"></textarea>

                    <div class="upload-options">
                        <!-- <span>أو ارفع ملف:</span> -->
                        <label for="file-upload" class="upload-btn"><i class="fas fa-file-upload"></i> او ارفع
                            ملف</label>

                        <input type="file" id="file-upload" hidden>
                        <label for="file-upload" class="upload-btn"><i class="fas fa-file-upload"></i> اختر
                            ملف</label>
                    </div>

                    <button class="check-btn">ابدأ عملية الكشف <i class="fas fa-search-nodes"></i></button>
                </div>
            </div>
        </section>
        <section class="results-section" id="results">
            <div class="result-card">
                <div class="score-container">
                    <div class="circular-progress">
                        <span class="progress-value">0%</span>
                    </div>
                    <h3>احتمالية وجود ذكاء اصطناعي</h3>
                </div>

                <div class="analysis-details">
                    <div class="detail-item">
                        <i class="fas fa-check-circle"></i>
                        <span>مصداقية النص:</span>
                        <strong id="status">قيد التحليل...</strong>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-quote-right"></i>
                        <span>الجمل المشبوهة:</span>
                        <strong id="flagged-count">0</strong>
                    </div>
                    <p class="advice-note">الملاحظة: النص يظهر أنماطاً متكررة تشبه خوارزميات GPT-4.</p>
                </div>
            </div>
        </section>
        <section class="detailed-analysis">
            <div class="analysis-result-card">
                <h3 class="result-title">:تحليل أسطر الإجابة</h3>

                <div class="highlighted-text-box">
                    <span class="ai-mid">هنا يوجد شك بسيط في صياغة الكلمات.</span>
                    <span class="human-text">بينما هذه الجملة تظهر بصمة لغوية طبيعية للطالب.</span>
                    <span class="ai-high">هذه الجملة تبدو مولدة بواسطة ذكاء اصطناعي تماماً.</span>
                </div>

                <div class="result-stats">
                    <div class="stat-item">
                        <i class="fas fa-file-alt"></i>
                        <span>كلمة 250</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-bullseye"></i>
                        <span>دقة 98%</span>
                    </div>
                </div>
            </div>
        </section>
        <section class="pricing" id="pricing">
            <h1 class="heading"> باقات <span>الاشتراك</span> </h1>

            <div class="box-container">
                <div class="box">
                    <h3>الأساسية</h3>
                    <div class="price"><span>$</span>0<span>/شهر</span></div>
                    <ul>
                        <li><i class="fas fa-check"></i> 5 عمليات فحص يومياً</li>
                        <li><i class="fas fa-check"></i> حد أقصى 500 كلمة</li>
                        <li><i class="fas fa-times"></i> تقارير PDF</li>
                        <li><i class="fas fa-times"></i> دعم فني أولوية</li>
                    </ul>
                    <a href="#demo" class="btn-plan">ابدأ الآن</a>
                </div>

                <div class="box active">
                    <div class="label">الأكثر شيوعاً</div>
                    <h3>الاحترافية</h3>
                    <div class="price"><span>$</span>15<span>/شهر</span></div>
                    <ul>
                        <li><i class="fas fa-check"></i> فحص غير محدود</li>
                        <li><i class="fas fa-check"></i> حد أقصى 5000 كلمة</li>
                        <li><i class="fas fa-check"></i> تقارير PDF مفصلة</li>
                        <li><i class="fas fa-check"></i> دعم فني 24/7</li>
                    </ul>
                    <a href="#" class="btn-plan">اشترك الآن</a>
                </div>
            </div>
        </section>
        <footer class="footer-clean" id="contact">
            <div class="container">
                <div class="footer-top">
                    <div class="brand">
                        <div class="brand">
                            <h3 class="footer-logo-text">
                                <i class="fas fa-wand-magic-sparkles"></i> AI Filter
                            </h3>
                            <p>تعزيز الشفافية والنزاهة الأكاديمية عبر تقنيات الكشف الذكي.</p>
                        </div>
                    </div>

                    <div class="nav-links">
                        <a href="#home">الرئيسية</a>
                        <a href="#features">المميزات</a>
                        <a href="#demo">أداة الفحص</a>
                        <a href="#contact">تواصل معنا</a>
                    </div>

                    <div class="social-minimal">
                        <a href="#" class="social-link" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link" title="LinkedIn"><i
                                class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-link" title="Twitter"><i class="fab fa-x-twitter"></i></a>
                        <a href="#" class="social-link" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>

                <div class="footer-bottom">
                    <p>© 2025 مشروع التخرج. جميع الحقوق محفوظة.</p>
                    <div class="designer">
                        صمم بواسطة <span>shahed E.</span>
                    </div>
                </div>
            </div>
        </footer>
</body>

</html>
