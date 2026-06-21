<?php
/* ============================================================
   파일명 : review_delete.php
   기능   : 사용자 리뷰 삭제 처리
   설명   : 삭제 요청된 리뷰가 로그인한 사용자의 것인지 확인한 뒤,
            리뷰를 삭제하고 해당 빵집의 평균 평점을 재계산한다.
============================================================ */

include 'db_connect.php';
include 'rating_utils.php';
session_start();

$reviewId = $_GET['review_id'] ?? 0;
$bakeryId = $_GET['bakery_id'] ?? 0;

// 1. 본인 리뷰인지 확인
$sqlCheck = "SELECT user_id FROM reviews WHERE id = $reviewId";
$result = $conn->query($sqlCheck);
$row = $result->fetch_assoc();

if ($row['user_id'] != $_SESSION['user']['id']) {
    echo "<script>alert('본인 리뷰만 삭제할 수 있습니다.'); history.back();</script>";
    exit;
}

// 2. 리뷰 삭제
$conn->query("DELETE FROM reviews WHERE id = $reviewId");

// 3. 평균 평점 업데이트
update_average_rating($bakeryId);

// 4. 완료 알림 후 상세 페이지로 이동
echo "<script>
        alert('리뷰가 삭제되었습니다.');
        window.location.href = '../pages/bakery_detail.php?id=$bakeryId';
      </script>";
exit;
?>
