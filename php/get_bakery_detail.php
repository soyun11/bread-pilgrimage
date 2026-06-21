<?php
/* ============================================================
   파일명 : get_bakery_detail.php
   기능   : 단일 빵집 상세 정보 JSON 반환
   설명   : GET으로 전달된 id값으로 빵집 정보를 조회하여
            지도, 상세 페이지 등에서 사용하도록 JSON 형태로 제공한다.
============================================================ */

include 'db_connect.php';

// 1. GET으로 bakery_id 받기
$bakeryId = $_GET['id'] ?? '';

if (!$bakeryId || !is_numeric($bakeryId)) {
    echo json_encode(["error" => "invalid_id"]);
    exit;
}

// 2. 단일 빵집 조회
$sql = "SELECT * FROM bakeries WHERE id = $bakeryId LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo json_encode(["error" => "not_found"]);
    exit;
}

$row = $result->fetch_assoc();

// 3. JSON 데이터 생성
$data = [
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

// 4. JSON 출력
header("Content-Type: application/json; charset=utf-8");
echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>
