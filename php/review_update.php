<?php
/* ============================================================
   파일명 : review_update.php
   기능   : 사용자 리뷰 수정 처리
   설명   : 수정 요청된 리뷰가 본인 작성 여부를 확인한 뒤,
            평점과 코멘트를 갱신하고 평균 평점을 다시 계산한다.
============================================================ */

include 'db_connect.php';
include 'rating_utils.php';
session_start();

$reviewId = $_POST['review_id'] ?? 0;
$bakeryId = $_POST['bakery_id'] ?? 0;
$rating   = $_POST['rating'] ?? 0;
$comment  = $_POST['comment'] ?? '';

// 1. 필수 입력값 검사
if (!$reviewId || !$bakeryId || !$rating || !$comment) {
    echo "<script>alert('입력이 부족합니다.'); history.back();</script>";
    exit;
}

// 2. 본인 리뷰인지 확인
$sqlCheck = "SELECT user_id FROM reviews WHERE id = $reviewId";
$result = $conn->query($sqlCheck);
$row = $result->fetch_assoc();

if ($row['user_id'] != $_SESSION['user']['id']) {
    echo "<script>alert('본인 리뷰만 수정할 수 있습니다.'); history.back();</script>";
    exit;
}

// 3. 리뷰 업데이트
$sql = "
    UPDATE reviews
    SET rating = $rating, comment = '$comment'
    WHERE id = $reviewId
";
$conn->query($sql);

// 4. 평균 평점 업데이트
update_average_rating($bakeryId);

// 5. 완료 메시지 후 상세 페이지 이동
echo "<script>
        alert('리뷰가 수정되었습니다.');
        window.location.href = '../pages/bakery_detail.php?id=$bakeryId';
      </script>";
exit;
?>
