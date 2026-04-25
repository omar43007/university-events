<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>عن الجامعة | SVU Activities</title>

    <!-- Bootstrap RTL + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/styles.css" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet" />
    <style>

    </style>
</head>

<body class="about-page">

    <!-- ========== Navbar ========== -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php" style="color: #2078a1;">
                <img src="assets/img/SVU_logo.jpg" alt="SVU Logo" width="60" height="60" class="me-2" />
                <span class="d-none d-md-block">الجامعة الافتراضية السورية</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link " href="index.php">الرئيسية</a></li>
                    <li class="nav-item"><a class="nav-link active" href="about.php">نبذة عن الجامعة</a></li>
                    <li class="nav-item"><a class="nav-link" href="events.php">الفعاليات</a></li>
                    <li class="nav-item"><a class="nav-link " href="contact.php">تواصل معنا</a></li>

                    <li class="nav-item">
                        <a class="nav-link" href="admin/dashboard.php" title="لوحة التحكم">
                            <i class="fas fa-user-cog"></i> لوحة التحكم
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- ========== محتوى الصفحة ========== -->
    <main class="container pt-5 mt-5">
        <div class="text-center text-md-end">
            <h1>تعرف على الجامعة الافتراضية السورية</h1>
        </div>

        <div class="aboutTEXT">
            <span><b>رؤية الجامعة :</b></span>
            <p>تسعى الجامعة لأن تكون ضمن الجامعات المصنفة عالمياً تصنيفاً مرموقاً، وأن تكون رائدة لمسيرة التعلم
                الإلكتروني في المنطقة وفي تأهيل الموارد البشرية.</p>
            <p>بشكل منسجم مع السويات الأكاديمية والمهنية العالمية، ملبية لحاجات سوق العمل الوطنية والإقليمية وفي مجالات
                متنوعة.</p>
            <p>كما تسعى لاستقطاب أفضل الخبرات التعليمية والبحثية ووضعها في شبكة علمية يتفاعل فيها المتعلم والخريج.</p>

            <span><b>أهداف فعاليات الجامعة :</b></span>
            <p>تسعى الجامعة الافتراضية السورية لخلق تجربة تسمح بالاتصال المباشر والفعال بين منسوبيها الأعزاء من الطلاب
                والدكاترة والموظفين لخلق بيئة تفاعلية جماعية مفيدة.</p>
            <p>عبر عقد التجمعات والعروض والمسابقات وغيرها من الفعاليات الشيقة.</p>

            <h2 class="section-title mt-4">سياسات تقديم الفعاليات</h2>
            <ul>
                <li>سياسة واحدة</li>
                <li>سياسة اثنين</li>
                <li>سياسة ثلاثة</li>
            </ul>
        </div>

        <h2 class="text-center fw-bold mb-4">تعرف على فريقنا</h2>
        <div class="row g-4">
            <!-- عضو 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="card members-card p-3 text-center">
                    <img src="assets/img/GirlIMG.png" class="mx-auto mb-3" width="120" height="120" alt="دانة طري">
                    <h5 class="fw-bold">دانة طري</h5>
                    <p class="text-muted">مسؤول الواجهة الأمامية</p>
                    <p class="text-muted"> ID : dana_284178 </p> <a href="mailto:dana_284178@svuonline.org"
                        class="btn btn-primary-custom">للتواصل</a>
                </div>
            </div>
            <!-- عضو 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="card members-card p-3 text-center">
                    <img src="assets/img/GirlIMG.png" class="mx-auto mb-3" width="120" height="120" alt="سارة جهيم">
                    <h5 class="fw-bold">سارة جهيم</h5>
                    <p class="text-muted">مسؤول الواجهة الأمامية</p>
                    <p class="text-muted"> ID : Sara_111110 </p>
                    <a href="mailto:sara_111110@svuonline.org" class="btn btn-primary-custom">للتواصل</a>
                </div>
            </div>
            <!-- عضو 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="card members-card p-3 text-center">
                    <img src="assets/img/BoyIMG.png" class="mx-auto mb-3" width="120" height="120"
                        alt="عبدالغني الطويل">
                    <h5 class="fw-bold">عبدالغني الطويل</h5>
                    <p class="text-muted">مسؤول الواجهة الخلفية</p>
                    <p class="text-muted"> ID: abd_alghani_238667 </p>
                    <a href="mailto:abd_alghani_238667@svuonline.org" class="btn btn-primary-custom">للتواصل</a>
                </div>
            </div>
            <!-- عضو 4 -->
            <div class="col-md-6 col-lg-4">
                <div class="card members-card p-3 text-center">
                    <img src="assets/img/BoyIMG.png" class="mx-auto mb-3" width="120" height="120" alt="عمر العلي">
                    <h5 class="fw-bold">عمر العلي</h5>
                    <p class="text-muted">مسؤول الواجهة الخلفية</p>
                    <p class="text-muted"> ID: Omar_246749</p>
                    <a href="mailto:Omar_246749@svuonline.org" class="btn btn-primary-custom">للتواصل</a>
                </div>
            </div>
            <!-- عضو 5 -->
            <div class="col-md-6 col-lg-4">
                <div class="card members-card p-3 text-center">
                    <img src="assets/img/GirlIMG.png" class="mx-auto mb-3" width="120" height="120" alt="ليان الهبيان">
                    <h5 class="fw-bold">ليان الهبيان</h5>
                    <p class="text-muted">مسؤول الواجهة الخلفية</p>
                    <p class="text-muted"> ID: Lian_265193 </p>
                    <a href="mailto:Lian_265193@svuonline.org" class="btn btn-primary-custom">للتواصل</a>
                </div>
            </div>
        </div>
    </main>

    <!-- ========== Footer ========== -->
    <footer class="footer py-5 mt-5">
        <div class="container">
            <div class="row flex-row-reverse">
                <div class="col-md-3 text-center text-md-start mb-4">
                    <img src="assets/img/SVU_logo.jpg" alt="SVU Logo" width="60" class="mb-2" />
                    <h5 class="fw-bold">SVU</h5>
                </div>
                <div class="col-md-3 mb-4">
                    <h6 class="fw-bold mb-3">روابط الموقع</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php">الصفحة الرئيسية</a></li>
                        <li><a href="events.php">الفعاليات</a></li>
                        <li><a href="about.php">نبذة عن الجامعة</a></li>
                        <li><a href="contact.php">تواصل معنا</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h6 class="fw-bold mb-3">معلومات الاتصال</h6>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-phone me-2"></i> 2113469 11 963+</li>
                        <li><i class="fas fa-envelope me-2"></i> info@svuonline.org</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i> دمشق - سوريا</li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3">تابعنا</h6>
                    <div class="social-icons mt-3">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <small>© 2026 الجامعة الافتراضية السورية - مشروع BWP501</small>
            </div>
        </div>
        <div class="dark-mode-toggle">
            <button id="mode-toggle" class="btn btn-outline-light position-fixed bottom-0 end-0 m-3 rounded-pill">🌓 وضع
                داكن</button>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>

</html>