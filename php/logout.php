<?php
/* ============================================================
   파일명 : logout.php
   기능   : 사용자 로그아웃 처리
   설명   : 서버 세션을 완전히 파기하고 관련 쿠키를 삭제한 뒤,
            클라이언트의 sessionStorage 정보를 제거하고 
            로그인 페이지로 이동시킨다.
============================================================ */

session_start();

// 1. 서버 세션 완전 삭제
$_SESSION = array();
session_unset();
session_destroy();

// 2. 세션 쿠키 제거 (보안)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}
?>
<script>
    // 3. 클라이언트 sessionStorage 일부 제거
    sessionStorage.removeItem('user');

    // 4. 로그인 페이지로 이동
    window.location.href = "../pages/login.html";
</script>
