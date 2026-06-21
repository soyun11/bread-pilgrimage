<?php
/* ============================================================
   파일명 : register.php
   기능   : 회원가입 처리
   설명   : 이메일 중복을 검사한 뒤 사용자를 DB에 등록하고
            회원가입 완료 후 로그인 페이지로 이동시킨다.
============================================================ */

include 'db_connect.php';
session_start();

// 1. 입력값 확인
$email    = $_POST['email'] ?? '';
$name     = $_POST['name'] ?? '';
$password = $_POST['password'] ?? '';

if (!$email || !$name || !$password) {
    echo "<script>
        alert('모든 필드를 입력해주세요.');
        history.back();
    </script>";
    exit;
}

// 2. 이메일 중복 확인
$checkSql = "SELECT id FROM users WHERE email = '$email'";
$checkResult = $conn->query($checkSql);

if ($checkResult->num_rows > 0) {
    echo "<script>
        alert('이미 존재하는 이메일입니다.');
        history.back();
    </script>";
    exit;
}

// 3. DB 저장 (※ 현재 비밀번호 평문 저장됨)
$sql = "INSERT INTO users (email, password_hash, name)
        VALUES ('$email', '$password', '$name')";

if ($conn->query($sql)) {
    echo "<script>
        alert('회원가입이 완료되었습니다! 로그인 해주세요.');
        window.location.href = '../pages/login.html';
    </script>";
} else {
    echo "<script>
        alert('오류 발생: " . $conn->error . "');
        history.back();
    </script>";
}

exit;
?>
