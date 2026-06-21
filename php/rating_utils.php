<?php
/* ============================================================
   파일명 : rating_utils.php
   기능   : 평균 평점 계산 및 업데이트 유틸 함수
   설명   : 특정 bakery_id의 리뷰 평점을 평균 내어
            bakeries 테이블의 avg_rating 값을 갱신한다.
============================================================ */

include 'db_connect.php';

// bakery_id 기준 평균 평점 업데이트 함수
function update_average_rating($bakeryId)
{
    global $conn;

    // 1. 해당 빵집 리뷰 평균 계산
    $sql = "SELECT AVG(rating) AS avg_rating FROM reviews WHERE bakery_id = $bakeryId";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    // 값이 없으면 0, 있으면 소수점 한 자리 반올림
    $avg = $row['avg_rating'] ? round($row['avg_rating'], 1) : 0;

    // 2. bakeries 테이블 avg_rating 갱신
    $updateSql = "UPDATE bakeries SET avg_rating = $avg WHERE id = $bakeryId";
    $conn->query($updateSql);
    
   
}
?>
