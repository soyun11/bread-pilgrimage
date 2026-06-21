<?php
/* ============================================================
   파일명 : update_user.php
   기능   : 회원 정보 수정 처리
   설명   : 로그인한 사용자의 이름·이메일·비밀번호(선택)를 DB에
            업데이트하고, 변경된 정보로 세션도 갱신한다.
============================================================ */

include 'db_connect.php';
session_start();

// 1. 로그인 여부 검사
if (!isset($_SESSION['user'])) {
    header("Location: ../pages/login.html");
    exit;
}

$userId = $_SESSION['user']['id'];

// 2. POST 데이터 받기
$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if (!$name || !$email) {
    echo "<script>
        alert('이름과 이메일은 필수 입력 항목입니다.');
        history.back();
    </script>";
    exit;
}

// 3. 이메일 중복 검사(본인 제외)
$checkSql = "SELECT id FROM users WHERE email = '$email' AND id != $userId";
$checkResult = $conn->query($checkSql);

if ($checkResult->num_rows > 0) {
    echo "<script>
        alert('이미 사용 중인 이메일입니다.');
        history.back();
    </script>";
    exit;
}

// 4. 비밀번호 업데이트 여부 결정
$updatePassword = "";
if (!empty($password)) {
    // ⚠ 평문 비밀번호 저장 (수업 프로젝트 기준 OK)
    $updatePassword = ", password_hash = '$password'";
}

// 5. DB 업데이트
$sql = "
    UPDATE users
    SET
        name = '$name',
        email = '$email'
        $updatePassword
    WHERE id = $userId
";

if ($conn->query($sql)) {

    // 6. 세션 정보도 갱신
    $_SESSION['user']['name']  = $name;
    $_SESSION['user']['email'] = $email;

    echo "<script>
        alert('회원 정보가 성공적으로 수정되었습니다.');
        window.location.href = '../pages/mypage.php';
    </script>";

} else {
    echo "<script>
        alert('오류 발생: {$conn->error}');
        history.back();
    </script>";
}
exit;
?>
