<?php
/* ============================================================
   파일명 : favorites.php
   기능   : 로그인한 사용자의 즐겨찾기 목록 페이지
   설명   :
       - PHP 세션을 통해 현재 로그인한 사용자 ID 확인
       - 즐겨찾기 데이터는 DB가 아닌 localStorage 기반으로 관리
       - JS(favorites.js)가 localStorage에서 즐겨찾기 목록을 읽어
         HTML 카드 요소를 동적으로 생성하여 화면에 출력
============================================================ */

session_start();

// ------------------------------
// 1. 로그인 유저 정보 확인
// ------------------------------
// 세션 내 사용자 정보에서 userId 추출 (없으면 0)
$userId = $_SESSION['user']['id'] ?? 0;
?>

<!DOCTYPE html>
<html lang="ko">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>즐겨찾기 - 빵지순례 🍞</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- 즐겨찾기 페이지 전용 CSS -->
  <link rel="stylesheet" href="../css/favorites.css">
</head>

<!-- 
  data-userid 속성은 JS(favorites.js)에서 
  사용자별 localStorage key를 구성하는 데 사용됨.
-->
<body data-userid="<?= $userId ?>">

  <!-- ============================================================
       [네비게이션 바]
       - 메인 페이지로 이동할 수 있는 최소한의 UI만 배치
============================================================ -->
  <nav class="navbar navbar-expand-lg navbar-light" style="background-color:#f5b041;">
    <div class="container-fluid">

      <!-- 로고 + 홈 이동 -->
      <a class="navbar-brand text-white fw-bold" href="../index.php">
        🍞 빵지순례
      </a>

      <!-- 반응형 메뉴 버튼 -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
      </button>

    </div>
  </nav>

  <!-- ============================================================
       [헤더 영역]
============================================================ -->
  <header>
    <h1><i class="fa-solid fa-heart me-2"></i>내 즐겨찾기</h1>
  </header>

  <!-- ============================================================
       [메인 콘텐츠]
       - favorites.js가 localStorage에서 즐겨찾기 목록을 가져와
         #favoritesList 내부에 동적으로 카드 요소를 생성해 삽입
============================================================ -->
  <main class="container mt-4 mb-5">

    <!-- JS에서 동적으로 빵집 카드가 들어오는 영역 -->
    <div id="favoritesList" class="row g-4 justify-content-center"></div>

    <!-- 즐겨찾기 없을 때 표시되는 안내문 (기본: 숨김 처리) -->
    <p id="emptyMessage"
       class="empty-text text-center mt-4"
       style="display:none;">
      아직 즐겨찾기한 빵집이 없습니다 💛
    </p>

  </main>

  <!-- 즐겨찾기 목록 관리 JS -->
  <script src="../js/favorites.js"></script>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
