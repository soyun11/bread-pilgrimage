<?php
/* ============================================================
   파일명 : review_form.php
   기능   : 선택한 빵집에 대한 리뷰 작성 폼 출력
   설명   : 로그인 사용자만 접근 가능하며, 빵집 정보 조회 후
            리뷰 평점·내용 입력 폼을 제공한다.
============================================================ */

include '../php/db_connect.php';
session_start();

$bakeryId = $_GET['bakery_id'] ?? 0;

// 로그인 확인
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit;
}

// 빵집 정보 조회
$sql = "SELECT * FROM bakeries WHERE id = $bakeryId";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<script>alert('존재하지 않는 빵집입니다.'); history.back();</script>";
    exit;
}

$bakery = $result->fetch_assoc();
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <title>리뷰 작성 - 빵지순례 🍞</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/review_form.css">
</head>

<body>

    <!-- 네비게이션 -->
    <nav class="navbar navbar-expand-lg navbar-light" style="background-color:#f5b041;">
        <div class="container-fluid">
            <a class="navbar-brand text-white fw-bold" href="../index.php">🍞 빵지순례</a>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link text-white" href="favorites.php">즐겨찾기</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="mypage.php"><?= htmlspecialchars($user['name']) ?></a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="../php/logout.php">로그아웃</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header>
        <h1><i class="fa-solid fa-pen-to-square me-2"></i>리뷰 작성</h1>
    </header>

    <div class="review-container">
        <h4 class="text-center mb-4">🍞 <?= htmlspecialchars($bakery['name']) ?></h4>

        <!-- 리뷰 작성 폼 -->
        <form id="reviewForm" method="POST" action="../php/review_insert.php">
            
            <!-- 고정 정보 -->
            <input type="hidden" name="bakery_id" value="<?= $bakeryId ?>">
            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">

            <div class="mb-3">
                <label class="form-label">작성자</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">평점</label>
                <select class="form-select" name="rating" required>
                    <option value="">평점 선택</option>
                    <option value="5">⭐⭐⭐⭐⭐ 매우 만족</option>
                    <option value="4">⭐⭐⭐⭐ 만족</option>
                    <option value="3">⭐⭐⭐ 보통</option>
                    <option value="2">⭐⭐ 불만족</option>
                    <option value="1">⭐ 매우 불만족</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">리뷰 내용</label>
                <textarea class="form-control" name="comment" rows="4" required></textarea>
            </div>

            <button type="submit" class="btn btn-warning w-100 mb-3">리뷰 등록</button>

            <a href="bakery_detail.php?id=<?= $bakeryId ?>" class="btn btn-outline-secondary w-100">
                ← 돌아가기
            </a>
        </form>
    </div>

    <script src="../js/review_form.js"></script>
</body>
</html>
