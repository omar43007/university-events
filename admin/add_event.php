<?php
// admin/add_event.php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';

$message = '';
$error = '';

// Form submission processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_date = trim($_POST['event_date'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $category = trim($_POST['category'] ?? 'عام');
    $image_url = trim($_POST['image_url'] ?? '');

    // Check the required fields
    if (empty($title) || empty($event_date) || empty($location)) {
        $error = 'يرجى ملء الحقول المطلوبة (العنوان، التاريخ، المكان).';
    } else {
        // Main image (if left blank, we use the default image)
        if (empty($image_url)) {
            $image_url = 'default_event.jpg';
        }

        // Process gallery links
        $gallery_urls = [];
        if (!empty($_POST['gallery_urls'])) {
            $urls = explode("\n", trim($_POST['gallery_urls']));
            foreach ($urls as $url) {
                $url = trim($url);
                if (!empty($url) && filter_var($url, FILTER_VALIDATE_URL)) {
                    $gallery_urls[] = $url;
                }
            }
        }
        $gallery_json = !empty($gallery_urls) ? json_encode($gallery_urls, JSON_UNESCAPED_UNICODE) : null;

        // Program schedule processing
        $schedule = [];
        if (!empty($_POST['schedule_time']) && is_array($_POST['schedule_time'])) {
            foreach ($_POST['schedule_time'] as $i => $time) {
                $activity = $_POST['schedule_activity'][$i] ?? '';
                $time = trim($time);
                $activity = trim($activity);
                if (!empty($time) || !empty($activity)) {
                    $schedule[] = [
                        'time' => $time,
                        'activity' => $activity
                    ];
                }
            }
        }
        $schedule_json = !empty($schedule) ? json_encode($schedule, JSON_UNESCAPED_UNICODE) : null;

        // Insert into database
        if (empty($error)) {
            $stmt = $conn->prepare("INSERT INTO events (title, description, event_date, location, image, category, gallery, schedule) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssss", $title, $description, $event_date, $location, $image_url, $category, $gallery_json, $schedule_json);

            if ($stmt->execute()) {
                $message = 'تمت إضافة الفعالية بنجاح!';
                // Reset the form
                $_POST = [];
            } else {
                $error = 'فشل إضافة الفعالية: ' . $conn->error;
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة فعالية | لوحة التحكم</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        .admin-container {
            max-width: 700px;
            margin: 50px auto;
        }

        .preview-image {
            max-width: 100%;
            max-height: 200px;
            margin-top: 15px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .gallery-preview img {
            width: 100%;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 5px;
        }

        /* Dark Mode Styles */
        body.dark-mode {
            background-color: #121212;
            color: #f8f8f8;
        }

        body.dark-mode .form-container {
            background-color: #1e1e1e;
            color: #f0f0f0;
            border-color: #2d2d2d;
        }

        body.dark-mode .form-control,
        body.dark-mode .form-select {
            background-color: #2c2c2c;
            border-color: #444;
            color: #fff;
        }

        body.dark-mode .form-control:focus {
            background-color: #2c2c2c;
            border-color: #2078a1;
        }

        body.dark-mode .text-muted {
            color: #adb5bd !important;
        }

        body.dark-mode .btn-outline-primary-custom {
            color: #2078a1;
            border-color: #2078a1;
        }

        body.dark-mode .btn-outline-primary-custom:hover {
            background-color: #2078a1;
            color: white;
        }

        body.dark-mode .btn-outline-secondary {
            color: #adb5bd;
            border-color: #adb5bd;
        }

        body.dark-mode .btn-outline-secondary:hover {
            background-color: #adb5bd;
            color: #000;
        }

        body.dark-mode .alert-success {
            background-color: #1e3a2a;
            color: #d4edda;
            border-color: #2e4a3a;
        }

        body.dark-mode .alert-danger {
            background-color: #3a1e1e;
            color: #f8d7da;
            border-color: #4a2e2e;
        }

        body.dark-mode #mode-toggle {
            background-color: #2078a1;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container admin-container">
        <div class="form-container">
            <h2>➕ إضافة فعالية جديدة</h2>

            <?php if ($message): ?>
                <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <!-- title -->
                <div class="mb-3">
                    <label for="title" class="form-label">عنوان الفعالية *</label>
                    <input type="text" class="form-control" id="title" name="title"
                        value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label for="description" class="form-label">الوصف</label>
                    <textarea class="form-control" id="description" name="description"
                        rows="4"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>

                <!-- date -->
                <div class="mb-3">
                    <label for="event_date" class="form-label">التاريخ *</label>
                    <input type="date" class="form-control" id="event_date" name="event_date"
                        value="<?= htmlspecialchars($_POST['event_date'] ?? '') ?>" required>
                </div>

                <!-- location -->
                <div class="mb-3">
                    <label for="location" class="form-label">المكان *</label>
                    <input type="text" class="form-control" id="location" name="location"
                        value="<?= htmlspecialchars($_POST['location'] ?? '') ?>" required>
                </div>

                <!-- category -->
                <div class="mb-3">
                    <label for="category" class="form-label">التصنيف</label>
                    <select class="form-control" id="category" name="category">
                        <?php
                        $categories = ['عام', 'مؤتمر', 'ورشة عمل', 'ندوة', 'دورة تدريبية', 'اجتماع', 'غير ذلك'];
                        $selectedCat = $_POST['category'] ?? 'عام';
                        foreach ($categories as $cat) {
                            $selected = ($cat == $selectedCat) ? 'selected' : '';
                            echo "<option value=\"$cat\" $selected>$cat</option>";
                        }
                        ?>
                    </select>
                    <small class="text-muted">يمكنك كتابة تصنيف مخصص يدوياً</small>
                </div>

                <!--Main image link-->
                <div class="mb-3">
                    <label for="image_url" class="form-label">رابط الصورة الرئيسية</label>
                    <input type="url" class="form-control" id="image_url" name="image_url"
                        placeholder="https://example.com/image.jpg"
                        value="<?= htmlspecialchars($_POST['image_url'] ?? '') ?>">
                    <small class="text-muted">اتركه فارغاً لاستخدام الصورة الافتراضية</small>
                    <div>
                        <img id="imagePreview" class="preview-image" style="display:none;">
                    </div>
                </div>

                <!--Exhibition photo links-->
                <div class="mb-3">
                    <label for="gallery_urls" class="form-label">روابط صور المعرض (اختياري)</label>
                    <textarea class="form-control" id="gallery_urls" name="gallery_urls" rows="3"
                        placeholder="ضع كل رابط في سطر منفصل"><?= htmlspecialchars($_POST['gallery_urls'] ?? '') ?></textarea>
                    <small class="text-muted">ضع كل رابط صورة في سطر جديد</small>
                    <div id="galleryPreview" class="row mt-3"></div>
                </div>

                <!-- Event programme-->
                <div class="mb-3">
                    <label class="form-label">برنامج الفعالية</label>
                    <div id="scheduleItems">
                        <?php
                        // If there is previous data (in case of transmission failure), we display it.
                        if (!empty($_POST['schedule_time']) && is_array($_POST['schedule_time'])) {
                            foreach ($_POST['schedule_time'] as $i => $time) {
                                $activity = $_POST['schedule_activity'][$i] ?? '';
                                if (!empty($time) || !empty($activity)) {
                                    echo "<script>addScheduleItem('" . addslashes($time) . "', '" . addslashes($activity) . "');</script>";
                                }
                            }
                        }
                        ?>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary-custom mt-2"
                        onclick="addScheduleItem()">
                        <i class="fas fa-plus"></i> إضافة فترة
                    </button>
                </div>

                <!--Action buttons-->
                <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                    <button type="submit" class="btn btn-primary px-5">إضافة</button>
                    <a href="dashboard.php" class="btn btn-outline-secondary">العودة للوحة التحكم</a>
                </div>
            </form>
        </div>
    </div>

    <!-- زر الوضع الداكن -->
    <div class="dark-mode-toggle">
        <button id="mode-toggle" class="btn btn-outline-light position-fixed bottom-0 end-0 m-3 rounded-pill">🌓 وضع
            داكن</button>
    </div>

    <script>
        // Preview the main image when entering a link
        const imageUrlInput = document.getElementById('image_url');
        const imagePreview = document.getElementById('imagePreview');
        imageUrlInput.addEventListener('input', function () {
            const url = this.value.trim();
            if (url) {
                imagePreview.src = url;
                imagePreview.style.display = 'block';
            } else {
                imagePreview.style.display = 'none';
            }
        });
        // Initial offer if there is value
        if (imageUrlInput.value) {
            imagePreview.src = imageUrlInput.value;
            imagePreview.style.display = 'block';
        }

        // Preview gallery links
        const galleryUrlsTextarea = document.getElementById('gallery_urls');
        const galleryPreviewDiv = document.getElementById('galleryPreview');
        function updateGalleryPreview() {
            const urls = galleryUrlsTextarea.value.split('\n').filter(url => url.trim() !== '');
            galleryPreviewDiv.innerHTML = '';
            urls.forEach(url => {
                if (isValidUrl(url)) {
                    const col = document.createElement('div');
                    col.className = 'col-4 col-md-3 mb-2';
                    col.innerHTML = `<img src="${url}" class="img-thumbnail gallery-preview" style="height:80px; object-fit:cover;">`;
                    galleryPreviewDiv.appendChild(col);
                }
            });
        }
        function isValidUrl(string) {
            try { new URL(string); return true; } catch (_) { return false; }
        }
        galleryUrlsTextarea.addEventListener('input', updateGalleryPreview);
        updateGalleryPreview(); // Initial call

        // Program schedule management
        let scheduleCounter = 0;
        window.addScheduleItem = function (time = '', activity = '') {
            scheduleCounter++;
            const div = document.createElement('div');
            div.className = 'row mb-2 schedule-row';
            div.innerHTML = `
            <div class="col-5">
                <input type="text" class="form-control" name="schedule_time[]" placeholder="الوقت (مثال: 10:00 - 11:00)" value="${time.replace(/"/g, '&quot;')}">
            </div>
            <div class="col-6">
                <input type="text" class="form-control" name="schedule_activity[]" placeholder="النشاط" value="${activity.replace(/"/g, '&quot;')}">
            </div>
            <div class="col-1">
                <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.schedule-row').remove()">×</button>
            </div>
        `;
            document.getElementById('scheduleItems').appendChild(div);
        };

        // Dark mode toggle
        document.getElementById('mode-toggle').addEventListener('click', function () {
            document.body.classList.toggle('dark-mode');
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php $conn->close(); ?>