<?php
/* ============================================================
   파일명 : get_review.php
   기능   : 특정 빵집의 리뷰 목록을 JSON으로 반환
   설명   : bakery_id로 리뷰를 조회하고, 작성자 이름(users 테이블)
            과 함께 최신순으로 정렬하여 JSON 형태로 제공한다.
============================================================ */

include 'db_connect.php';

// 1. GET으로 bakery_id 받기
$bakeryId = $_GET['bakery_id'] ?? '';

if (!$bakeryId || !is_numeric($bakeryId)) {
    echo json_encode(["error" => "invalid_id"]);
    exit;
}

// 2. 리뷰 + 작성자 이름 JOIN 조회
$sql = "
    SELECT r.id, r.user_id, r.rating, r.comment, r.created_at, u.name
    FROM reviews r
    INNER JOIN users u ON r.user_id = u.id
    WHERE r.bakery_id = $bakeryId
    ORDER BY r.created_at DESC
";

$result = $conn->query($sql);

$reviews = [];

// 배열 형태로 정리
while ($row = $result->fetch_assoc()) {
    $reviews[] = [
        "id"         => (int)$row['id'],
        "user_id"    => (int)$row['user_id'],
        "user_name"  => $row['name'],
        "rating"     => (int)$row['rating'],
        "comment"    => $row['comment'],
        "created_at" => $row['created_at']
    ];
}

// 3. JSON 반환
header("Content-Type: application/json; charset=utf-8");
echo json_encode($reviews, JSON_UNESCAPED_UNICODE);
?>
