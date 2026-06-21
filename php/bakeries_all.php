<?php
/* ============================================================
   파일명 : bakeries_all.php
   기능   : 모든 빵집 데이터를 JSON 형식으로 반환
   설명   : bakeries 테이블 전체 레코드를 조회해  
            AJAX/JS 요청에 응답하는 API 역할을 한다.
============================================================ */

include 'db_connect.php';
header("Content-Type: application/json");

// 모든 빵집 정보 조회
$sql = "SELECT * FROM bakeries ORDER BY id ASC";
$result = $conn->query($sql);

$list = [];

// 조회된 모든 행을 배열에 담기
while ($row = $result->fetch_assoc()) {
    $list[] = $row;
}

// JSON 형태로 반환
echo json_encode($list);
?>
