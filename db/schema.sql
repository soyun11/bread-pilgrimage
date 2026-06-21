-- ============================================================
-- Bread Pilgrimage (빵지순례) — Database Schema & Seed Data
-- phpMyAdmin > SQL 탭에서 그대로 실행하면 됩니다.
-- ============================================================

CREATE DATABASE IF NOT EXISTS bread_pilgrimage;
USE bread_pilgrimage;

DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS bakeries;
DROP TABLE IF EXISTS users;

-- ------------------------------------------------------------
-- Tables
-- ------------------------------------------------------------

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    name VARCHAR(50) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '가입 날짜'
);

CREATE TABLE bakeries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL COMMENT '빵집 이름',
    address VARCHAR(255),
    lat DOUBLE NOT NULL COMMENT '지도 위도',
    lng DOUBLE NOT NULL COMMENT '지도 경도',
    main_menu VARCHAR(100) COMMENT '대표 메뉴',
    image_url TEXT COMMENT '대표 이미지',
    description TEXT COMMENT '소개 문구',
    avg_rating DECIMAL(2,1) NOT NULL DEFAULT 0 COMMENT '평균 평점'
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL COMMENT 'FK -> users.id',
    bakery_id INT NOT NULL COMMENT 'FK -> bakeries.id',
    rating INT NOT NULL COMMENT '평점: 1~5 사이의 정수',
    comment TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (bakery_id) REFERENCES bakeries(id)
);

-- ------------------------------------------------------------
-- Seed: users
-- ------------------------------------------------------------

INSERT INTO users (email, password_hash, name)
VALUES
('test1@example.com', 'password123', '테스트유저1'),
('test2@example.com', 'password456', '테스트유저2');

-- ------------------------------------------------------------
-- Seed: bakeries (10개)
-- ------------------------------------------------------------

INSERT INTO bakeries (name, address, lat, lng, main_menu, image_url, description, avg_rating)
VALUES
/*1 Cold Butter Bakeshop*/
('Cold Butter Bakeshop',
 '대전 중구 Jungang-ro 112beon-gil 37, Daeheung-dong',
 36.3250, 127.4280,
 '소금빵, 스콘, 페이스트리',
 'https://search.pstatic.net/common/?src=https%3A%2F%2Fldb-phinf.pstatic.net%2F20220904_219%2F1662276964203CYdcF_JPEG%2FDC8D8656-108B-4CAA-A820-85641D4F9343.jpeg',
 '대흥동의 감성 수제 베이커리 — 소금빵과 페이스트리가 인기.',
 4.6),

/*2 성심당 본점*/
('Sungsimdang 본점',
 '대전 중구 Daejong-ro 480-beon-gil 15',
 36.3273, 127.4270,
 '튀김소보로, 부추빵',
 'https://search.pstatic.net/common/?src=https%3A%2F%2Fldb-phinf.pstatic.net%2F20220728_185%2F1658996691196kj8Es_PNG%2F%25B3%25D7%25C0%25CC%25B9%25F6%25BA%25BB%25C1%25A1_2_%25BB%25E7%25C0%25CC%25C1%25EE%25C1%25B6%25C1%25A4.png',
 '대전의 상징적 베이커리 — 오랜 전통과 대표 메뉴가 유명.',
 4.8),

/*3 에이트(EIGHT)*/
('에이트(EIGHT)',
 '대전 유성구 한밭대로 458',
 36.36154, 127.34171,
 '스콘, 쿠키, 케이크, 라떼',
 'https://search.pstatic.net/common/?src=https%3A%2F%2Fldb-phinf.pstatic.net%2F20240119_76%2F1705633229938ombuI_JPEG%2F1702464463604.jpg',
 '궁동 카페거리 인근 감성 베이커리 카페 — 스콘 인기.',
 4.6),

/*4 하루팡*/
('하루팡',
 '대전 서구 둔산대로 151',
 36.3511, 127.3852,
 '단팥빵, 소금빵',
 'https://images.pexels.com/photos/3026801/pexels-photo-3026801.jpeg',
 '소금빵과 단팥빵으로 유명한 지역 베이커리.',
 4.5),

/*5 르뺑99-1*/
('르뺑99-1',
 '대전 유성구 온천북로 21',
 36.3578, 127.3441,
 '천연발효빵, 바게트',
 'https://images.pexels.com/photos/461060/pexels-photo-461060.jpeg',
 '천연발효종을 사용하는 프렌치 스타일 베이커리.',
 4.7),

/*6 미미제과점*/
('미미제과점',
 '대전 중구 선화로 21',
 36.3262, 127.4210,
 '단팥빵, 소보루',
 'https://images.pexels.com/photos/2079432/pexels-photo-2079432.jpeg',
 '오래된 전통 스타일의 제과점.',
 4.4),

/*7 꾸드뱅*/
('꾸드뱅',
 '대전 유성구 원신흥로 37',
 36.3481, 127.3378,
 '크루아상, 바게트',
 'https://images.pexels.com/photos/2067430/pexels-photo-2067430.jpeg',
 '바게트와 크루아상이 인기인 감성 베이커리.',
 4.7),

/*8 오브떼르*/
('오브떼르',
 '대전 서구 둔산북로 41',
 36.3518, 127.3881,
 '케이크, 스콘',
 'https://images.pexels.com/photos/298217/pexels-photo-298217.jpeg',
 '케이크 퀄리티가 좋은 디저트 베이커리.',
 4.6),

