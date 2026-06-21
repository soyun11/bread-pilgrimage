/* ==========================================================
   login.js — 로그인/회원가입 폼 전환 + 로그인 상태 제어

   이 스크립트의 역할:
   - 로그인 상태일 경우 login.html 접근 차단
   - 로그인/회원가입 폼 간 전환 기능 제공
   - 입력값에 대한 기본 유효성(Validation) 검사 수행
   - sessionStorage 기반 로그인 여부 판단
========================================================== */


/* ==========================================================
   0. 로그인 상태 확인 — 이미 로그인한 사용자는 메인으로 이동
   ----------------------------------------------------------
   ● login_check.php 로그인 성공 시 
     sessionStorage.setItem("user", JSON.stringify({...})) 저장됨.

   ● 로그인 페이지(login.html)에 접근하더라도
     이미 sessionStorage에 user 정보가 있다면
     다시 로그인할 수 없도록 index.php 로 강제 이동.
========================================================== */
document.addEventListener("DOMContentLoaded", () => {

  // sessionStorage에 로그인 정보가 있으면 문자열(JSON) 형태로 저장됨
  const user = sessionStorage.getItem("user");

  if (user) {
    // 🔒 이미 로그인된 상태 → 로그인 페이지 접근 불가
    window.location.href = "../index.php";
    return;
  }

  // 페이지 첫 진입 시 기본 상태: 로그인 폼 보이기
  document.getElementById("registerForm").style.display = "none";
  document.getElementById("loginForm").style.display = "block";

  console.log("login.js loaded — 현재 로그인 상태가 아님");
});



/* ==========================================================
   1. 폼 전환 기능: 로그인 ↔ 회원가입
   ----------------------------------------------------------
   ● "회원가입" 버튼 클릭 시 → 회원가입 폼 표시
   ● "로그인" 버튼 클릭 시 → 로그인 폼 표시

   HTML 구조:
   <div id="loginForm">...</div>
   <div id="registerForm">...</div>
========================================================== */
function toggleForm() {
  const loginForm = document.getElementById("loginForm");
  const registerForm = document.getElementById("registerForm");

  // 현재 회원가입 폼이 보이는지 여부 확인
  const isRegisterVisible = registerForm.style.display === "block";

  if (isRegisterVisible) {
    // 회원가입 → 로그인 폼으로 이동
    registerForm.style.display = "none";
    loginForm.style.display = "block";
  } else {
    // 로그인 → 회원가입 폼으로 이동
    loginForm.style.display = "none";
    registerForm.style.display = "block";
  }
}



/* ==========================================================
   2. 로그인 폼 프론트 유효성 검사
   ----------------------------------------------------------
   ● 사용자가 submit 버튼을 눌렀을 때
     - 이메일 입력 여부
     - 비밀번호 입력 여부
     를 확인하는 최소 유효성 검사.

   ● 서버(PHP)로 전송되기 전에 기본적인 오류를 막아줌.
========================================================== */
function validateLogin() {
  const email = document.getElementById("email")?.value.trim();
  const pw = document.getElementById("password")?.value.trim();

  if (!email || !pw) {
    alert("이메일과 비밀번호를 모두 입력하세요.");
    return false;  // submit 취소
  }

  return true;  // 정상 → 서버로 전송
}



/* ==========================================================
   3. 회원가입 폼 프론트 유효성 검사
   ----------------------------------------------------------
   ● 회원가입 시 다음 항목 모두 확인:
     - 이름 입력됨?
     - 이메일 입력됨?
     - 비밀번호 입력됨?

   ● 추가적인 검사(비밀번호 패턴, 이메일 정규식 등)는
     요구사항에 따라 필요 시 확장 가능.
========================================================== */
function validateRegister() {
  const name = document.querySelector("#registerForm input[name='name']").value.trim();
  const email = document.querySelector("#registerForm input[name='email']").value.trim();
  const pw = document.querySelector("#registerForm input[name='password']").value.trim();

  if (!name || !email || !pw) {
    alert("모든 필드를 입력하세요.");
    return false; // submit 취소
  }

  return true; // 정상 → 서버로 제출
}
