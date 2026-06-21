<?php
/* ============================================================
   파일명 : db_connect.php
   기능   : MySQL 데이터베이스 연결 설정
   설명   : XAMPP 환경 기준의 DB 접속 정보를 사용하여  
            mysqli로 DB 연결 객체를 생성한다.
============================================================ */

// DB 접속 정보
$host = "127.0.0.1";
$user = "root";
$pass = "";             // XAMPP 기본 비밀번호 없음
$dbname = "bread_pilgrimage";
$port = 3307;           // 변경한 MySQL 포트

// MySQL 연결
$conn = new mysqli($host, $user, $pass, $dbname, $port);

// 연결 오류 처리
if ($conn->connect_error) {
    die("DB 연결 실패: " . $conn->connect_error);
}
?>
