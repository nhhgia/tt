-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: localhost:3306
-- Thời gian đã tạo: Th6 23, 2026 lúc 11:29 PM
-- Phiên bản máy phục vụ: 8.0.30
-- Phiên bản PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `quanlithietbi`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint NOT NULL,
  `actor_type` enum('admin','user') DEFAULT NULL,
  `actor_id` bigint DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `target_type` varchar(100) DEFAULT NULL,
  `target_id` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `actor_type`, `actor_id`, `action`, `target_type`, `target_id`, `created_at`) VALUES
(1, 'admin', 1, 'created', 'device', 1, '2026-06-21 07:01:54'),
(2, 'user', 1, 'borrowed', 'device', 5, '2026-06-21 07:01:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `admins`
--

CREATE TABLE `admins` (
  `id` bigint NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` text NOT NULL,
  `role` enum('super_admin','branch_admin','school_admin') NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `admins`
--

INSERT INTO `admins` (`id`, `full_name`, `email`, `password_hash`, `role`, `is_active`, `created_at`) VALUES
(1, 'Super Admin', 'admin@quanlithietbi.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', 1, '2026-06-21 07:01:54'),
(2, 'Admin Hà Nội', 'adminhn@quanlithietbi.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'branch_admin', 1, '2026-06-21 07:01:54'),
(3, 'Admin TP.HCM', 'adminhcm@quanlithietbi.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'branch_admin', 1, '2026-06-21 07:01:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `attachments`
--

CREATE TABLE `attachments` (
  `id` bigint NOT NULL,
  `device_id` bigint NOT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `file_url` text,
  `uploaded_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `attachments`
--

INSERT INTO `attachments` (`id`, `device_id`, `file_name`, `file_url`, `uploaded_at`) VALUES
(1, 4, 'bien_ban_bao_duong.pdf', '/uploads/attachments/bien_ban_bao_duong_4.pdf', '2026-06-21 07:01:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `borrow_requests`
--

CREATE TABLE `borrow_requests` (
  `id` bigint NOT NULL,
  `device_id` bigint NOT NULL,
  `user_id` bigint NOT NULL,
  `borrow_time` timestamp NOT NULL,
  `return_time` timestamp NULL DEFAULT NULL,
  `status` enum('requested','borrowed','returned','overdue') DEFAULT 'requested',
  `note` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `borrow_requests`
--

INSERT INTO `borrow_requests` (`id`, `device_id`, `user_id`, `borrow_time`, `return_time`, `status`, `note`, `created_at`) VALUES
(1, 5, 1, '2025-06-20 01:30:00', NULL, 'borrowed', 'Mượn dùng cho tiết học', '2026-06-21 07:01:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `branches`
--

CREATE TABLE `branches` (
  `id` bigint NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` text,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `branches`
--

INSERT INTO `branches` (`id`, `name`, `address`, `phone`, `created_at`) VALUES
(1, 'Chi nhánh Hà Nội', 'Số 123 Đường Giải Phóng, Quận Hoàng Mai, Hà Nội', '0241234567', '2026-06-21 07:00:59'),
(2, 'Chi nhánh TP.HCM', 'Số 456 Đường Nguyễn Văn Linh, Quận 7, TP.HCM', '0287654321', '2026-06-21 07:00:59'),
(3, 'Chi nhánh Hà Nội', 'Số 123 Đường Giải Phóng, Quận Hoàng Mai, Hà Nội', '0241234567', '2026-06-21 07:01:53'),
(4, 'Chi nhánh TP.HCM', 'Số 456 Đường Nguyễn Văn Linh, Quận 7, TP.HCM', '0287654321', '2026-06-21 07:01:53');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` bigint NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `icon` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `icon`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Projector', 'Máy chiếu', NULL, 1, '2026-06-21 07:00:09', '2026-06-21 07:00:09'),
(2, 'Computer', 'Máy tính để bàn / All-in-One', NULL, 1, '2026-06-21 07:00:09', '2026-06-21 07:00:09'),
(3, 'Laptop', 'Máy tính xách tay', NULL, 1, '2026-06-21 07:00:09', '2026-06-21 07:00:09'),
(4, 'Display', 'Tivi, Màn hình', NULL, 1, '2026-06-21 07:00:09', '2026-06-21 07:00:09'),
(5, 'Printer', 'Máy in', NULL, 1, '2026-06-21 07:00:09', '2026-06-21 07:00:09'),
(6, 'Scanner', 'Máy quét tài liệu', NULL, 1, '2026-06-21 07:00:09', '2026-06-21 07:00:09'),
(7, 'Audio', 'Loa, Micro', NULL, 1, '2026-06-21 07:00:09', '2026-06-21 07:00:09'),
(8, 'Interactive', 'Bảng tương tác', NULL, 1, '2026-06-21 07:00:09', '2026-06-21 07:00:09'),
(9, 'Network', 'Thiết bị mạng', NULL, 1, '2026-06-21 07:00:09', '2026-06-21 07:00:09'),
(10, 'Furniture', 'Trang thiết bị khác', NULL, 1, '2026-06-21 07:00:09', '2026-06-21 07:00:09');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `classrooms`
--

CREATE TABLE `classrooms` (
  `id` bigint NOT NULL,
  `school_id` bigint NOT NULL,
  `room_code` varchar(50) NOT NULL,
  `room_name` varchar(255) DEFAULT NULL,
  `floor` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `classrooms`
--

INSERT INTO `classrooms` (`id`, `school_id`, `room_code`, `room_name`, `floor`, `created_at`) VALUES
(1, 1, 'P101', 'Phòng Học 101', 1, '2026-06-21 07:01:00'),
(2, 1, 'P102', 'Phòng Học 102', 1, '2026-06-21 07:01:00'),
(3, 1, 'P201', 'Phòng Máy Tính 201', 2, '2026-06-21 07:01:00'),
(4, 2, 'A01', 'Phòng Học A01', 1, '2026-06-21 07:01:00'),
(5, 2, 'LAB01', 'Phòng Thí Nghiệm', 3, '2026-06-21 07:01:00'),
(6, 3, 'C101', 'Phòng Học C101', 1, '2026-06-21 07:01:00'),
(7, 1, 'P101', 'Phòng Học 101', 1, '2026-06-21 07:01:53'),
(8, 1, 'P102', 'Phòng Học 102', 1, '2026-06-21 07:01:53'),
(9, 1, 'P201', 'Phòng Máy Tính 201', 2, '2026-06-21 07:01:53'),
(10, 2, 'A01', 'Phòng Học A01', 1, '2026-06-21 07:01:53'),
(11, 2, 'LAB01', 'Phòng Thí Nghiệm', 3, '2026-06-21 07:01:53'),
(12, 3, 'C101', 'Phòng Học C101', 1, '2026-06-21 07:01:53');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `devices`
--

CREATE TABLE `devices` (
  `id` bigint NOT NULL,
  `classroom_id` bigint NOT NULL,
  `device_code` varchar(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` bigint DEFAULT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `qr_code` varchar(255) DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `warranty_end` date DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `status` enum('available','borrowed','maintenance','broken') DEFAULT 'available',
  `condition_status` enum('good','fair','bad') DEFAULT 'good',
  `note` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `devices`
--

INSERT INTO `devices` (`id`, `classroom_id`, `device_code`, `name`, `category_id`, `brand`, `model`, `serial_number`, `qr_code`, `purchase_date`, `warranty_end`, `price`, `status`, `condition_status`, `note`, `created_at`, `updated_at`) VALUES
(1, 1, 'DEV001', 'Máy chiếu Epson EB-X41', 1, 'Epson', 'EB-X41', 'SN123456789', 'QR-DEV001', '2023-06-15', '2026-06-15', 12500000.00, 'available', 'good', 'Máy chiếu chính phòng học 101', '2026-06-21 07:01:53', '2026-06-21 07:01:53'),
(2, 1, 'DEV002', 'Máy tính Dell OptiPlex 7090', 2, 'Dell', 'OptiPlex 7090', 'SN987654321', 'QR-DEV002', '2024-01-20', '2027-01-20', 18500000.00, 'available', 'good', NULL, '2026-06-21 07:01:53', '2026-06-21 07:01:53'),
(3, 2, 'DEV003', 'Tivi Samsung 55 inch', 4, 'Samsung', 'UA55T6500', 'SN555666777', 'QR-DEV003', '2023-09-10', '2026-09-10', 9500000.00, 'available', 'good', NULL, '2026-06-21 07:01:53', '2026-06-21 07:01:53'),
(4, 3, 'DEV004', 'Máy in HP LaserJet Pro', 5, 'HP', 'MFP M428fdw', 'SN444555666', 'QR-DEV004', '2022-11-05', '2025-11-05', 7200000.00, 'maintenance', 'fair', 'Đang bảo dưỡng', '2026-06-21 07:01:53', '2026-06-21 07:01:53'),
(5, 1, 'DEV005', 'Laptop Lenovo ThinkPad X1', 3, 'Lenovo', 'ThinkPad X1 Carbon', 'SN111222333', 'QR-DEV005', '2024-03-01', '2027-03-01', 28500000.00, 'borrowed', 'good', 'Đang mượn bởi GV Nguyễn Văn A', '2026-06-21 07:01:53', '2026-06-21 07:01:53'),
(6, 4, 'DEV006', 'Bảng tương tác Smart Board', 8, 'Smart', 'SB-75', 'SN999888777', 'QR-DEV006', '2023-12-12', '2026-12-12', 45000000.00, 'available', 'good', NULL, '2026-06-21 07:01:53', '2026-06-21 07:01:53'),
(7, 2, 'DEV007', 'Loa Bluetooth JBL', 7, 'JBL', 'Flip 6', 'SN777888999', 'QR-DEV007', '2024-05-20', NULL, 1850000.00, 'available', 'good', NULL, '2026-06-21 07:01:53', '2026-06-21 07:01:53'),
(8, 3, 'DEV008', 'Máy tính All-in-One Acer', 2, 'Acer', 'Aspire C24', 'SN222333444', 'QR-DEV008', '2023-08-08', '2026-08-08', 13900000.00, 'broken', 'bad', 'Màn hình bị hỏng', '2026-06-21 07:01:53', '2026-06-21 07:01:53'),
(9, 5, 'DEV009', 'Máy quét tài liệu Canon', 6, 'Canon', 'DR-C225', 'SN666777888', 'QR-DEV009', '2024-02-15', '2027-02-15', 6500000.00, 'available', 'good', NULL, '2026-06-21 07:01:53', '2026-06-21 07:01:53'),
(10, 6, 'DEV010', 'Router WiFi TP-Link', 9, 'TP-Link', 'Archer AX73', 'SN333444555', 'QR-DEV010', '2024-04-10', '2026-04-10', 2850000.00, 'available', 'good', NULL, '2026-06-21 07:01:53', '2026-06-21 07:01:53');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `device_histories`
--

CREATE TABLE `device_histories` (
  `id` bigint NOT NULL,
  `device_id` bigint NOT NULL,
  `type` enum('repair','maintenance','incident','warranty','transfer') NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `status` varchar(100) DEFAULT NULL,
  `cost` decimal(15,2) DEFAULT '0.00',
  `performed_by` varchar(255) DEFAULT NULL,
  `from_location` varchar(255) DEFAULT NULL,
  `to_location` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `device_histories`
--

INSERT INTO `device_histories` (`id`, `device_id`, `type`, `title`, `description`, `status`, `cost`, `performed_by`, `from_location`, `to_location`, `start_date`, `end_date`, `created_at`) VALUES
(1, 4, 'maintenance', 'Bảo dưỡng máy in', 'Thay mực và làm sạch đầu in', 'completed', 450000.00, 'Lê Văn C', NULL, NULL, NULL, NULL, '2026-06-21 07:01:54'),
(2, 8, 'repair', 'Sửa chữa máy tính', 'Thay màn hình bị hỏng', 'in_progress', 2500000.00, 'Lê Văn C', NULL, NULL, NULL, NULL, '2026-06-21 07:01:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `employer`
--

CREATE TABLE `employer` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `schools`
--

CREATE TABLE `schools` (
  `id` bigint NOT NULL,
  `branch_id` bigint NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `schools`
--

INSERT INTO `schools` (`id`, `branch_id`, `name`, `address`, `created_at`) VALUES
(1, 1, 'Trường THPT Lê Lợi', 'Số 45 Đường Trần Phú, Hà Đông, Hà Nội', '2026-06-21 07:01:00'),
(2, 1, 'Trường THCS Nguyễn Tất Thành', 'Số 78 Đường La Thành, Đống Đa, Hà Nội', '2026-06-21 07:01:00'),
(3, 2, 'Trường THPT Trần Phú', 'Số 112 Đường Nguyễn Thị Minh Khai, Quận 3, TP.HCM', '2026-06-21 07:01:00'),
(6, 2, 'Trường THPT Trần Phú', 'Số 112 Đường Nguyễn Thị Minh Khai, Quận 3, TP.HCM', '2026-06-21 07:01:53');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` bigint NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` text NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('teacher','technician','staff') DEFAULT 'teacher',
  `school_id` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `phone`, `role`, `school_id`, `created_at`) VALUES
(1, 'Nguyễn Văn A', 'nguyenvana@school.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0912345678', 'teacher', 1, '2026-06-21 07:01:54'),
(2, 'Trần Thị B', 'tranthib@school.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0987654321', 'teacher', 1, '2026-06-21 07:01:54'),
(3, 'Lê Văn C', 'levanc@school.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0978123456', 'technician', 2, '2026-06-21 07:01:54'),
(4, 'Phạm Thị D', 'phamthid@school.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901234567', 'staff', 3, '2026-06-21 07:01:54');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `attachments`
--
ALTER TABLE `attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `device_id` (`device_id`);

--
-- Chỉ mục cho bảng `borrow_requests`
--
ALTER TABLE `borrow_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_borrow_device` (`device_id`),
  ADD KEY `idx_borrow_user` (`user_id`);

--
-- Chỉ mục cho bảng `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Chỉ mục cho bảng `classrooms`
--
ALTER TABLE `classrooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `school_id` (`school_id`);

--
-- Chỉ mục cho bảng `devices`
--
ALTER TABLE `devices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `device_code` (`device_code`),
  ADD KEY `classroom_id` (`classroom_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `idx_device_status` (`status`);

--
-- Chỉ mục cho bảng `device_histories`
--
ALTER TABLE `device_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_history_device` (`device_id`);

--
-- Chỉ mục cho bảng `employer`
--
ALTER TABLE `employer`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `schools`
--
ALTER TABLE `schools`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `school_id` (`school_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `attachments`
--
ALTER TABLE `attachments`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `borrow_requests`
--
ALTER TABLE `borrow_requests`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `branches`
--
ALTER TABLE `branches`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `classrooms`
--
ALTER TABLE `classrooms`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `devices`
--
ALTER TABLE `devices`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `device_histories`
--
ALTER TABLE `device_histories`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `employer`
--
ALTER TABLE `employer`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `schools`
--
ALTER TABLE `schools`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `attachments`
--
ALTER TABLE `attachments`
  ADD CONSTRAINT `attachments_ibfk_1` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `borrow_requests`
--
ALTER TABLE `borrow_requests`
  ADD CONSTRAINT `borrow_requests_ibfk_1` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  ADD CONSTRAINT `borrow_requests_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ràng buộc cho bảng `classrooms`
--
ALTER TABLE `classrooms`
  ADD CONSTRAINT `classrooms_ibfk_1` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `devices`
--
ALTER TABLE `devices`
  ADD CONSTRAINT `devices_ibfk_1` FOREIGN KEY (`classroom_id`) REFERENCES `classrooms` (`id`),
  ADD CONSTRAINT `devices_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Ràng buộc cho bảng `device_histories`
--
ALTER TABLE `device_histories`
  ADD CONSTRAINT `device_histories_ibfk_1` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `schools`
--
ALTER TABLE `schools`
  ADD CONSTRAINT `schools_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
