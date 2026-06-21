<?php
/* ============================================================
   파일명 : review_edit.php
   기능   : 사용자가 작성한 기존 리뷰 수정 페이지
   설명   :
      - GET으로 전달된 review_id 기반 리뷰 조회
      - 로그인 사용자 여부 확인
      - 리뷰 작성자와 로그인 사용자가 동일한지 검증
      - 기존 리뷰 내용 및 평점을 수정할 수 있는 폼 제공
      - 수정 요청은 review_update.php에서 처리
============================================================ */

include '../php/db_connect.php';
session_start();

// ---------------------------------------------------------
// 1. GET 파라미터 존재 여부 확인
// ---------------------------------------------------------
$reviewId = $_GET['review_id'] ?? 0;

// ---------------------------------------------------------
// 2. 로그인 여부 검증
// ---------------------------------------------------------
if (!isset($_SESSION['user'])) {
    echo "<script>alert('로그인이 필요합니다.'); location.href='login.html';</script>";
    exit;
}

// ---------------------------------------------------------
// 3. 리뷰 정보 조회
//    - reviews r
//    - bakeries b 와 JOIN하여 빵집 이름 함께 가져옴
// ---------------------------------------------------------
$sql = "
    SELECT r.*, b.name AS bakery_name
    FROM reviews r
    JOIN bakeries b ON r.bakery_id = b.id
    WHERE r.id = $reviewId
";
$review = $conn->query($sql)->fetch_assoc();

// 해당 리뷰 존재 여부 체크
if (!$review) {
    echo "<script>alert('리뷰를 찾을 수 없습니다.'); history.back();</script>";
    exit;
}

// ---------------------------------------------------------
// 4. 작성자 본인 확인 (리뷰 주인만 수정 가능)
// ---------------------------------------------------------
if ($review['user_id'] != $_SESSION['user']['id']) {
    echo "<script>alert('본인 리뷰만 수정할 수 있습니다.'); history.back();</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <title>리뷰 수정 - 빵지순례 🍞</title>

    <!-- Bootstrap / CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/review_edit.css">
</head>

<body>

    <!-- ============================================================
         [리뷰 수정 컨테이너]
         기존 작성한 리뷰 내용을 가져와 편집 가능하도록 제공
    ============================================================= -->
    <div class="edit-container">
        <h3>리뷰 수정: <?= htmlspecialchars($review['bakery_name']) ?></h3>

        <!-- ---------------------------------------------------------
             5. 리뷰 수정 폼
             - hidden: review_id, bakery_id (업데이트에 필요)
             - rating: 기존 선택 유지
             - comment: 기존 텍스트 유지
        ----------------------------------------------------------- -->
        <form method="POST" action="../php/review_update.php">

            <!-- 리뷰 기본 정보 전달 -->
            <input type="hidden" name="review_id" value="<?= $reviewId ?>">
            <input type="hidden" name="bakery_id" value="<?= $review['bakery_id'] ?>">

            <!-- 평점 선택 -->
            <div class="mb-3">
                <label class="form-label">평점</label>
                <select class="form-select" name="rating" required>
                    <option value="5" <?= $review['rating'] == 5 ? 'selected' : '' ?>>⭐⭐⭐⭐⭐</option>
                    <option value="4" <?= $review['rating'] == 4 ? 'selected' : '' ?>>⭐⭐⭐⭐</option>
                    <option value="3" <?= $review['rating'] == 3 ? 'selected' : '' ?>>⭐⭐⭐</option>
                    <option value="2" <?= $review['rating'] == 2 ? 'selected' : '' ?>>⭐⭐</option>
                    <option value="1" <?= $review['rating'] == 1 ? 'selected' : '' ?>>⭐</option>
                </select>
            </div>

            <!-- 리뷰 내용 입력 -->
            <div class="mb-3">
                <label class="form-label">리뷰 내용</label>
                <textarea class="form-control" name="comment" rows="4" required>
<?= htmlspecialchars($review['comment']) ?>
                </textarea>
            </div>

            <!-- 수정 제출 -->
            <button class="btn btn-warning w-100">수정 완료</button>
        </form>
    </div>

</body>

</html>