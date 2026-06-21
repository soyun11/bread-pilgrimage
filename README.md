# Bread Pilgrimage (빵지순례)

> 메뉴·위치 기반 빵집 탐색 플랫폼 — 충남대학교 웹프로그래밍 최종 프로젝트 (개인)
> PHP + MySQL + Naver Maps API 기반 풀스택 웹 서비스

[최종보고서](./docs/final-report.pdf) · [데모 영상](https://youtu.be/Fm4b9Z6Mmhk)

## Overview

빵지순례는 사용자가 지역 베이커리 정보를 쉽고 직관적으로 탐색할 수 있도록 설계된 웹 서비스입니다. 기존 지도 앱이나 블로그 검색을 사용할 때 발생하는 정보 분산 문제를 해결하기 위해, 빵집 위치·메뉴·평점·리뷰를 한 곳에서 확인하고 즐겨찾기 기능으로 자신만의 빵 루트를 만들 수 있도록 지원하는 것이 핵심 목표입니다.

## 주요 기능 소개

### 🔹 로그인·회원가입(PHP 세션)

* PHP 세션 기반으로 로그인 상태 유지
* sessionStorage 병행 사용
* 마이페이지에서 사용자 정보 수정 가능

### 🔹 즐겨찾기 기능(LocalStorage 기반)

* 로그인 여부와 관계없이 즐겨찾기 추가 가능
* LocalStorage를 활용하여 브라우저 내 저장
* 로그인 시 favorites_user_2처럼 유저별 분리 저장
(비로그인 시 favorites_user_0 사용)
* 로그인 시, 기존(비로그인)의 즐겨찾기 항목이 현재 로그인한 사용자 ID용 LocalStorage(favorites_user_2 등)로 자동 이전됨
→ 사용자가 로그인하더라도 이전에 저장한 즐겨찾기를 그대로 사용 가능
* 즐겨찾기 페이지에서 ★ 즐겨찾기 목록 자동 렌더링
* 내 즐겨찾기 페이지에서 "즐겨찾기 제거" 버튼으로 즉시 삭제 및 UI 반영
* 서버(DB)에 저장하지 않고 클라이언트 기반으로 구현해 요구사항(LocalStorage 활용)을 충족

### 🔹 빵집 목록(DB 기반)

* bakeries 테이블 기반 자동 출력
* 즐겨찾기(LocalStorage 기반)
* 상세 페이지 이동

### 🔹 검색·필터·정렬

* 메뉴 필터(Chip UI)
* 이름/메뉴 기반 검색
* 평점순 / 거리순 정렬

### 🔹 네이버 지도 연동

* DB 기반 마커 표시
* 정보창 클릭 표시
* 현재 위치 표시

### 🔹 리뷰 CRUD

* 작성(review_insert.php)
* 수정(review_update.php)
* 삭제(review_delete.php)
* 리뷰 저장 시 평균 평점 자동 계산

### 🔹 반응형 웹 UI (Responsive Web Design)

* Bootstrap 기반 반응형 레이아웃 적용
* PC / 태블릿 / 모바일 자동 최적화
* 지도 + 리스트 2단 UI가 모바일에서는 1단으로 전환
* 리뷰·로그인·즐겨찾기·상세페이지 모두 반응형 디자인 유지
* 이미지, 버튼, 카드 레이아웃도 화면 너비에 맞춰 동적으로 조정

## Architecture

![system architecture](./docs/architecture.png)

사용자가 검색·즐겨찾기·리뷰 작성 등을 실행하면 프론트엔드는 PHP 서버로 `fetch()` 요청을 보내고, 서버는 MySQL에서 데이터를 조회·처리해 다시 프론트엔드로 반환합니다. 지도 기능은 프론트엔드에서 직접 Naver Maps API와 연동하며, 즐겨찾기는 LocalStorage에 계정별(`favorites_user_{id}`)로 저장됩니다.

## Key Technical Challenges & How I Solved Them

### 1. 로그인 여부와 무관한 즐겨찾기 + 로그인 전환 시 데이터 유실 방지

**문제**: 즐겨찾기를 DB에 저장하면 비로그인 사용자는 쓸 수 없고, 단순 LocalStorage 하나만 쓰면 같은 브라우저를 여러 계정이 쓸 때 데이터가 섞임.
**해결**: `favorites_user_{id}` 형태로 계정별 키를 분리하고, 비로그인 시엔 `favorites_user_0`을 사용. 로그인 성공 시 두 데이터를 `Set`으로 합쳐 중복 제거 후 계정 키로 덮어써서, 로그인 전/후 즐겨찾기가 끊김 없이 이어지도록 했습니다.

```js
let merged = Array.from(new Set([...userFav, ...guestFav]));
localStorage.setItem(userFavKey, JSON.stringify(merged));
```

### 2. 실제 거리 기반 정렬

**문제**: 단순 위도·경도 차이는 지구 곡률을 반영하지 못해 거리 순위가 부정확함.
**해결**: Haversine 공식으로 실제 거리(km)를 계산해 정렬에 사용했습니다.

```js
function getDistance(pos1, pos2) {
  const R = 6371;
  const dLat = (pos2.lat - pos1.lat) * Math.PI / 180;
  const dLng = (pos2.lng - pos1.lng) * Math.PI / 180;
  const a = Math.sin(dLat/2)**2 +
            Math.cos(pos1.lat*Math.PI/180) * Math.cos(pos2.lat*Math.PI/180) *
            Math.sin(dLng/2)**2;
  return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}
```

### 3. 리뷰 변경 시 평점 일관성 유지

**문제**: 매 조회마다 `AVG(rating)`을 계산하면 리스트·지도·상세 페이지 전부에서 쿼리 비용이 커짐.
**해결**: 평균 평점을 `bakeries.avg_rating`에 캐시 컬럼으로 저장하고, 리뷰 작성/수정/삭제가 일어날 때마다 `rating_utils.php`에서 재계산해 즉시 갱신하는 구조로 조회 성능과 데이터 일관성을 동시에 확보했습니다.

### 4. 3단계 권한 검증 (본인 리뷰만 수정/삭제)

**문제**: 클라이언트 단에서만 권한을 체크하면 요청을 조작해 우회할 수 있음.
**해결**: UI(비활성 처리) → JS(`data-user`와 `currentUser` 비교) → PHP(`review_update.php`/`review_delete.php`에서 `user_id` 재검증)까지 3단계로 방어해, 클라이언트 우회 시도를 서버 단에서 최종적으로 차단하도록 설계했습니다.

## Tech Stack

| 분야 | 기술 |
|---|---|
| Frontend | HTML, CSS, JavaScript, Bootstrap |
| Backend | PHP 8.1.32, Session 기반 인증 |
| Database | MySQL (XAMPP/MariaDB) |
| API | Naver Maps JavaScript API |
| Storage | MySQL(DB), LocalStorage(즐겨찾기) |

## Project Structure

<details>
<summary>폴더 구조 펼쳐보기</summary>

프로젝트 파일은 기능 단위로 명확하게 분리되어 있으며, 4개의 핵심 모듈로 구성됩니다.

```
/project-root
│
├── index.php
├── README.md
│
├── css/
│   ├── bakery_detail.css
│   ├── favorites.css
│   ├── index.css
│   ├── login.css
│   ├── review_edit.css
│   └── review_form.css
│
├── js/
│   ├── bakery_detail.js
│   ├── favorites.js
│   ├── index.js
│   ├── login.js
│   └── review_form.js
│
├── pages/
│   ├── bakery_detail.php
│   ├── favorites.php
│   ├── login.html
│   ├── mypage.php
│   ├── review_edit.php
│   └── review_form.php
│
├── php/
│   ├── bakeries_all.php
│   ├── db_connect.php
│   ├── get_bakeries.php
│   ├── get_bakery_detail.php
│   ├── get_reviews.php
│   ├── login_check.php
│   ├── logout.php
│   ├── rating_utils.php
│   ├── register.php
│   ├── review_delete.php
│   ├── review_insert.php
│   ├── review_update.php
│   ├── session_check.php
│   └── update_user.php
│
├── db/
│   └── schema.sql
│
├── docs/
│   └── final-report.pdf
│
└── screenshots/
```

* `css/` : 페이지별 스타일 정의
* `js/` : 페이지별 프론트엔드 로직(검색·정렬·지도·리뷰 등)
* `pages/` : 사용자에게 보여지는 화면(UI) 페이지
* `php/` : DB 연동 및 서버 로직(PHP API)
* `index.php` : 메인 홈 화면

</details>

## Demo

| 메인 페이지 (검색·필터·지도) | 빵집 상세 페이지 |
|---|---|
| ![main](./screenshots/01-main-page.png) | ![detail](./screenshots/02-bakery-detail.png) |

| 즐겨찾기 페이지 | 리뷰 작성 |
|---|---|
| ![fav](./screenshots/03-favorites.png) | ![review](./screenshots/04-review-write.png) |

[전체 데모 영상 보기](여기에_링크_입력)

## How to Run

<details>
<summary>실행 방법 펼쳐보기</summary>

이 프로젝트는 PHP + MySQL 기반입니다. 다음 환경이 반드시 필요합니다.

### 필수 프로그램

| 프로그램 | 설명 |
|---|---|
| XAMPP (Apache + MySQL) | PHP 실행 및 DB 구동 |
| 웹 브라우저 | 서비스 실행 |

> ⚠ PHP 환경 없이 브라우저로 HTML을 직접 열면 실행되지 않습니다.

### 1) 서버 실행

**방법 A) XAMPP 사용**
- XAMPP 실행 → Apache Start → MySQL Start
- 프로젝트 경로: `C:/xampp/htdocs/bread_pilgrimage/`

