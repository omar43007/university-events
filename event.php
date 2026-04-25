<?php
// event.php
session_start();
require_once 'config/db.php';

$id = $_GET['id'] ?? 0;
$event = null;

if ($id) {
    $stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $event = $result->fetch_assoc();
    $stmt->close();
}

if (!$event) {
    header('Location: index.php');
    exit;
}

$eventDate = strtotime($event['event_date']);
$today = strtotime(date('Y-m-d'));
$status = ($eventDate >= $today) ? 'قادمة' : 'منتهية';
$statusClass = ($eventDate >= $today) ? 'success' : 'secondary';

// الصورة الرئيسية (قد تكون رابط خارجي أو اسم ملف محلي)
$mainImage = $event['image'] ?? 'default_event.jpg';
// إذا لم تبدأ بـ http ولا تحتوي على '/' فهي ملف محلي
$isExternal = (strpos($mainImage, 'http://') === 0 || strpos($mainImage, 'https://') === 0);

// معرض الصور
$gallery = !empty($event['gallery']) ? json_decode($event['gallery'], true) : [];

// جدول البرنامج
$schedule = !empty($event['schedule']) ? json_decode($event['schedule'], true) : [];

$category = !empty($event['category']) ? $event['category'] : 'عام';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($event['title']) ?> | SVU Activities</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="assets/css/styles.css" />
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet" />
    <style>
        .event-header {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('<?= $isExternal ? $mainImage : "assets/img/" . $mainImage ?>') center/cover no-repeat;
            padding: 100px 0 60px;
            color: white;
            position: relative;
        }

        .event-header-content {
            position: relative;
            z-index: 2;
        }

        .event-details {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        body.dark-mode .event-details {
            background: #1e1e1e;
            color: #f0f0f0;
        }

        body.dark-mode .event-details .text-muted {
            color: #adb5bd !important;
        }

        .schedule-container {
            max-height: 400px;
            overflow-y: auto;
        }

        .btn-primary-custom {
            background-color: #2078a1;
            border: none;
            color: white;
            border-radius: 30px;
            padding: 10px 25px;
            transition: 0.3s;
        }

        .btn-primary-custom:hover {
            background-color: #1a5f80;
            color: white;
        }

        .btn-outline-primary-custom {
            border: 1px solid #2078a1;
            color: #2078a1;
            border-radius: 30px;
            padding: 10px 25px;
            transition: 0.3s;
        }

        .btn-outline-primary-custom:hover {
            background-color: #2078a1;
            color: white;
        }

        .gallery-img {
            height: 120px;
            object-fit: cover;
            cursor: pointer;
            transition: 0.3s;
            border-radius: 10px;
        }

        .gallery-img:hover {
            opacity: 0.8;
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
                    <li class="nav-item"><a class="nav-link " href="index.php">الرئيسية</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">نبذة عن الجامعة</a></li>
                    <li class="nav-item"><a class="nav-link active" href="events.php">الفعاليات</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">تواصل معنا</a></li>

                    <li class="nav-item">
                        <a class="nav-link" href="admin/dashboard.php" title="لوحة التحكم">
                            <i class="fas fa-user-cog"></i> لوحة التحكم
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- ========== رأس الصفحة ========== -->
    <header class="event-header">
        <div class="container event-header-content">
            <span class="badge bg-<?= $statusClass ?> mb-3"><?= $status ?></span>
            <h1 class="display-4 fw-bold mb-3"><?= htmlspecialchars($event['title']) ?></h1>
            <p class="lead mb-4">
                <i class="fas fa-calendar-alt me-2"></i><?= date('d/m/Y', $eventDate) ?>
                <span class="mx-3">|</span>
                <i class="fas fa-map-marker-alt me-2"></i><?= htmlspecialchars($event['location']) ?>
            </p>
            <div>
                <button class="btn btn-light me-2" id="addToCalendar">
                    <i class="fas fa-calendar-plus me-1"></i> أضف إلى التقويم
                </button>
                <button class="btn btn-outline-light" id="shareEvent">
                    <i class="fas fa-share-alt me-1"></i> مشاركة
                </button>
            </div>
        </div>
    </header>

    <!-- ========== تفاصيل الفعالية ========== -->
    <section class="container mt-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="event-details">
                    <h3 class="mb-4">عن الفعالية</h3>
                    <p><?= nl2br(htmlspecialchars($event['description'])) ?></p>

                    <h5 class="mt-5 mb-3">تفاصيل إضافية</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-clock me-2"></i> الوقت:</strong> 10:00 صباحاً - 06:00 مساءً</p>
                            <p><strong><i class="fas fa-ticket-alt me-2"></i> التكلفة:</strong> مجانية</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-users me-2"></i> الفئة المستهدفة:</strong> طلاب الجامعة والهيئة
                                التدريسية</p>
                            <p><strong><i class="fas fa-phone me-2"></i> للاستفسار:</strong> info@svuonline.org</p>
                        </div>
                    </div>

                    <?php if (!empty($schedule)): ?>
                        <div class="mt-5">
                            <h5 class="mb-3">برنامج الفعالية</h5>
                            <div class="schedule-container">
                                <ul class="list-group">
                                    <?php foreach ($schedule as $item): ?>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span class="fw-bold"><?= htmlspecialchars($item['time']) ?></span>
                                            <span><?= htmlspecialchars($item['activity']) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($gallery)): ?>
                    <div class="event-details">
                        <h3 class="mb-4">معرض الصور</h3>
                        <div class="row">
                            <?php foreach ($gallery as $imgUrl): ?>
                                <div class="col-4 col-md-3 mb-3">
                                    <img src="<?= htmlspecialchars($imgUrl) ?>" class="img-fluid gallery-img"
                                        alt="صورة من المعرض" onerror="this.style.display='none'">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <div class="event-details">
                    <h3 class="mb-4">الموقع</h3>
                    <div class="mb-4">
                        <img src="assets/img/map.png" class="img-fluid rounded shadow-sm" alt="خريطة الموقع"
                            style="object-fit: cover; height: 300px; width: 100%;">

                    </div>
                    <p><i class="fas fa-map-marker-alt me-2"></i> <?= htmlspecialchars($event['location']) ?></p>
                    <a href="#" class="btn btn-outline-primary-custom w-100">
                        <i class="fas fa-directions me-1"></i> احصل على الاتجاهات
                    </a>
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

    <!-- Scripts -->
    <script>
        // إضافة إلى التقويم
        const addToCalendarBtn = document.getElementById("addToCalendar");
        if (addToCalendarBtn) {
            addToCalendarBtn.addEventListener("click", function () {
                alert("تمت إضافة الفعالية إلى تقويمك");
                alert(
                    "يمكنك إضافة هذه الفعالية إلى تقويمك يدوياً.\nالتاريخ: " +
                    document.querySelector(".lead")?.innerText || "",
                );
            });
        }

        // ========== زر "مشاركة" (نسخ الرابط) ==========
        document.getElementById("shareEvent")?.addEventListener("click", () => {
            if (navigator.share) {
                navigator.share({
                    title: event.title,
                    text: event.description,
                    url: window.location.href,
                });
            } else {
                alert("شارك الرابط: " + window.location.href);
            }
        });

    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>

</html>
<?php $conn->close(); ?>