/* ============================================================
   favorites.js — 즐겨찾기 페이지 JS 로직 (LocalStorage 기반)
   ============================================================ */

/* 
  페이지가 로드될 때 바로 loadFavorites()를 실행하면,
  body.dataset.userid가 아직 로드되지 않은 타이밍 문제로
  userId가 undefined가 되는 경우가 있음.

  → 이를 방지하기 위해 약간의 지연(50ms)을 두고 실행한다.
*/
document.addEventListener("DOMContentLoaded", () => {
  setTimeout(() => loadFavorites(), 50);  // 50ms 딜레이 후 실행
});


/* ============================================================
   1. 즐겨찾기 목록 불러오기
   → LocalStorage + PHP API(bakeries_all.php) 결합
============================================================ */
function loadFavorites() {

  /* 
     ① 로그인된 사용자 ID 가져오기
        - PHP가 body 태그에 data-userid="3" 이런 식으로 넣어둠.
        - 로그인 안 했으면 0으로 처리.
  */
  const userId = parseInt(document.body.dataset.userid || 0);

  /*
     ② LocalStorage Key 생성
        - 사용자별 구분을 위해 favorites_user_아이디 형태 사용
        - 예: 로그인 안 함 → favorites_user_0
              로그인(아이디 3) → favorites_user_3
  */
  const favKey = `favorites_user_${userId}`;

  /*
     ③ LocalStorage에서 배열 불러오기
        - 없으면 빈 배열 반환
  */
  const favorites = JSON.parse(localStorage.getItem(favKey)) || [];

  /*
     ④ 모든 빵집 데이터(DB 기반)를 PHP로부터 가져오기
        - bakeries_all.php는 SELECT * FROM bakeries 반환
        - fetch()는 비동기: JSON 형태로 받아온다
  */
  fetch("../php/bakeries_all.php")
    .then(res => res.json())
    .then(allBakeries => {

      const list = document.getElementById("favoritesList");
      const emptyMsg = document.getElementById("emptyMessage");

      list.innerHTML = ""; // 기존 내용 초기화

      /*
         ⑤ LocalStorage의 favorites 배열에 포함된 bakery_id만 필터링
            → 브라우저가 저장한 즐겨찾기 목록에 있는지 확인
      */
      const filtered = allBakeries.filter(b =>
        favorites.includes(parseInt(b.id))
      );

      /*
         ⑥ 즐겨찾기가 없으면 "비어 있음" 메시지 표시
      */
      if (filtered.length === 0) {
        emptyMsg.style.display = "block";
        return;
      }

      emptyMsg.style.display = "none";

      /*
         ⑦ 즐겨찾기 목록을 화면에 카드 형태로 렌더링
            - Bootstrap 반응형 카드 구조 적용
            - 동적으로 HTML 생성
      */
      filtered.forEach(b => {
        list.innerHTML += `
          <div class="col-12 col-md-6 col-lg-4">
            <div class="favorite-card">

              <!-- 대표 이미지 -->
              <img src="${b.image_url || 'https://placehold.co/600x400'}"
                   class="card-img-top" alt="${b.name} 이미지">

              <div class="card-body">

                <!-- 빵집 이름 -->
                <h5 class="card-title">${b.name}</h5>

                <!-- 주소 -->
                <p class="text-muted">${b.address}</p>

                <!-- 평균 평점 -->
                <p>⭐ ${b.avg_rating} / 5.0</p>

                <!-- 상세보기 이동 -->
                <button class="btn btn-warning w-100 mb-2"
                    onclick="location.href='bakery_detail.php?id=${b.id}'">
                    상세보기
                </button>

                <!-- 즐겨찾기 제거 버튼 -->
                <button class="btn btn-outline-danger w-100"
                        onclick="removeFavorite(${b.id})">
                    즐겨찾기 제거
                </button>
              </div>

            </div>
          </div>
        `;
      });
    });
}


/* ============================================================
   2. 즐겨찾기 제거 기능
   → LocalStorage 배열에서 bakery_id 삭제 후 목록 다시 로드
============================================================ */
function removeFavorite(bakeryId) {

  // ① 현재 로그인한 사용자 ID 읽기
  const userId = parseInt(document.body.dataset.userid || 0);

  // ② 사용자별 localStorage key 생성
  const favKey = `favorites_user_${userId}`;

  // ③ 기존 즐겨찾기 목록 가져오기
  let favorites = JSON.parse(localStorage.getItem(favKey)) || [];

  // ④ 현재 클릭한 bakeryId 제외하여 새로운 배열 생성
  favorites = favorites.filter(id => id !== bakeryId);

  // ⑤ LocalStorage에 다시 저장
  localStorage.setItem(favKey, JSON.stringify(favorites));

  // ⑥ UI 다시 렌더링
  loadFavorites();
}
