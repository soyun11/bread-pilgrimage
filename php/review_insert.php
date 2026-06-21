<?php
/* ============================================================
   파일명 : review_insert.php
   기능   : 사용자 리뷰 등록 처리
   설명   : 전달받은 평점과 코멘트를 reviews 테이블에 저장하고,
            등록 완료 후 해당 빵집 상세 페이지로 이동시킨다.
============================================================ */

include 'db_connect.php';
include 'rating_utils.php'; //평균 업데이트 함수 추가
session_start();

$bakeryId = $_POST['bakery_id'] ?? 0;
$userId   = $_POST['user_id'] ?? 0;
$rating   = $_POST['rating'] ?? 0;
$comment  = $_POST['comment'] ?? '';

// 1. 필수 입력값 검증
if (!$bakeryId || !$userId || !$rating || !$comment) {
    echo "<script>alert('모든 항목을 입력해주세요.'); history.back();</script>";
    exit;
}

// 2. 리뷰 저장
$sql = "INSERT INTO reviews (user_id, bakery_id, rating, comment)
        VALUES ($userId, $bakeryId, $rating, '$comment')";

if ($conn->query($sql)) {
    
    // 성공 → 상세 페이지 이동
    echo "<script>
        alert('리뷰가 등록되었습니다!');
        window.location.href = '../pages/bakery_detail.php?id=$bakeryId';
    </script>";
} else {
    // 실패 → 오류 표시
    echo "<script>
        alert('오류 발생: {$conn->error}');
        history.back();
    </script>";
}
?>
