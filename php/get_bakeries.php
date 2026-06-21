<?php
/* ============================================================
   파일명 : get_bakeries.php
   기능   : 모든 빵집 정보를 JSON 형태로 반환
   설명   : bakeries 테이블의 전체 데이터를 조회하여
            지도 표시, 즐겨찾기 목록, 상세 페이지 등에서
            사용할 수 있도록 API 데이터로 제공한다.
============================================================ */

include 'db_connect.php';

// 1. 빵집 전체 목록 조회
$sql = "SELECT * FROM bakeries ORDER BY id ASC";
$result = $conn->query($sql);

$bakeries = [];

// 조회된 데이터를 배열 형태로 정리
while ($row = $result->fetch_assoc()) {
    $bakeries[] = [
        "id"          => (int)$row['id'],
        "name"        => $row['name'],
        "address"     => $row['address'],
        "lat"         => (float)$row['lat'],
        "lng"         => (float)$row['lng'],
        "main_menu"   => $row['main_menu'],
        "image_url"   => $row['image_url'],
        "description" => $row['description'],
        "avg_rating"  => (float)$row['avg_rating']
    ];
}

// 2. JSON으로 응답
header('Content-Type: application/json');
echo json_encode($bakeries, JSON_UNESCAPED_UNICODE);
?>
