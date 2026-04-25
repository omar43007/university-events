<?php
// admin/edit_event.php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';

$message = '';
$error = '';

$id = $_GET['id'] ?? 0;
if (!$id) {
    header('Location: dashboard.php');
    exit;
}

// Fetch current efficacy data
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();
$stmt->close();

if (!$event) {
    header('Location: dashboard.php');
    exit;
}

// JSON decoding for display
$existingGallery = !empty($event['gallery']) ? json_decode($event['gallery'], true) : [];
$existingSchedule = !empty($event['schedule']) ? json_decode($event['schedule'], true) : [];

//Data update processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_date = trim($_POST['event_date'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $category = trim($_POST['category'] ?? 'عام');

    if (empty($title) || empty($event_date) || empty($location)) {
        $error = 'يرجى ملء الحقول المطلوبة (العنوان، التاريخ، المكان).';
    } else {
        // ---Main image processing (link)---
        $image_name = $event['image'];
        $main_image_url = trim($_POST['main_image_url'] ?? '');
        if (!empty($main_image_url)) {
            // If a new link is entered, we use it instead of the old image.
            $image_name = $main_image_url;
        } elseif (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            //However, we retain support for uploading only the main image.
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['image']['type'];
            if (in_array($file_type, $allowed_types)) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $new_image_name = time() . '_' . uniqid() . '.' . $ext;
                $upload_path = '../assets/img/' . $new_image_name;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    if ($event['image'] && $event['image'] !== 'default_event.jpg' && file_exists('../assets/img/' . $event['image'])) {
                        @unlink('../assets/img/' . $event['image']);
                    }
                    $image_name = $new_image_name;
                } else {
                    $error = 'فشل رفع الصورة الرئيسية.';
                }
            } else {
                $error = 'صيغة الصورة الرئيسية غير مدعومة.';
            }
        }

        // --- Image gallery processing (links only)---
        $gallery_urls = [];
        if (!empty($_POST['gallery_urls'])) {
            // Splitting the input links (each line is a link)
            $lines = explode("\n", $_POST['gallery_urls']);
            foreach ($lines as $line) {
                $url = trim($line);
                if (!empty($url) && filter_var($url, FILTER_VALIDATE_URL)) {
                    $gallery_urls[] = $url;
                }
            }
        }
        // Merge with old photos that were not deleted
        if (!empty($_POST['keep_gallery'])) {
            $keep = $_POST['keep_gallery'];
            foreach ($existingGallery as $oldUrl) {
                if (in_array($oldUrl, $keep)) {
                    $gallery_urls[] = $oldUrl;
                }
            }
        }
        $gallery_urls = array_values(array_unique($gallery_urls));
        $gallery_json = !empty($gallery_urls) ? json_encode($gallery_urls, JSON_UNESCAPED_UNICODE) : null;

        // --- Program schedule processing ---
        $schedule = [];
        if (!empty($_POST['schedule_time']) && is_array($_POST['schedule_time'])) {
            foreach ($_POST['schedule_time'] as $i => $time) {
                $activity = $_POST['schedule_activity'][$i] ?? '';
                if (!empty($time) || !empty($activity)) {
                    $schedule[] = [
                        'time' => trim($time),
                        'activity' => trim($activity)
                    ];
                }
            }
        }
        $schedule_json = !empty($schedule) ? json_encode($schedule, JSON_UNESCAPED_UNICODE) : null;

        // --- Update the database---
        if (empty($error)) {
            $stmt = $conn->prepare("UPDATE events SET title=?, description=?, event_date=?, location=?, image=?, category=?, gallery=?, schedule=? WHERE id=?");
            $stmt->bind_param("ssssssssi", $title, $description, $event_date, $location, $image_name, $category, $gallery_json, $schedule_json, $id);

            if ($stmt->execute()) {
                $message = 'تم تحديث الفعالية بنجاح!';
                // Update values ​​for display
                $event = array_merge($event, [
                    'title' => $title,
                    'description' => $description,
                    'event_date' => $event_date,
                    'location' => $location,
                    'image' => $image_name,
                    'category' => $category,
                    'gallery' => $gallery_json,
                    'schedule' => $schedule_json
                ]);
                $existingGallery = $gallery_urls;
                $existingSchedule = $schedule;
            } else {
                $error = 'فشل تحديث الفعالية: ' . $conn->error;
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
    <title>تعديل فعالية | لوحة التحكم</title>
    <!-- <link rel="stylesheet" href="../assets/css/Styles.css"> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        .admin-container {
            max-width: 800px;
            margin: 50px auto;
        }

        .preview-image {
            max-width: 100%;
            max-height: 200px;
            margin-top: 15px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .current-image {
            border-radius: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
        }

        .gallery-thumb {
            position: relative;
            display: inline-block;
            margin: 5px;
        }

        .gallery-thumb img {
            width: 100px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .gallery-thumb .keep-check {
            position: absolute;
            top: 5px;
            right: 5px;
        }

        .schedule-row {
            margin-bottom: 10px;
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

        body.dark-mode .current-image {
            border-color: #444;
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
            <h2>✏️ تعديل فعالية</h2>
            <?php if ($message): ?>
                <div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <!-- العنوان -->
                <div class="mb-3">
                    <label for="title" class="form-label">عنوان الفعالية *</label>
                    <input type="text" class="form-control" id="title" name="title"
                        value="<?= htmlspecialchars($event['title']) ?>" required>
                </div>
                <!-- الوصف -->
                <div class="mb-3">
                    <label for="description" class="form-label">الوصف</label>
                    <textarea class="form-control" id="description" name="description"
                        rows="4"><?= htmlspecialchars($event['description']) ?></textarea>
                </div>
                <!-- التاريخ -->
                <div class="mb-3">
                    <label for="event_date" class="form-label">التاريخ *</label>
                    <input type="date" class="form-control" id="event_date" name="event_date"
                        value="<?= htmlspecialchars($event['event_date']) ?>" required>
                </div>
                <!-- المكان -->
                <div class="mb-3">
                    <label for="location" class="form-label">المكان *</label>
                    <input type="text" class="form-control" id="location" name="location"
                        value="<?= htmlspecialchars($event['location']) ?>" required>
                </div>
                <!-- التصنيف -->
                <div class="mb-3">
                    <label for="category" class="form-label">التصنيف</label>
                    <select class="form-control" id="category" name="category">
                        <?php
                        $categories = ['عام', 'مؤتمر', 'ورشة عمل', 'ندوة', 'دورة تدريبية', 'اجتماع', 'غير ذلك'];
                        $currentCat = $event['category'] ?? 'عام';
                        foreach ($categories as $cat) {
                            $selected = ($cat == $currentCat) ? 'selected' : '';
                            echo "<option value=\"$cat\" $selected>$cat</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Current main image-->
                <div class="mb-3">
                    <label class="form-label">الصورة الرئيسية الحالية</label>
                    <div>
                        <img src="<?= htmlspecialchars($event['image'] ?: 'assets/img/default_event.jpg') ?>"
                            class="current-image" style="max-width: 200px; max-height: 150px;"
                            onerror="this.src='assets/img/default_event.jpg'">
                    </div>
                </div>

                <!-- Enter the main image link-->
                <div class="mb-3">
                    <label for="main_image_url" class="form-label">رابط الصورة الرئيسية (اختياري)</label>
                    <input type="url" class="form-control" id="main_image_url" name="main_image_url"
                        placeholder="https://example.com/image.jpg">
                    <small class="text-muted">أدخل رابط صورة مباشر أو ارفع ملفاً أدناه</small>
                </div>

                <!-- Or upload a main (backup) image-->
                <div class="mb-3">
                    <label for="image" class="form-label">أو ارفع صورة رئيسية من جهازك</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*"
                        onchange="previewImage(event)">
                    <img id="imagePreview" class="preview-image" style="display:none;">
                </div>

                <!-- Current photo gallery (links)-->
                <div class="mb-3">
                    <label class="form-label">صور المعرض الحالية</label>
                    <div class="existing-gallery">
                        <?php if (!empty($existingGallery)): ?>
                            <?php foreach ($existingGallery as $url): ?>
                                <div class="gallery-thumb">
                                    <img src="<?= htmlspecialchars($url) ?>" alt="صورة" onerror="this.style.display='none'">
                                    <input type="checkbox" name="keep_gallery[]" value="<?= htmlspecialchars($url) ?>"
                                        class="keep-check" checked> الاحتفاظ
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">لا توجد صور معرض.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Add new image links to the gallery-->
                <div class="mb-3">
                    <label for="gallery_urls" class="form-label">روابط صور المعرض الجديدة (كل رابط في سطر)</label>
                    <textarea class="form-control" id="gallery_urls" name="gallery_urls" rows="4"
                        placeholder="https://example.com/img1.jpg&#10;https://example.com/img2.jpg"></textarea>
                    <small class="text-muted">أدخل روابط مباشرة لصور (JPG, PNG...).</small>
                    <div id="urlPreview" class="d-flex flex-wrap mt-3"></div>
                </div>

                <!-- Program schedule-->
                <div class="mb-3">
                    <label class="form-label">برنامج الفعالية</label>
                    <div id="scheduleItems">
                        <?php if (!empty($existingSchedule)): ?>
                            <?php foreach ($existingSchedule as $item): ?>
                                <script>addScheduleItem('<?= addslashes($item['time']) ?>', '<?= addslashes($item['activity']) ?>');</script>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary-custom mt-2"
                        onclick="addScheduleItem()">
                        <i class="fas fa-plus"></i> إضافة فترة
                    </button>
                </div>

                <!-- Action buttons-->
                <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                    <button type="submit" class="btn btn-primary px-5">حفظ التعديلات</button>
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
        //Preview main image (upload file)
        function previewImage(event) {
            const preview = document.getElementById('imagePreview');
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
                reader.readAsDataURL(file);
            } else { preview.style.display = 'none'; }
        }

        // Preview gallery links as you type
        const urlTextarea = document.getElementById('gallery_urls');
        const urlPreview = document.getElementById('urlPreview');
        urlTextarea.addEventListener('input', function () {
            const lines = this.value.split('\n');
            urlPreview.innerHTML = '';
            lines.forEach(line => {
                const url = line.trim();
                if (url && (url.startsWith('http://') || url.startsWith('https://'))) {
                    const div = document.createElement('div');
                    div.className = 'col-4 col-md-3 mb-2';
                    div.innerHTML = `<img src="${url}" class="img-thumbnail" style="height:80px; object-fit:cover;" onerror="this.style.display='none'">`;
                    urlPreview.appendChild(div);
                }
            });
        });

        // Add a row to the program schedule
        let scheduleCounter = <?= count($existingSchedule) ?>;
        function addScheduleItem(time = '', activity = '') {
            scheduleCounter++;
            const div = document.createElement('div');
            div.className = 'row mb-2 schedule-row';
            div.innerHTML = `
            <div class="col-5">
                <input type="text" class="form-control" name="schedule_time[]" placeholder="الوقت" value="${time}">
            </div>
            <div class="col-6">
                <input type="text" class="form-control" name="schedule_activity[]" placeholder="النشاط" value="${activity}">
            </div>
            <div class="col-1">
                <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.schedule-row').remove()">×</button>
            </div>
        `;
            document.getElementById('scheduleItems').appendChild(div);
        }

        // Recall the program that loads the page
        window.onload = function () {
            <?php if (!empty($existingSchedule)): ?>
                <?php foreach ($existingSchedule as $item): ?>
                    addScheduleItem('<?= addslashes($item['time']) ?>', '<?= addslashes($item['activity']) ?>');
                <?php endforeach; ?>
            <?php endif; ?>
        };

        // Dark mode toggle
        document.getElementById('mode-toggle').addEventListener('click', function () {
            document.body.classList.toggle('dark-mode');
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>