/* ============================================================
   index.js — 빵지순례 메인 페이지 로직 (유저별 LocalStorage 기반)

   [이 스크립트의 핵심 기능 정리]
   ✔ DB에서 가져온 빵집 카드 정보 → locations 배열에 저장
   ✔ 네이버 지도 초기화 + 마커 표시
   ✔ 검색 / 필터 / 정렬 기능
   ✔ 사용자별(localStorage) 즐겨찾기 저장 및 복원
   ✔ 현재 사용자 위치 가져오기 + 거리 기반 정렬 지원
============================================================ */


/* -------------------------------
   1. 전역 변수 (전체 기능에서 공유됨)
-------------------------------- */
let map;                     // 네이버 지도 객체
let markers = [];            // 빵집 마커 배열
let infoWindows = [];        // 마커 클릭 시 표시되는 info창 배열
let activeFilter = null;     // 선택된 필터 이름 저장
let userLocation = null;     // 사용자 현재 위치(lat, lng)
let userId = null;           // 로그인한 사용자 ID (index.php에서 전달됨)
let locations = [];          // DB 기반 빵집 데이터 저장 배열



/* ============================================================
   2. DOM 로드 후 초기 설정
   - HTML 로드 완료 후 실행되는 초기 구성
   - userId 확인, locations 구성, 즐겨찾기 복원, 필터/위치 초기화
============================================================ */
document.addEventListener("DOMContentLoaded", () => {

  /* --- 2-1. userId 가져오기
       index.php의 <body data-userid="x"> 에서 가져옴   
       로그인 시: userId = 1, 2 ...
       비로그인 시: userId = 0
  ---------------------------------------------------------------- */
  userId = document.body.dataset.userid;

  // 현재 사용자 즐겨찾기 목록 가져오기
  const favorites = JSON.parse(localStorage.getItem(`favorites_user_${userId}`)) || [];


  /* --- 2-2. 빵집 카드 데이터 → locations 배열로 변환
       이유:
       - 지도 마커 생성
       - 검색/필터/정렬 기능에서 동일 데이터를 사용하기 위해
  ---------------------------------------------------------------- */
  document.querySelectorAll(".bakery-card").forEach((card, index) => {
    locations.push({
      index,                                // 카드 순서(index → 지도 이동에 사용)
      id: parseInt(card.dataset.id),        // DB에서 가져온 bakery.id
      title: card.querySelector(".card-title").innerText.trim(),
      lat: parseFloat(card.dataset.lat),
      lng: parseFloat(card.dataset.lng),
      menu: card.dataset.menu,
      rating: card.dataset.rating || "0"
    });
  });


  /* --- 2-3. 즐겨찾기 표시 복원
       - 페이지 로드 시 이미 즐겨찾기된 항목들의 아이콘을 채워진 하트로 변경
  ---------------------------------------------------------------- */
  restoreFavorites(favorites);


  /* --- 2-4. 필터 버튼에 이벤트 등록 --- */
  attachFilterButtons();


  /* --- 2-5. 사용자 현재 위치 가져오기
       - 거리 정렬 기능에서 필요
       - 지도에서 내 위치 표시 가능
  ---------------------------------------------------------------- */
  getMyLocation();
});



/* ============================================================
   3. 현재 위치 가져오기 (Geolocation API)
   - 사용자 위치를 얻어 userLocation에 저장
   - 거리 정렬 및 지도 표시 기능에서 사용
============================================================ */
function getMyLocation() {
  if (!navigator.geolocation) {
    console.log("이 브라우저에서는 위치 정보를 사용할 수 없습니다.");
    return;
  }

  navigator.geolocation.getCurrentPosition(
    (pos) => {
      userLocation = {
        lat: pos.coords.latitude,
        lng: pos.coords.longitude
      };
      window.userLocation = userLocation;  // 전역 확인용
      console.log("📍 현재 위치:", userLocation);
    },
    () => console.log("⚠ 위치 권한 거부됨"),
    { enableHighAccuracy: true }
  );
}



