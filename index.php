<?php
/* ============================================================
   파일명 : index.php
   기능   : 빵지순례 메인 페이지 (지도 + 빵집 목록 + 검색/정렬/필터)
   설명   :
        - DB에서 전체 빵집 목록을 불러와 카드 리스트로 표시
        - Naver Maps API로 지도 초기화 및 마커 표시
        - 검색/필터/정렬 기능을 JS(index.js)로 지원
        - 사용자의 즐겨찾기(localStorage 기반) 버튼 렌더링
        - 로그인 여부에 따라 네비게이션 메뉴 변경 표시
============================================================ */

include './php/db_connect.php';
session_start();
$user = $_SESSION['user'] ?? null;
$heartClass = ""; // JS에서 실제 적용
?>

<!DOCTYPE html>
<html lang="ko">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>🍞 빵지순례 - 메뉴·위치 기반 빵집 탐색 플랫폼</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="css/index.css">
</head>

<body onload="initMap()" data-userid="<?= $user ? $user['id'] : 0 ?>">
  <!-- 상단 네비게이션 -->
  <nav class="navbar navbar-expand bg-warning">
    <div class="container d-flex justify-content-between align-items-center flex-wrap">

      <a class="navbar-brand text-white fw-bold" href="index.php">
        <i class="fa-solid fa-bread-slice me-1"></i>빵지순례
      </a>

      <ul class="navbar-nav flex-row gap-3">

        <li class="nav-item">
          <a href="pages/favorites.php" class="nav-link text-white fw-semibold">
            <i class="fa-solid fa-heart me-1"></i>즐겨찾기
          </a>
        </li>

        <?php if ($user): ?>
          <li class="nav-item">
            <span class="nav-link text-white fw-bold"
              style="background:rgba(255,255,255,.2);border-radius:8px;padding:6px 12px;">
              👩‍🍳 <?= htmlspecialchars($user['name']) ?>님
            </span>
          </li>

          <li class="nav-item">
            <a class="nav-link text-white fw-semibold" href="pages/mypage.php">
              <i class="fa-solid fa-user-gear me-1"></i>내 정보
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white fw-semibold" href="php/logout.php">
              <i class="fa-solid fa-right-from-bracket me-1"></i>로그아웃
            </a>
          </li>

        <?php else: ?>
          <li class="nav-item">
            <a href="pages/login.html" class="nav-link text-white fw-semibold">
              <i class="fa-solid fa-user me-1"></i>로그인
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>

  <!-- Hero 영역 -->
  <section class="hero">
    <h1>내 취향의 빵집, 한눈에 찾기 <i class="fa-solid fa-croissant"></i></h1>

    <p id="welcome-msg" class="text-muted" style="margin-top:-.5rem;font-weight:500;">
      로그인 후, 즐겨찾기 및 리뷰 기능을 이용할 수 있습니다.
    </p>

    <!-- 검색 영역 -->
    <div class="search-box">
      <input id="searchKeyword" class="form-control form-control-lg text-center search-input"
        placeholder="메뉴나 빵집 이름을 입력하세요">
      <button class="btn btn-warning rounded-pill fw-bold px-4" onclick="searchBakeries()">
        <i class="fa-solid fa-magnifying-glass me-1"></i> 검색
      </button>
    </div>
    <!-- 추가한 부분: 정렬 UI(요구사항 만족 위해) -->
    <!-- 정렬 UI -->
    <div class="sort-chips">
      <button class="chip" data-sort="rating">⭐ 평점 높은순</button>
      <button class="chip" data-sort="distance">📍 거리 가까운순</button>
    </div>

    <!-- 추가한 부분: 필터 버튼(DB 베이커리 빵들에 맞게) -->
    <!-- 필터 버튼 -->
    <div class="filter-buttons">
      <button>소금빵</button>
      <button>스콘</button>
      <button>페이스트리</button>
      <button>튀김소보로</button>
      <button>부추빵</button>
      <button>쿠키</button>
      <button>케이크</button>
      <button>단팥빵</button>
      <button>천연발효빵</button>
      <button>바게트</button>
      <button>소보루</button>
      <button>크루아상</button>
      <button>생크림빵</button>
      <button>구움과자</button>
    </div>
  </section>

  <!-- 메인 컨텐츠 -->
  <main class="container-fluid py-3">
    <div class="row g-3">

      <!-- 왼쪽: 빵집 카드 리스트 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="bakery-list" id="bakeryList">

          <?php
          // DB에서 bakery 목록 조회
          $sql = "SELECT * FROM bakeries ORDER BY id ASC";
          $result = $conn->query($sql);

          if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {

              $img = $row['image_url'] ?: "https://placehold.co/900x600?text=Bakery";

              echo "
              <div class='bakery-card'
      data-id='{$row['id']}'
     data-lat='{$row['lat']}'
     data-lng='{$row['lng']}'
     data-menu='" . htmlspecialchars($row['main_menu'], ENT_QUOTES) . "'
     data-rating='{$row['avg_rating']}'>
     
  <button class='favorite-btn' onclick=\"toggleFavorite(this, {$row['id']})\">
    <i class='fa-regular fa-heart'></i>
  </button>

  <img src='$img' alt='{$row['name']} 대표 이미지'>

  <div class='card-body'>
    <h5 class='card-title'>{$row['name']}</h5>
    <p>대표메뉴: {$row['main_menu']}</p>
    <p>⭐ 평점: {$row['avg_rating']}</p>
    <p>📍 {$row['address']}</p>

    <button class='btn-detail' onclick=\"location.href='pages/bakery_detail.php?id={$row['id']}'\">
      상세보기
    </button>
  </div>
</div>
";
            }
          } else {
            echo "<p>등록된 빵집이 없습니다.</p>";
          }
          ?>

        </div>
      </div>

      <!-- 오른쪽: 지도 -->
      <div class="col-12 col-md-6 col-lg-8">
        <div id="map"></div>
      </div>

    </div>
  </main>

  <!-- 푸터 -->
  <footer>© 2025 빵지순례 | 충남대학교 컴퓨터융합학부 202302554 박소윤</footer>

  <!-- 지도 API -->
  <script type="text/javascript"
    src="https://oapi.map.naver.com/openapi/v3/maps.js?ncpKeyId=sg88tdj4aq&callback=initMap">
    </script>

  <!-- JS 로직 -->
  <script src="js/index.js"></script>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>