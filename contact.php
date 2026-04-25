<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اتصل بنا | SVU Activities</title>
    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/styles.css" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet" />
    <style>
        .page-header {
            background: linear-gradient(135deg, #2078a1 0%, #1a5f80 100%);
            padding: 80px 0 50px;
            color: white;
            margin-top: 76px;
        }
    </style>
</head>

<body>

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
                    <li class="nav-item"><a class="nav-link" href="index.php">الرئيسية</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">نبذة عن الجامعة</a></li>
                    <li class="nav-item"><a class="nav-link" href="events.php">الفعاليات</a></li>
                    <li class="nav-item"><a class="nav-link active" href="contact.php">تواصل معنا</a></li>
                    <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/dashboard.php" title="لوحة التحكم">
                                <i class="fas fa-user-cog"></i> لوحة التحكم
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ========== رأس الصفحة ========== -->
    <section class="page-header">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">
                <i class="fas fa-envelope-open-text me-2"></i>تواصل معنا
            </h1>
            <p class="lead">نحن هنا للإجابة على استفساراتكم ومساعدتكم</p>
        </div>
    </section>

    <!-- ========== قسم الاتصال ========== -->
    <section class="contact-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="contact-card">
                        <div class="row g-4">
                            <!-- نموذج الاتصال -->
                            <div class="col-lg-7">
                                <h3 class="fw-bold mb-4">أرسل لنا رسالة</h3>

                                <div id="successMessage" class="alert alert-success success-message">
                                    <i class="fas fa-check-circle me-2"></i> تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.
                                </div>

                                <form id="contactForm" novalidate>
                                    <!-- الاسم -->
                                    <div class="mb-3 input-icon">
                                        <i class="fas fa-user"></i>
                                        <input type="text" class="form-control" id="name" name="name"
                                            placeholder="الاسم الكامل *">
                                        <div id="nameError" class="error-message"></div>
                                    </div>

                                    <!-- البريد الإلكتروني -->
                                    <div class="mb-3 input-icon">
                                        <i class="fas fa-envelope"></i>
                                        <input type="email" class="form-control" id="email" name="email"
                                            placeholder="البريد الإلكتروني *">
                                        <div id="emailError" class="error-message"></div>
                                    </div>

                                    <!-- الموضوع -->
                                    <div class="mb-3 input-icon">
                                        <i class="fas fa-heading"></i>
                                        <input type="text" class="form-control" id="subject" name="subject"
                                            placeholder="موضوع الرسالة *">
                                        <div id="subjectError" class="error-message"></div>
                                    </div>

                                    <!-- الرسالة -->
                                    <div class="mb-4">
                                        <textarea class="form-control" id="message" name="message" rows="5"
                                            placeholder="اكتب رسالتك هنا... *"></textarea>
                                        <div id="messageError" class="error-message"></div>
                                    </div>

                                    <!-- أزرار -->
                                    <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center">
                                        <button type="submit" class="btn btn-primary-custom px-5">
                                            <i class="fas fa-paper-plane me-2"></i>إرسال الرسالة
                                        </button>
                                        <a href="index.php" class="btn btn-outline-secondary">
                                            <i class="fas fa-arrow-right me-2"></i>العودة للرئيسية
                                        </a>
                                    </div>
                                </form>
                            </div>

                            <!-- معلومات الاتصال الجانبية -->
                            <div class="col-lg-5">
                                <h3 class="fw-bold mb-4">معلومات التواصل</h3>
                                <p class="text-muted mb-4">يمكنك التواصل معنا عبر القنوات التالية</p>

                                <div class="contact-info-item">
                                    <div class="contact-info-icon">
                                        <i class="fas fa-phone-alt"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-bold">اتصل بنا</h6>
                                        <p class="mb-0 text-muted">2113469 11 963+</p>
                                    </div>
                                </div>

                                <div class="contact-info-item">
                                    <div class="contact-info-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-bold">البريد الإلكتروني</h6>
                                        <p class="mb-0 text-muted">info@svuonline.org</p>
                                    </div>
                                </div>

                                <div class="contact-info-item">
                                    <div class="contact-info-icon">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-bold">العنوان</h6>
                                        <p class="mb-0 text-muted">أوتستراد المزة، دمشق - سوريا</p>
                                    </div>
                                </div>

                                <div class="contact-info-item">
                                    <div class="contact-info-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-bold">ساعات العمل</h6>
                                        <p class="mb-0 text-muted">الأحد - الخميس: 9:00 صباحاً - 5:00 مساءً</p>
                                    </div>
                                </div>

                                <!-- خريطة مصغرة (عنصر نائب) -->
                                <div class="mt-4 rounded-4 overflow-hidden" style="height: 150px; background: #e9ecef;">
                                    <img src="assets/img/map.png" alt="موقع الجامعة"
                                        style="width:100%; height:100%; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>

</html>