/* ============================================================
   4. 네이버 지도 초기화 + 마커 생성
============================================================ */
function initMap() {

  /* --- 지도 생성 --- */
  map = new naver.maps.Map("map", {
    center: new naver.maps.LatLng(36.3622, 127.3446),  // 기본 중심 (충남대 근방)
    zoom: 14
  });


  /* --- DB 기반 locations 배열을 토대로 마커 생성 --- */
  locations.forEach((loc, idx) => {

    // 위/경도 값이 없으면 생성하지 않음
    if (!loc.lat || !loc.lng) return;

    const marker = new naver.maps.Marker({
      position: new naver.maps.LatLng(loc.lat, loc.lng),
      map,
      title: loc.title
    });

    const info = new naver.maps.InfoWindow({
      content: `
        <div style="padding:10px;min-width:180px;">
          <strong>${loc.title}</strong><br/>
          ⭐ ${loc.rating}<br/>
          대표메뉴: ${loc.menu}
        </div>`
    });

    markers.push(marker);
    infoWindows.push(info);

    // 마커 클릭 시 정보창 표시
    naver.maps.Event.addListener(marker, "click", () => {
      closeAllInfo();      // 다른 infoWindow 모두 닫기
      info.open(map, marker);
    });
  });

  // 현재 위치 지도에 표시
  showMyLocationOnMap();
}



/* 현재 위치 마커 표시 */
function showMyLocationOnMap() {
  if (!userLocation) return;

  const pos = new naver.maps.LatLng(userLocation.lat, userLocation.lng);

  new naver.maps.Marker({
    position: pos,
    map,
    icon: {
      content: `
      <div style="
        width:14px;
        height:14px;
        background:#1E90FF;
        border:3px solid white;
        border-radius:50%;
        box-shadow:0 0 6px rgba(0,0,0,0.4);
      "></div>`,
      anchor: new naver.maps.Point(8, 8)
    }
  });

  map.setCenter(pos);
}



/* 모든 InfoWindow 닫기 */
function closeAllInfo() {
  infoWindows.forEach(info => info.close());
}



/* ============================================================
   5. 즐겨찾기(LocalStorage) 기능
   - 사용자 ID별로 favorites_user_1, favorites_user_2 … 저장
============================================================ */
function toggleFavorite(btn, bakeryId) {

  // 현재 사용자 즐겨찾기 배열 가져오기
  let favorites = JSON.parse(localStorage.getItem(`favorites_user_${userId}`)) || [];

  const icon = btn.querySelector("i");

  // 이미 즐겨찾기된 항목이면 제거
  if (favorites.includes(bakeryId)) {
    favorites = favorites.filter(id => id !== bakeryId);
    icon.classList.replace("fa-solid", "fa-regular");

  // 즐겨찾기 추가
  } else {
    favorites.push(bakeryId);
    icon.classList.replace("fa-regular", "fa-solid");
  }

  // localStorage에 저장
  localStorage.setItem(`favorites_user_${userId}`, JSON.stringify(favorites));
}



/* 페이지 로드시 즐겨찾기 표시 복원 */
function restoreFavorites(favorites) {
  document.querySelectorAll(".bakery-card").forEach(card => {
    const id = parseInt(card.dataset.id);
    const icon = card.querySelector(".favorite-btn i");

    if (favorites.includes(id)) {
      icon.classList.remove("fa-regular");
      icon.classList.add("fa-solid");
    }
  });
}



/* ============================================================
   6. 검색 기능 — 이름 + 메뉴 기반 검색
============================================================ */
function searchBakeries() {
  const keyword = normalize(document.getElementById("searchKeyword").value);
  const cards = document.querySelectorAll(".bakery-card");
  let foundIndex = -1;

  cards.forEach((card, i) => {
    const name = normalize(card.querySelector(".card-title").innerText);
    const menus = normalize(card.dataset.menu);

    const match = name.includes(keyword) || menus.includes(keyword);
    card.style.display = match ? "" : "none";

    if (match && foundIndex === -1) foundIndex = i;
  });

  if (foundIndex >= 0) moveToMarker(foundIndex);
}



