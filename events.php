<?php
// events.php
session_start();
require_once 'config/db.php';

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
$locations = [];
foreach ($events as $event) {
    if (!empty($event['category']) && !in_array($event['category'], $categories)) {
        $categories[] = $event['category'];
    }
    if (!empty($event['location']) && !in_array($event['location'], $locations)) {
        $locations[] = $event['location'];
    }
}

// دالة مساعدة للصورة
function getImageUrl($image)
{
    if (empty($image))
        return 'assets/img/default_event.jpg';
    if (strpos($image, 'http://') === 0 || strpos($image, 'https://') === 0)
        return $image;
    return 'assets/img/' . $image;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>الفعاليات | SVU Activities</title>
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
            background:
                linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url("assets/img/backgroundSVU.jpg") center/cover no-repeat;
            padding: 100px 0 60px;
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
                    <li class="nav-item"><a class="nav-link active" href="events.php">الفعاليات</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">تواصل معنا</a></li>
                    <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/dashboard.php"><i class="fas fa-user-cog"></i> لوحة التحكم</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ========== رأس الصفحة ========== -->
    <section class="page-header">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">جميع الفعاليات</h1>
            <p class="lead mb-4">استكشف جميع الفعاليات القادمة في جامعتك</p>
        </div>
    </section>

    <!-- ========== قسم الفلترة ========== -->
    <section class="container">
        <div class="filter-section">
            <h4 class="mb-4"><i class="fas fa-filter me-2"></i>ابحث عن الفعاليات</h4>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="searchInput" class="form-label">البحث بالاسم</label>
                    <input type="text" class="form-control" id="searchInput" placeholder="ابحث عن فعالية...">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="categoryFilter" class="form-label">التصنيف</label>
                    <select class="form-select" id="categoryFilter">
                        <option value="">جميع التصنيفات</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>">
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="dateFilter" class="form-label">التاريخ</label>
                    <input type="date" class="form-control" id="dateFilter">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="locationFilter" class="form-label">المكان</label>
                    <select class="form-select" id="locationFilter">
                        <option value="">جميع الأماكن</option>
                        <?php foreach ($locations as $loc): ?>
                            <option value="<?= htmlspecialchars($loc) ?>">
                                <?= htmlspecialchars($loc) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="text-center mt-3">
                <button class="btn btn-primary-custom" id="applyFilters">تطبيق الفلترة</button>
                <button class="btn btn-outline-secondary" id="resetFilters">إعادة الضبط</button>
            </div>
        </div>
    </section>

    <!-- ========== قائمة الفعاليات ========== -->
    <section class="container mb-5">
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
                    $status = ($eventDate >= $today) ? 'قادمة' : 'منتهية';
                    $statusClass = ($eventDate >= $today) ? 'success' : 'secondary';
                    ?>
                    <div class="col-md-6 col-lg-4 mb-4 event-item" data-title="<?= htmlspecialchars($event['title']) ?>"
                        data-category="<?= htmlspecialchars($event['category'] ?? 'عام') ?>"
                        data-date="<?= $event['event_date'] ?>" data-location="<?= htmlspecialchars($event['location']) ?>">
                        <div class="card event-card h-100">
                            <img src="<?= getImageUrl($event['image']) ?>" class="card-img-top"
                                alt="<?= htmlspecialchars($event['title']) ?>"
                                onerror="this.src='assets/img/default_event.jpg'">
                            <div class="card-body">
                                <span class="badge bg-<?= $statusClass ?> mb-2">
                                    <?= $status ?>
                                </span>
                                <h5 class="card-title fw-bold">
                                    <?= htmlspecialchars($event['title']) ?>
                                </h5>
                                <p class="card-text text-muted small">
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    <?= date('d/m/Y', $eventDate) ?>
                                    <br>
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    <?= htmlspecialchars($event['location']) ?>
                                </p>
                                <p class="card-text">
                                    <?= mb_substr(strip_tags($event['description']), 0, 100) ?>...
                                </p>
                            </div>
                            <div class="card-footer bg-transparent border-0 pb-3">
                                <a href="event.php?id=<?= $event['id'] ?>" class="btn btn-primary-custom w-100">
                                    <i class="fas fa-info-circle me-1"></i> تفاصيل الفعالية
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- رسالة عدم وجود نتائج -->
        <div id="noResults" class="alert alert-warning text-center py-4 d-none">
            <i class="fas fa-search fa-2x mb-3"></i>
            <h5>لا توجد فعاليات تطابق معايير البحث</h5>
            <p>جرب تغيير الفلتر أو إعادة الضبط</p>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // فلترة الفعاليات
        const events = document.querySelectorAll(".event-item");
        const searchInput = document.getElementById("searchInput");
        const categoryFilter = document.getElementById("categoryFilter");
        const dateFilter = document.getElementById("dateFilter");
        const locationFilter = document.getElementById("locationFilter");
        const applyBtn = document.getElementById("applyFilters");
        const resetBtn = document.getElementById("resetFilters");
        const noResultsMsg = document.getElementById("noResults");

        function filterEvents() {
            const searchTerm = searchInput.value.trim().toLowerCase();
            const category = categoryFilter.value;
            const date = dateFilter.value;
            const location = locationFilter.value;

            let visibleCount = 0;

            events.forEach((item) => {
                const title = item.dataset.title.toLowerCase();
                const itemCategory = item.dataset.category;
                const itemDate = item.dataset.date;
                const itemLocation = item.dataset.location;

                let show = true;

                if (searchTerm && !title.includes(searchTerm)) show = false;
                if (category && itemCategory !== category) show = false;
                if (date && itemDate !== date) show = false;
                if (location && itemLocation !== location) show = false;

                item.style.display = show ? "block" : "none";
                if (show) visibleCount++;
            });

            // إظهار/إخفاء رسالة "لا توجد نتائج"
            if (visibleCount === 0 && events.length > 0) {
                noResultsMsg.classList.remove("d-none");
            } else {
                noResultsMsg.classList.add("d-none");
            }
        }

        function resetFilters() {
            searchInput.value = "";
            categoryFilter.value = "";
            dateFilter.value = "";
            locationFilter.value = "";
            filterEvents();
        }

        if (applyBtn) applyBtn.addEventListener("click", filterEvents);
        if (resetBtn) resetBtn.addEventListener("click", resetFilters);

        // تطبيق الفلترة عند الضغط على Enter في حقل البحث
        searchInput?.addEventListener("keyup", (e) => {
            if (e.key === "Enter") filterEvents();
        });

    </script>
    <script src="assets/js/main.js"></script>
</body>

</html>
<?php $conn->close(); ?>