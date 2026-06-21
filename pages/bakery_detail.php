<?php
/* ============================================================
   파일명 : bakery_detail.php
   기능   : 선택된 빵집의 상세 정보 조회 및 리뷰 목록 출력 페이지
   설명   :
       - GET 파라미터로 전달된 bakery_id 기반 빵집 정보 조회
       - 해당 빵집 리뷰 목록 출력
       - 로그인 상태에 따라 리뷰 작성 버튼/마이페이지/로그아웃 표시
       - 즐겨찾기 기능을 위한 버튼 렌더링
============================================================ */

include '../php/db_connect.php';  // DB 연결
session_start();                  // 세션 시작 (로그인 유저 확인)

// ------------------------------
// 1. GET 파라미터(빵집 ID) 유효성 검사
// ------------------------------
$bakeryId = $_GET['id'] ?? 0;   // id가 없으면 0으로 처리

if ($bakeryId == 0) {
    // ID가 없거나 잘못 전달된 경우 뒤로 이동
    echo "<script>alert('잘못된 접근입니다.'); history.back();</script>";
    exit;
}

// ------------------------------
// 2. 빵집 정보 조회
// ------------------------------
// 단일 빵집 정보를 id 기준으로 조회
$sql = "SELECT * FROM bakeries WHERE id = $bakeryId";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    // 존재하지 않는 ID일 경우
    echo "<script>alert('해당 빵집을 찾을 수 없습니다.'); history.back();</script>";
    exit;
}

$bakery = $result->fetch_assoc();  // 조회된 빵집 정보 배열

// ------------------------------
// 3. 해당 빵집 리뷰 목록 조회
// ------------------------------
// reviews 테이블 + users 테이블 조인하여 작성자 이름 포함 조회
$reviewSql = "
    SELECT r.*, u.name AS username 
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    WHERE r.bakery_id = $bakeryId
    ORDER BY r.id DESC
";

$reviewResult = $conn->query($reviewSql);

// ------------------------------
// 4. 로그인 사용자 정보
// ------------------------------
$user = $_SESSION['user'] ?? null;   // 로그인 안 된 경우 null
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8" />
    <title><?= htmlspecialchars($bakery['name']) ?> - 빵지순례 🍞</title>

    <!-- Bootstrap / Icon / CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/bakery_detail.css">
</head>

<!--수정한 부분-->
<body data-userid="<?= $user['id'] ?? 0 ?>">

<!-- ============================================================
     [Header 영역] — 내비게이션 바
============================================================ -->
<nav class="navbar navbar-expand bg-warning">
    <div class="container">
        <a class="navbar-brand" href="../index.php">
            <i class="fa-solid fa-bread-slice me-1"></i>빵지순례
        </a>

        <!-- 로그인 상태에 따라 메뉴 구성 -->
        <div class="collapse navbar-collapse justify-content-end">
            <ul class="navbar-nav">

                <!-- 즐겨찾기 페이지 이동 -->
                <li class="nav-item">
                    <a href="favorites.php" class="nav-link">
                        <i class="fa-solid fa-heart me-1"></i>즐겨찾기
                    </a>
                </li>

                <?php if ($user): ?>
                    <!-- 로그인한 경우: 마이페이지 / 로그아웃 -->
                    <li class="nav-item">
                        <a class="nav-link" href="mypage.php">
                            <i class="fa-solid fa-user"></i> <?= $user['name'] ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../php/logout.php">
                            <i class="fa-solid fa-right-from-bracket"></i> 로그아웃
                        </a>
                    </li>
                <?php else: ?>
                    <!-- 비로그인: 로그인 링크 -->
                    <li class="nav-item">
                        <a href="login.html" class="nav-link">
                            <i class="fa-solid fa-user"></i> 로그인
                        </a>
                    </li>
                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>

<!-- ============================================================
     [메인 컨텐츠] — 빵집 정보 + 리뷰 목록
============================================================ -->
<main class="container mt-4 mb-5">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="../index.php">홈</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($bakery['name']) ?></li>
        </ol>
    </nav>

    <!-- ------------------------------
         5. 빵집 상세 정보 출력
    ------------------------------- -->
    <div class="row mb-4">
        <!-- 왼쪽: 대표 이미지 -->
        <div class="col-md-6">
            <img src="<?= $bakery['image_url'] ?: 'https://placehold.co/600x400' ?>"
                 class="img-fluid bakery-img"
                 alt="<?= htmlspecialchars($bakery['name']) ?> 대표 이미지">
        </div>

        <!-- 오른쪽: 빵집 상세 텍스트 정보 -->
        <div class="col-md-6 bakery-info">
            <div class="d-flex align-items-center justify-content-between">
                <h2><?= htmlspecialchars($bakery['name']) ?></h2>

                <!-- 즐겨찾기 버튼 (js에서 localStorage 처리) -->
                <button id="favBtn" class="favorite-btn" data-id="<?= $bakeryId ?>"> <!--수정한 부분: bakeryid->bakeryId-->
                    <i class="fa-regular fa-heart"></i>
                </button>
            </div>

            <p class="text-muted">📍 <?= htmlspecialchars($bakery['address']) ?></p>
            <p>⭐ <strong><?= $bakery['avg_rating'] ?> / 5.0</strong></p>
            <p>🥐 대표 메뉴: <?= htmlspecialchars($bakery['main_menu']) ?></p>

            <button class="btn btn-outline-secondary btn-sm" onclick="location.href='../index.php'">
                ← 목록으로
            </button>
        </div>
    </div>

    <!-- ------------------------------
         6. 사용자 리뷰 출력
    ------------------------------- -->
    <section class="review-section">
        <h4 class="mb-3">🗨️ 사용자 리뷰</h4>

        <?php if ($reviewResult->num_rows > 0): ?>
            <?php while ($row = $reviewResult->fetch_assoc()): ?>
                <!-- 리뷰 카드 -->
                <div class="review-card" data-user="<?= htmlspecialchars($row['username']) ?>">

                    <!-- 리뷰 수정/삭제 아이콘 -->
                    <div class="review-actions">
                        <a href="../pages/review_edit.php?review_id=<?= $row['id'] ?>" class="text-warning">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>

                        <a href="../php/review_delete.php?review_id=<?= $row['id'] ?>&bakery_id=<?= $bakeryId ?>"
                           class="text-danger">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </div>

                    <!-- 리뷰 작성자 + 별점 -->
                    <p class="review-user">
                        <?= htmlspecialchars($row['username']) ?>
                        <?= str_repeat("⭐", $row['rating']) ?>
                    </p>

                    <!-- 리뷰 내용 -->
                    <p><?= nl2br(htmlspecialchars($row['comment'])) ?></p>
                </div>
            <?php endwhile; ?>

        <?php else: ?>
            <!-- 리뷰 0개일 경우 -->
            <p class="text-muted">아직 등록된 리뷰가 없습니다.</p>
        <?php endif; ?>

        <!-- 리뷰 작성 버튼 -->
        <div class="mt-3 d-flex justify-content-end">
            <button class="btn btn-warning btn-sm"
                    onclick="location.href='review_form.php?bakery_id=<?= $bakeryId ?>'">
                <i class="fa-solid fa-pen"></i> 리뷰 작성하기
            </button>
        </div>
    </section>
</main>

<!-- 즐겨찾기 로직 JS -->
<script src="../js/bakery_detail.js"></script>
</body>
</html>
