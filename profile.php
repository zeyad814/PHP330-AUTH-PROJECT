<?php
session_start();

if(!isset($_SESSION['user']))
{
    die("Route not found | 500");
}


?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الملف الشخصي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="text-center">الملف الشخصي</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">الاسم: </label>
                            <p class="form-control-plaintext"><?= $_SESSION['user']['name'] ?></p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">البريد الإلكتروني: </label>
                            <p class="form-control-plaintext"><?= $_SESSION['user']['email'] ?></p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">رقم الهاتف:  </label>
                            <p class="form-control-plaintext"><?= $_SESSION['user']['phone'] ?></p>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="./actions/logout.php" class="btn btn-danger">تسجيل الخروج</a>
                            <a href="register.html" class="btn btn-secondary">العودة للتسجيل</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>