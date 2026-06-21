<?php
/* ============================================================
   파일명 : mypage.php
   기능   : 로그인한 사용자의 정보 수정 페이지
   설명   :
       - 세션으로 로그인 여부 확인
       - 사용자 이름 변경, 비밀번호 변경 기능 제공
       - 이메일은 변경 불가(readonly)
       - update_user.php에서 실제 DB 업데이트 진행
============================================================ */

session_start();

// ---------------------------------------------------------
// 1. 로그인 여부 체크
// ---------------------------------------------------------
// 인증 안 된 상태라면 로그인 페이지로 이동
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit;
}

// 세션에 저장된 사용자 정보 (name, email, id 등)
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <title>내 정보 수정 - 빵지순례 🍞</title>

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background-color: #fffdf9;
            font-family: 'Noto Sans KR', sans-serif;
        }
    </style>
</head>

<body>

<!-- ============================================================
     [네비게이션 바: 최소한의 정보 + 즐겨찾기/로그아웃 메뉴]
============================================================ -->
<nav class="navbar" style="background-color:#f5b041; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
    <div class="container d-flex justify-content-between align-items-center flex-wrap">
        
        <!-- 메인 페이지 이동 -->
        <a class="navbar-brand text-white fw-bold" href="../index.php">
            <i class="fa-solid fa-bread-slice me-1"></i>빵지순례
        </a>

        <!-- 우측 메뉴 -->
        <ul class="navbar-nav flex-row gap-3">
            <li class="nav-item">
                <a href="favorites.php" class="nav-link text-white fw-semibold">
                    <i class="fa-solid fa-heart me-1"></i>즐겨찾기
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white fw-semibold" href="../php/logout.php">
                    <i class="fa-solid fa-right-from-bracket me-1"></i>로그아웃
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- ============================================================
     [메인: 사용자 정보 수정 폼]
============================================================ -->
<div class="container mt-5" style="max-width:500px;">
    
    <!-- 제목 -->
    <h3 class="text-center text-warning fw-bold mb-4">
        <i class="fa-solid fa-user-gear me-2"></i>내 정보 수정
    </h3>

    <!-- ---------------------------------------------------------
         2. 사용자 정보 수정 폼
         - 이름 변경 가능
         - 이메일은 변경 불가 (readonly)
         - 비밀번호는 입력한 경우에만 변경됨
    ---------------------------------------------------------- -->
    <form action="../php/update_user.php" method="POST">

        <!-- 이름 수정 -->
        <div class="mb-3">
            <label class="form-label">이름</label>
            <input type="text"
                   class="form-control"
                   name="name"
                   value="<?= htmlspecialchars($user['name']) ?>"
                   required>
        </div>

        <!-- 이메일 (고정값, 변경 불가) -->
        <div class="mb-3">
            <label class="form-label">이메일</label>
            <input type="email"
                   class="form-control"
                   name="email"
                   value="<?= htmlspecialchars($user['email']) ?>"
                   readonly>
        </div>

        <!-- 새 비밀번호 입력 -->
        <div class="mb-3">
            <label class="form-label">새 비밀번호</label>
            <input type="password"
                   class="form-control"
                   name="password"
                   placeholder="변경할 경우에만 입력하세요 (평문 저장 주의)">
        </div>

        <!-- 제출 버튼 -->
        <button type="submit" class="btn btn-warning w-100 fw-semibold">
            정보 수정
        </button>
    </form>
</div>

</body>
</html>
