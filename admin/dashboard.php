<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';

// دالة مساعدة للصورة
function getImageUrl($image)
{
    if (empty($image)) {
        return '../assets/img/default_event.jpg';
    }
    if (strpos($image, 'http://') === 0 || strpos($image, 'https://') === 0) {
        return $image;
    }
    return '../assets/img/' . $image;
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

$delete_message = '';
if (isset($_GET['deleted'])) {
    $delete_message = 'تم حذف الفعالية بنجاح.';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | إدارة الفعاليات</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        .dashboard-container {
            max-width: 1200px;
            margin: 30px auto;
        }

        .table img {
            width: 60px;
            height: 40px;
            object-fit: cover;
            border-radius: 6px;
        }

        .btn-action {
            margin: 0 3px;
        }

        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .badge-category {
            background-color: #e9ecef;
            color: #2c3e50;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        /* Dark Mode Styles */
        body.dark-mode {
            background-color: #121212;
            color: #f8f8f8;
        }

        body.dark-mode .dashboard-container {
            background-color: transparent;
        }

        body.dark-mode .table {
            color: #f8f8f8;
        }

        body.dark-mode .table thead.table-dark {
            background-color: #1e1e1e !important;
        }

        body.dark-mode .table tbody tr {
            background-color: #1c1c1c;
            color: #f0f0f0;
            border-color: #2e2e2e;
        }

        body.dark-mode .table tbody tr:hover {
            background-color: #2a2a2a;
        }

        body.dark-mode .badge-category {
            background-color: #2c2c2c;
            color: #f0f0f0;
        }

        body.dark-mode .alert-success {
            background-color: #1e3a2a;
            color: #d4edda;
            border-color: #2e4a3a;
        }

        body.dark-mode .btn-outline-primary {
            color: #2078a1;
            border-color: #2078a1;
        }

        body.dark-mode .btn-outline-primary:hover {
            background-color: #2078a1;
            color: white;
        }

        body.dark-mode .btn-outline-danger {
            color: #dc3545;
            border-color: #dc3545;
        }

        body.dark-mode .btn-outline-danger:hover {
            background-color: #dc3545;
            color: white;
        }

        body.dark-mode .btn-success {
            background-color: #198754;
            border-color: #198754;
        }

        body.dark-mode .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #000;
        }

        body.dark-mode .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        body.dark-mode #mode-toggle {
            background-color: #2078a1;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container dashboard-container">
        <div class="header-actions">
            <h2>📋 لوحة تحكم الفعاليات</h2>
            <div>
                <a href="add_event.php" class="btn btn-success">➕ إضافة فعالية جديدة</a>
                <a href="../index.php" class="btn btn-outline-primary">🏠 عرض الموقع</a>
                <a href="logout.php" class="btn btn-outline-danger">🚪 تسجيل الخروج</a>
            </div>
        </div>

        <?php if ($delete_message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $delete_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>الصورة</th>
                        <th>العنوان</th>
                        <th>التصنيف</th>
                        <th>التاريخ</th>
                        <th>المكان</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($events)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4">لا توجد فعاليات حالياً.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($events as $index => $event): ?>
                            <?php
                            $eventDate = strtotime($event['event_date']);
                            $today = strtotime(date('Y-m-d'));
                            $status = ($eventDate >= $today) ? 'قادمة' : 'منتهية';
                            $statusClass = ($eventDate >= $today) ? 'success' : 'secondary';
                            ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <img src="<?= getImageUrl($event['image']) ?>"
                                        alt="<?= htmlspecialchars($event['title']) ?>"
                                        onerror="this.src='../assets/img/default_event.jpg'">
                                </td>
                                <td><?= htmlspecialchars($event['title']) ?></td>
                                <td>
                                    <span class="badge-category"><?= htmlspecialchars($event['category'] ?? 'عام') ?></span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($event['event_date'])) ?></td>
                                <td><?= htmlspecialchars($event['location']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $statusClass ?>"><?= $status ?></span>
                                </td>
                                <td>
                                    <a href="edit_event.php?id=<?= $event['id'] ?>" class="btn btn-sm btn-warning btn-action">✏️
                                        تعديل</a>
                                    <a href="delete_event.php?id=<?= $event['id'] ?>" class="btn btn-sm btn-danger btn-action"
                                        onclick="return confirm('هل أنت متأكد من حذف هذه الفعالية؟')">🗑️ حذف</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="dark-mode-toggle">
        <button id="mode-toggle" class="btn btn-outline-light position-fixed bottom-0 end-0 m-3 rounded-pill">🌓 وضع
            داكن</button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('mode-toggle').addEventListener('click', function () {
            document.body.classList.toggle('dark-mode');
        });
    </script>
</body>

</html>
<?php $conn->close(); ?>