/* 문자열 정규화: 공백/대문자 제거 */
function normalize(str) {
  return (str || "").toLowerCase().replace(/\s+/g, "").replace(/,/g, "");
}



/* ============================================================
   7. 메뉴 필터 기능
============================================================ */
function attachFilterButtons() {
  document.querySelectorAll(".filter-buttons button").forEach(btn => {

    btn.addEventListener("click", () => {
      const keyword = normalize(btn.innerText);

      // 같은 필터 클릭 시 해제
      if (activeFilter === keyword) {
        activeFilter = null;
        document.querySelectorAll(".filter-buttons button").forEach(b => b.classList.remove("active"));
        showAllBakeries();
        return;
      }

      activeFilter = keyword;
      document.querySelectorAll(".filter-buttons button").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");

      filterByMenu(keyword);
    });
  });
}



/* 메뉴 기반 필터링 */
function filterByMenu(keyword) {
  const key = normalize(keyword);

  document.querySelectorAll(".bakery-card").forEach(card => {
    const menu = normalize(card.dataset.menu);
    card.style.display = menu.includes(key) ? "" : "none";
  });
}



/* 모든 카드 표시 */
function showAllBakeries() {
  document.querySelectorAll(".bakery-card").forEach(card => card.style.display = "");
}



/* ============================================================
   8. 검색/필터 선택 시 → 해당 마커로 지도 이동
============================================================ */
function moveToMarker(index) {
  const loc = locations[index];
  if (!loc) return;

  const pos = new naver.maps.LatLng(loc.lat, loc.lng);
  map.panTo(pos);

  setTimeout(() => {
    closeAllInfo();
    infoWindows[index]?.open(map, markers[index]);
  }, 300);
}



/* ============================================================
   9. 정렬 기능 (평점순, 거리순)
============================================================ */

/* 정렬 칩 클릭 이벤트 등록 */
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".sort-chips .chip").forEach(chip => {

    chip.addEventListener("click", () => {
      document.querySelectorAll(".sort-chips .chip").forEach(c => c.classList.remove("active"));
      chip.classList.add("active");

      sortBakeries(chip.dataset.sort);
    });
  });
});



/* 정렬 함수 */
function sortBakeries(type) {
  const list = document.getElementById("bakeryList");
  const cards = Array.from(list.querySelectorAll(".bakery-card"));


  /* --- 평점순 정렬 --- */
  if (type === "rating") {
    cards.sort((a, b) => {
      const r1 = parseFloat(a.dataset.rating);
      const r2 = parseFloat(b.dataset.rating);
      return r2 - r1; // 높은 순
    });
  }


  /* --- 거리순 정렬 --- */
  if (type === "distance") {

    if (!userLocation) {
      alert("현재 위치를 가져올 수 없습니다.");
      return;
    }

    cards.sort((a, b) => {
      const idA = a.dataset.id;
      const idB = b.dataset.id;

      const locA = locations.find(l => l.id == idA);
      const locB = locations.find(l => l.id == idB);

      const dA = getDistance(userLocation, locA);
      const dB = getDistance(userLocation, locB);

      return dA - dB; // 가까운 순
    });
  }

  cards.forEach(card => list.appendChild(card));
}



/* Haversine 공식 기반 거리 계산(KM) */
function getDistance(pos1, pos2) {
  if (!pos2) return Infinity;

  const R = 6371;
  const dLat = (pos2.lat - pos1.lat) * Math.PI / 180;
  const dLng = (pos2.lng - pos1.lng) * Math.PI / 180;

  const a =
    Math.sin(dLat / 2) ** 2 +
    Math.cos(pos1.lat * Math.PI / 180) *
    Math.cos(pos2.lat * Math.PI / 180) *
    Math.sin(dLng / 2) ** 2;

  return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}