/*9 베이커리 하모니*/
('베이커리 하모니',
 '대전 서구 둔산서로 17',
 36.3510, 127.3815,
 '생크림빵, 페이스트리',
 'https://images.pexels.com/photos/34993174/pexels-photo-34993174.jpeg',
 '오랜 전통을 가진 둔산동 로컬 베이커리.',
 4.5),

/*10 성심당 케익부티끄*/
('성심당 케익부티끄',
 '대전 중구 중앙로 66',
 36.3275, 127.4271,
 '케이크, 구움과자',
 'https://images.pexels.com/photos/291528/pexels-photo-291528.jpeg',
 '성심당의 고급 디저트 라인 전문점.',
 4.8);

-- ------------------------------------------------------------
-- Seed: reviews (빵집별 3개씩, 총 30개)
-- ------------------------------------------------------------

-- bakery_id = 1 (Cold Butter Bakeshop)
INSERT INTO reviews (user_id, bakery_id, rating, comment, created_at) VALUES
(1, 1, 5, '소금빵 버터 향이 진하고 고소해서 최고였어요.', '2025-11-01'),
(2, 1, 4, '스콘이 촉촉하고 맛있지만 조금 비싼 느낌.', '2025-11-02'),
(1, 1, 5, '페이스트리가 정말 바삭하고 맛있어요.', '2025-11-03');

-- bakery_id = 2 (성심당 본점)
INSERT INTO reviews (user_id, bakery_id, rating, comment, created_at) VALUES
(2, 2, 5, '튀김소보로는 언제 먹어도 완벽합니다.', '2025-11-01'),
(1, 2, 4, '사람이 많아서 줄이 길지만 가치 있어요.', '2025-11-03'),
(2, 2, 5, '부추빵 너무 맛있어요. 재구매 의사 100%.', '2025-11-04');

-- bakery_id = 3 (에이트)
INSERT INTO reviews (user_id, bakery_id, rating, comment, created_at) VALUES
(1, 3, 5, '시나몬롤 향이 정말 진하고 폭신해요.', '2025-11-02'),
(2, 3, 3, '맛있긴 한데 가격이 조금 높아요.', '2025-11-04'),
(1, 3, 4, '쿠키가 달달하고 커피랑 잘 어울려요.', '2025-11-05');

-- bakery_id = 4 (하루팡)
INSERT INTO reviews (user_id, bakery_id, rating, comment, created_at) VALUES
(2, 4, 5, '크루아상이 버터 향 넘치고 바삭바삭!', '2025-11-01'),
(1, 4, 4, '식빵이 촉촉하고 담백해서 좋았어요.', '2025-11-03'),
(2, 4, 3, '주차가 조금 어려운 점만 개선되면 완벽.', '2025-11-06');

-- bakery_id = 5 (르뺑99-1)
INSERT INTO reviews (user_id, bakery_id, rating, comment, created_at) VALUES
(1, 5, 5, '단팥빵 속이 꽉 차있어서 만족도 최고!', '2025-11-02'),
(2, 5, 4, '크림빵 달달하고 부드럽고 진짜 맛있어요.', '2025-11-05'),
(1, 5, 4, '가격 대비 품질 매우 만족스러움.', '2025-11-06');

-- bakery_id = 6 (미미제과점)
INSERT INTO reviews (user_id, bakery_id, rating, comment, created_at) VALUES
(2, 6, 5, '가성비 좋고 빵 종류가 다양해서 선택 폭 넓음.', '2025-11-01'),
(1, 6, 4, '식감 좋고 신선한 느낌이 강했어요.', '2025-11-03'),
(2, 6, 5, '친절하고 분위기 좋고 재방문 의사 있음.', '2025-11-05');

-- bakery_id = 7 (꾸드뱅)
INSERT INTO reviews (user_id, bakery_id, rating, comment, created_at) VALUES
(1, 7, 4, '산뜻한 맛의 빵이 많고 전체적으로 만족.', '2025-11-02'),
(2, 7, 5, '고소한 풍미가 뛰어나서 또 갈 것 같아요.', '2025-11-04'),
(1, 7, 4, '디저트류가 전체적으로 퀄리티 높음.', '2025-11-06');

-- bakery_id = 8 (오브떼르)
INSERT INTO reviews (user_id, bakery_id, rating, comment, created_at) VALUES
(2, 8, 5, '크림이 진하고 부드러워서 맛있어요.', '2025-11-01'),
(1, 8, 4, '빵이 따뜻하고 신선해서 기분 좋았어요.', '2025-11-03'),
(2, 8, 5, '전체적으로 완성도 높은 베이커리.', '2025-11-07');

-- bakery_id = 9 (베이커리 하모니)
INSERT INTO reviews (user_id, bakery_id, rating, comment, created_at) VALUES
(1, 9, 4, '담백한 빵이 많아서 취향 저격.', '2025-11-02'),
(2, 9, 5, '친절하고 빵 맛있고 깔끔한 매장.', '2025-11-04'),
(1, 9, 4, '가격 대비 만족도 높음.', '2025-11-08');

-- bakery_id = 10 (성심당 케익부티끄)
INSERT INTO reviews (user_id, bakery_id, rating, comment, created_at) VALUES
(2, 10, 5, '대표 메뉴가 정말 훌륭해요. 또 오고 싶어요.', '2025-11-03'),
(1, 10, 4, '전체적으로 조용하고 분위기 좋은 빵집.', '2025-11-06'),
(2, 10, 5, '맛, 친절함, 분위기 모두 완벽했습니다.', '2025-11-09');