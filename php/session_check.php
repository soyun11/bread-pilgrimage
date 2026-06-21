<?php
/* ============================================================
   파일명 : session_check.php
   기능   : 사용자 로그인 상태 확인
   설명   : PHP 세션을 확인하여 로그인 여부를 JSON 형태로 반환한다.
            (JS에서 비동기적으로 로그인 상태 체크할 때 사용)
============================================================ */

session_start();

// 로그인 여부 확인 후 JSON 반환
if (isset($_SESSION['user'])) {
    echo json_encode([
        "status" => "logged_in",
        "user"   => $_SESSION['user']
    ]);
} else {
    echo json_encode([
        "status" => "not_logged_in"
    ]);
}
?>
