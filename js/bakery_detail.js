/* =====================================================
   bakery_detail.js — 빵집 상세 페이지 기능
   -----------------------------------------------------
   이 스크립트의 목적:
   - 로그인된 사용자만 리뷰 수정/삭제 가능하도록 제어
   - 즐겨찾기 기능을 localStorage 기반으로 구현
   - 현재 페이지(빵집 상세)의 빵집 ID/이름 자동 추출
   - 리뷰 카드의 UI 상태 동적 변경
===================================================== */

/* ----------------------------------------------------
   #1 로그인 사용자 정보 가져오기 (sessionStorage)
   ----------------------------------------------------
   - 로그인 시 login_check.php에서 sessionStorage에
     "user" 정보를 JSON으로 저장해둠

   - 이 정보는 로그인 여부 판단 및 리뷰 권한 체크에 사용됨
   - 구조 예: { id: 1, email: "...", name: "홍길동" }
---------------------------------------------------- */
let currentUser = null;

document.addEventListener("DOMContentLoaded", () => {
  const userData = sessionStorage.getItem("user");

  if (userData) {
    const userObj = JSON.parse(userData);
    currentUser = userObj.name;
    // 리뷰 카드에서 작성자 이름과 비교하기 위해 name만 저장
  }
});

/* ----------------------------------------------------
   #2 현재 빵집 이름 자동 추출
   ----------------------------------------------------
   - bakery_detail.php 내부의 HTML 구조에서
     <h2>빵집 이름</h2> 부분을 가져와서 currentBakery 저장

   - 리뷰 작성 시 혹은 UI 표시 시 사용할 수 있음
---------------------------------------------------- */
let currentBakery = null;

document.addEventListener("DOMContentLoaded", () => {
  const titleEl = document.querySelector(".bakery-info h2");

  if (titleEl) {
    currentBakery = titleEl.innerText.trim();
  }
});

/* ----------------------------------------------------
   #3 즐겨찾기 토글 (localStorage 기반)
   ----------------------------------------------------
   - 상세 페이지에서는 즐겨찾기 버튼이 <button id="favBtn" data-id="">
     형태로 제공됨 → data-id가 bakery_id

   - localStorage에 배열 형태로 저장함:
       ["1", "3", "5"] ← 즐겨찾기한 bakery_id 목록
---------------------------------------------------- */
document.addEventListener("DOMContentLoaded", () => {
  const favBtn = document.getElementById("favBtn");
  const heart = favBtn.querySelector("i");
  const bakeryId = parseInt(favBtn.dataset.id);

  //수정한 부분!
  // ✔ PHP에서 전달받은 사용자 ID 사용 (login_check.php에서 처리됨)
  const userId = document.body.dataset.userid || 0;
  const FAV_KEY = `favorites_user_${userId}`;

  // ✔ 기존 즐겨찾기 목록 불러오기
  let favorites = JSON.parse(localStorage.getItem(FAV_KEY) || "[]");

  // 이미 즐겨찾기된 상태라면 → 아이콘 채워진 하트로 변경
  if (favorites.includes(bakeryId)) {
    heart.classList.remove("fa-regular");
    heart.classList.add("fa-solid");
  }

  // 클릭 시 즐겨찾기 토글
  favBtn.addEventListener("click", () => {
    let favorites = JSON.parse(localStorage.getItem(FAV_KEY)) || [];

    if (favorites.includes(bakeryId)) {
      // 이미 있음 → 제거
      favorites = favorites.filter((id) => id !== bakeryId);
      heart.classList.remove("fa-solid");
      heart.classList.add("fa-regular");
    } else {
      // 없으면 → 추가
      favorites.push(bakeryId);
      heart.classList.remove("fa-regular");
      heart.classList.add("fa-solid");
    }

    // 저장
    localStorage.setItem(FAV_KEY, JSON.stringify(favorites));
  });
});

/* ----------------------------------------------------
   #4 리뷰 수정 기능 (본인 리뷰만 가능)
   ----------------------------------------------------
   - 리뷰 카드 구조:
       <div class="review-card" data-user="작성자닉네임">
         ...
         <i onclick="editReview(this)">
         ...
       </div>

   - 본인 리뷰인지 검사:
       card.dataset.user === currentUser
---------------------------------------------------- */
function editReview(icon) {
  if (!currentUser) {
    alert("로그인 후 이용해주세요!");
    return;
  }

  const card = icon.closest(".review-card");
  const user = card.dataset.user;

  // 작성자 비교
  if (user !== currentUser) {
    alert("본인 리뷰만 수정할 수 있습니다!");
    return;
  }

  // 리뷰 내용 가져오기: <p>태그 중 2번째
  const content = card.querySelectorAll("p")[1];
  const newText = prompt("리뷰 내용을 수정하세요:", content.innerText);

  if (newText && newText.trim() !== "") {
    content.innerText = newText.trim();
    // 실제 DB 업데이트는 PHP 구현 시 가능
  }
}

/* ----------------------------------------------------
   #5 리뷰 삭제 기능 (본인 리뷰만)
---------------------------------------------------- */
function deleteReview(icon) {
  if (!currentUser) {
    alert("로그인 후 이용해주세요!");
    return;
  }

  const card = icon.closest(".review-card");
  const user = card.dataset.user;

  if (user !== currentUser) {
    alert("본인 리뷰만 삭제할 수 있습니다!");
    return;
  }

  if (confirm("정말 이 리뷰를 삭제하시겠습니까?")) {
    card.remove();
    // 실제 삭제는 review_delete.php 연결 시 처리 가능
  }
}

/* ----------------------------------------------------
   #6 본인 리뷰만 수정/삭제 버튼 강조
   ----------------------------------------------------
   - 리뷰 카드의 .review-actions 영역에 불투명도 조절
   - 로그인하지 않았거나 자신이 작성한 리뷰가 아니라면
     버튼 opacity를 낮춰서 "비활성처럼 보이게" 설정

   - 단, 완전 비활성화는 아님 (클릭 이벤트는 위에서 차단)
---------------------------------------------------- */
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".review-card").forEach((card) => {
    const reviewUser = card.dataset.user;

    // 로그인 X이거나 작성자 다르면 버튼을 흐리게 처리
    if (!currentUser || reviewUser !== currentUser) {
      card.querySelector(".review-actions").style.opacity = "0.4";
    }
  });
});
