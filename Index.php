<?php
// index.php - الصفحة الرئيسية
session_start();
require_once 'config/db.php';

// دالة مساعدة لتوليد رابط الصورة الصحيح
function getImageUrl($image)
{
  if (empty($image)) {
    return 'assets/img/default_event.jpg';
  }
  // إذا كان رابطاً خارجياً
  if (strpos($image, 'http://') === 0 || strpos($image, 'https://') === 0) {
    return $image;
  }
  // وإلا افترض أنه اسم ملف محلي
  return 'assets/img/' . $image;
}

// جلب جميع الفعاليات
$sql = "SELECT * FROM events ORDER BY event_date DESC";
$result = $conn->query($sql);
$events = [];
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $events[] = $row;
  }
}

// استخراج التصنيفات الفريدة
$categories = [];
foreach ($events as $event) {
  if (!empty($event['category']) && !in_array($event['category'], $categories)) {
    $categories[] = $event['category'];
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SVU Activities | مشروع BWP501</title>
  <!-- Bootstrap RTL + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/styles.css" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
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
          <li class="nav-item"><a class="nav-link active" href="index.php">الرئيسية</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">نبذة عن الجامعة</a></li>
          <li class="nav-item"><a class="nav-link" href="events.php">الفعاليات</a></li>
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

  <!-- ========== Hero Section ========== -->
  <header class="hero-section text-white d-flex align-items-center">
    <div class="container text-center">
      <h1 class="display-4 fw-bold">الجامعة الافتراضية السورية ترحب بكم</h1>
      <p class="lead">دليلكم الشامل لفعاليات الجامعة الافتراضية السورية</p>
      <a href="about.php" class="btn btn-primary-custom px-4 py-2 mt-4">اكتشف المزيد</a>
    </div>
  </header>

  <!-- ========== سلايدر الفعاليات ========== -->
  <section id="featured" class="py-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0">
          <h2 class="fw-bold mb-3">فعاليات بارزة هذا الأسبوع</h2>
          <p>نستعرض لكم أبرز الفعاليات القادمة والمميزة.</p>
          <a href="contact.php" class="btn btn-primary-custom mt-3">انضم إلينا</a>
        </div>
        <div class="col-md-6">
          <?php if (!empty($events)): ?>
            <div id="featuredCarousel" class="carousel slide" data-bs-ride="carousel">
              <div class="carousel-indicators">
                <?php $sliderEvents = array_slice($events, 0, 3); ?>
                <?php for ($i = 0; $i < count($sliderEvents); $i++): ?>
                  <button type="button" data-bs-target="#featuredCarousel" data-bs-slide-to="<?= $i ?>" <?= $i === 0 ? 'class="active" aria-current="true"' : '' ?>></button>
                <?php endfor; ?>
              </div>
              <div class="carousel-inner rounded-4 shadow">
                <?php $active = 'active'; ?>
                <?php foreach ($sliderEvents as $se): ?>
                  <div class="carousel-item <?= $active ?>">
                    <img src="<?= getImageUrl($se['image']) ?>" class="d-block w-100"
                      style="height: 300px; object-fit: cover;" alt="<?= htmlspecialchars($se['title']) ?>">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3">
                      <h5><?= htmlspecialchars($se['title']) ?></h5>
                      <p><?= date('d/m/Y', strtotime($se['event_date'])) ?> - <?= htmlspecialchars($se['location']) ?></p>
                    </div>
                  </div>
                  <?php $active = ''; ?>
                <?php endforeach; ?>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#featuredCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#featuredCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
              </button>
            </div>
          <?php else: ?>
            <div class="alert alert-info text-center">لا توجد فعاليات بعد</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== فلترة التصنيفات ========== -->
  <main class="py-4 container">
    <div class="category-filter text-center mb-4">
      <button class="btn btn-sm btn-primary-custom category-btn active" data-category="all">كل التصنيفات</button>
      <?php foreach ($categories as $cat): ?>
        <button class="btn btn-sm btn-outline-primary-custom category-btn" data-category="<?= htmlspecialchars($cat) ?>">
          <?= htmlspecialchars($cat) ?>
        </button>
      <?php endforeach; ?>
    </div>

    <h2 class="fw-bold mb-4 section-title">أحدث الفعاليات</h2>
    <div class="row" id="eventsContainer">
      <?php if (empty($events)): ?>
        <div class="col-12 text-center py-5">
          <div class="alert alert-info">لا توجد فعاليات حالياً.</div>
        </div>
      <?php else: ?>
        <?php foreach ($events as $event): ?>
          <?php
          $eventDate = strtotime($event['event_date']);
          $today = strtotime(date('Y-m-d'));
          $status = ($eventDate >= $today) ? 'upcoming' : 'past';
          $category = !empty($event['category']) ? $event['category'] : 'عام';
          ?>
          <div class="col-md-6 col-lg-4 mb-4 event-item" data-status="<?= $status ?>"
            data-category="<?= htmlspecialchars($category) ?>">
            <div class="card event-card h-100">
              <img src="<?= getImageUrl($event['image']) ?>" class="card-img-top"
                alt="<?= htmlspecialchars($event['title']) ?>">
              <div class="card-body">
                <h5 class="card-title fw-bold"><?= htmlspecialchars($event['title']) ?></h5>
                <p class="card-text text-muted small">
                  <i class="bi bi-calendar"></i> <?= date('d/m/Y', strtotime($event['event_date'])) ?>
                  <br>
                  <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($event['location']) ?>
                </p>
                <p class="card-text"><?= nl2br(htmlspecialchars($event['description'])) ?></p>
              </div>
              <div class="card-footer bg-transparent border-0 pb-3 d-flex justify-content-between">
                <span class="badge bg-<?= ($eventDate >= $today) ? 'success' : 'secondary' ?>">
                  <?= ($eventDate >= $today) ? 'قادمة' : 'منتهية' ?>
                </span>
                <span class="badge category-badge-static"
                  style="background-color: #2078a1;"><?= htmlspecialchars($category) ?></span>
              </div>
              <a href="event.php?id=<?= $event['id'] ?>" class="btn btn-primary-custom w-100 mt-2">
                <i class="bi bi-info-circle me-1"></i> تفاصيل الفعالية
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- زر عرض جميع الفعاليات -->
    <div class="text-center mt-4">
      <a href="events.php" class="btn btn-primary-custom px-5 py-2">
        <i class="bi bi-calendar-week me-1"></i> عرض جميع الفعاليات
      </a>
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
            <li><i class="fas fa-phone"></i> 2113469 11 963+</li>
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
<?php $conn->close(); ?>