**방법 B) Apache24 + PHP 직접 설치 환경**
- Apache 실행 → MySQL 실행
- 프로젝트 경로: `C:/Apache24/htdocs/bread_pilgrimage/`

※ 중요한 것은 "Apache의 DocumentRoot 아래에 위치하는 것"입니다.

### 2) 프로젝트 설치

프로젝트 폴더를 XAMPP htdocs 아래에 복사하면 정상 실행됩니다.

### 3) 데이터베이스 생성

phpMyAdmin → SQL 탭에서 [`db/schema.sql`](./db/schema.sql) 내용을 실행합니다.
(테이블 생성 + 빵집 10개 + 리뷰 30개 시드 데이터 포함)

### 4) DB 접속 정보 확인

`/php/db_connect.php`에서 DB 접속 정보를 확인/수정합니다.

### 5) 웹 실행

브라우저에서 다음 주소 입력:

```
http://localhost/bread_pilgrimage/index.php
```

</details>

## 제한사항 & 유의사항

* PHP/DB 환경이 없는 PC에서는 정상 실행되지 않습니다.
* DB 연결 정보는 `/php/db_connect.php`에서 수정합니다.
* 즐겨찾기는 LocalStorage 기반이며 PC별로 저장됩니다.
* 거리 정렬은 Geolocation 정확도에 따라 차이가 있습니다.
* 전체 화면 구조도, 시스템 아키텍처, ERD는 [최종보고서](./docs/final-report.pdf)를 참고해주세요.