
-- ============================================
-- City Computers
-- Структура базы данных MySQL
-- ============================================

CREATE DATABASE IF NOT EXISTS `store`
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `store`;

-- ============================================
-- Таблица заказов
-- ============================================

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int DEFAULT '1',
  `total_price` decimal(10,2) NOT NULL,
  `status` enum(
    'new',
    'processing',
    'completed',
    'cancelled'
  ) CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci
    DEFAULT 'new'
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ============================================
-- Таблица товаров
-- ============================================

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `description` varchar(240)
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_0900_ai_ci
    DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_0900_ai_ci;


-- ============================================
-- Таблица пользователей
-- ============================================

CREATE TABLE `users` (
  `id` int NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` enum(
    'admin',
    'user',
    'manager'
  ) DEFAULT 'user'
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_0900_ai_ci;


-- ============================================
-- Индексы таблиц
-- ============================================

ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

-- ============================================
-- AUTO_INCREMENT
-- ============================================

ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;