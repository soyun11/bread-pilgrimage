<?php
/* ============================================================
   파일명 : login_check.php
   기능   : 로그인 인증 처리
   설명   : 이메일·비밀번호를 확인하고 세션 생성 후,
            비로그인 상태에서 저장된 즐겨찾기(localStorage 0번)를
            로그인 사용자 ID로 이전한 뒤 메인 페이지로 이동한다.
============================================================ */

include 'db_connect.php';
session_start();

// 1. 입력값 확인
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if (!$email || !$password) {
    echo "<script>alert('이메일과 비밀번호를 입력하세요.'); history.back();</script>";
    exit;
}

// 2. 사용자 조회
$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo "<script>alert('존재하지 않는 이메일입니다.'); history.back();</script>";
    exit;
}

$user = $result->fetch_assoc();

// 3. 비밀번호 확인 (※ 평문 비교 방식)
if ($password !== $user['password_hash']) {
    echo "<script>alert('비밀번호가 올바르지 않습니다.'); history.back();</script>";
    exit;
}

// 4. 세션 생성 (로그인 처리)
$_SESSION['user'] = [
    "id" => $user['id'],
    "email" => $user['email'],
    "name" => $user['name']
];

$userId = $user['id'];

// 5. localStorage 즐겨찾기 이전 (guest → user)
echo "<script>
    let guestFav = JSON.parse(localStorage.getItem('favorites_user_0') || '[]');
    let userFavKey = 'favorites_user_$userId';

    // 사용자 기존 favorites
    let userFav = JSON.parse(localStorage.getItem(userFavKey) || '[]');

    // 병합(중복 제거 포함)
    let merged = Array.from(new Set([...userFav, ...guestFav]));

    // 사용자 favorites 갱신
    localStorage.setItem(userFavKey, JSON.stringify(merged));

    // guest(0번) favorites 삭제
    localStorage.removeItem('favorites_user_0');

    window.location.href = '../index.php';
</script>";

exit;
?>
