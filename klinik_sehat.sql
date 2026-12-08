-- =========================================================
-- DATABASE : klinik_sehat
-- Sistem Informasi Rekam Medis Elektronik - Klinik Sehat
-- Import file ini melalui phpMyAdmin / MySQL XAMPP.
-- =========================================================

CREATE DATABASE IF NOT EXISTS `klinik_sehat`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `klinik_sehat`;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS `clinic_notifications`;
DROP TABLE IF EXISTS `visits`;
DROP TABLE IF EXISTS `doctors`;
DROP TABLE IF EXISTS `departments`;
DROP TABLE IF EXISTS `patients`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('resepsionis','dokter','perawat','apoteker') NOT NULL DEFAULT 'resepsionis',
  `nohp` varchar(20) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `patients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `medical_record_number` varchar(255) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `name` varchar(255) NOT NULL,
  `age` tinyint unsigned NOT NULL,
  `gender` enum('Laki-laki','Perempuan') NOT NULL,
  `blood_type` enum('A','B','AB','O') DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `guarantor` enum('Umum','BPJS','Asuransi') NOT NULL DEFAULT 'Umum',
  `drug_allergy` varchar(255) DEFAULT NULL,
  `emergency_contact` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `patients_medical_record_number_unique` (`medical_record_number`),
  UNIQUE KEY `patients_nik_unique` (`nik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `departments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `doctors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `department_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `specialty` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `doctors_department_id_foreign` (`department_id`),
  CONSTRAINT `doctors_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `visits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `patient_id` bigint unsigned NOT NULL,
  `department_id` bigint unsigned NOT NULL,
  `doctor_id` bigint unsigned NOT NULL,
  `visit_date` date NOT NULL,
  `schedule` time NOT NULL,
  `complaint` text DEFAULT NULL,
  `checked_in` tinyint(1) NOT NULL DEFAULT 0,
  `priority` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('Belum hadir','Menunggu TTV','Siap diperiksa','Diperiksa','Selesai','Batal') NOT NULL DEFAULT 'Belum hadir',
  `queue_number` int unsigned DEFAULT NULL,
  `checked_in_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `visits_patient_id_foreign` (`patient_id`),
  KEY `visits_department_id_foreign` (`department_id`),
  KEY `visits_doctor_id_foreign` (`doctor_id`),
  KEY `visits_visit_date_status_index` (`visit_date`,`status`),
  CONSTRAINT `visits_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `visits_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `visits_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `clinic_notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- DATA AWAL
-- =========================================================

INSERT INTO `users` (`id`,`name`,`email`,`password`,`role`,`nohp`,`remember_token`,`created_at`,`updated_at`) VALUES
(1,'Sari Wulandari','resepsionis@kliniksihat.id','$2y$12$fiDbcAUQCoemc3qOyMd6N.UYBSyn3fRHYHmWQZF7bp1CXP/ic04Xy','resepsionis','081234567800',NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(2,'dr. Andika Pratama','dokter@kliniksihat.id','$2y$12$fiDbcAUQCoemc3qOyMd6N.UYBSyn3fRHYHmWQZF7bp1CXP/ic04Xy','dokter','081234567801',NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(3,'Rina Anggraini','perawat@kliniksihat.id','$2y$12$fiDbcAUQCoemc3qOyMd6N.UYBSyn3fRHYHmWQZF7bp1CXP/ic04Xy','perawat','081234567802',NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(4,'Nisa Amelia','apoteker@kliniksihat.id','$2y$12$fiDbcAUQCoemc3qOyMd6N.UYBSyn3fRHYHmWQZF7bp1CXP/ic04Xy','apoteker','081234567803',NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00');

INSERT INTO `departments` (`id`,`name`,`created_at`,`updated_at`) VALUES
(1,'Umum','2026-11-30 03:40:00','2026-11-30 03:40:00'),
(2,'Gigi','2026-11-30 03:40:00','2026-11-30 03:40:00'),
(3,'Anak','2026-11-30 03:40:00','2026-11-30 03:40:00');

INSERT INTO `doctors` (`id`,`department_id`,`name`,`specialty`,`created_at`,`updated_at`) VALUES
(1,1,'dr. Andika Pratama',NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(2,2,'drg. Bima Aditya',NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(3,3,'dr. Maya Sari',NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00');

INSERT INTO `patients` (`id`,`medical_record_number`,`nik`,`name`,`age`,`gender`,`blood_type`,`phone`,`address`,`guarantor`,`drug_allergy`,`emergency_contact`,`created_at`,`updated_at`) VALUES
(1,'RM-00001','2626262226262266','Rizky Pratama',28,'Laki-laki','O','081234567801','Bandung','Umum',NULL,NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(2,'RM-00002','3273012201990002','Siti Nurhaliza',34,'Perempuan','A','081234567802','Bandung','Umum','Alergi Penisilin',NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(3,'RM-00003','3273012301850003','Budi Santoso',41,'Laki-laki','B','081234567803','Bandung','Umum',NULL,NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(4,'RM-00004','3273012406200004','Dewi Lestari',6,'Perempuan','O','081234567804','Bandung','Umum','Alergi Amoxicillin',NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(5,'RM-00005','3273012501740005','Agus Setiawan',52,'Laki-laki','AB','081234567805','Bandung','Umum','Alergi Sulfa',NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(6,'RM-00006','3273012604010006','Maya Putri',25,'Perempuan','A','081234567806','Bandung','BPJS',NULL,NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(7,'RM-00007','3273012701890007','Hendra Wijaya',37,'Laki-laki','B','081234567807','Bandung','Umum',NULL,NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(8,'RM-00008','3273012805230008','Nur Aini',3,'Perempuan','O','081234567808','Bandung','Umum',NULL,NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(9,'RM-00009','3273012908810009','Lina Marlina',45,'Perempuan','A','081234567809','Bandung','Asuransi',NULL,NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(10,'RM-00010','3273013001900010','Joko Santoso',36,'Laki-laki','O','081234567810','Bandung','Umum',NULL,NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(11,'RM-00011','3273013101950011','Eka Wulandari',31,'Perempuan','B','081234567811','Bandung','Umum',NULL,NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00');

INSERT INTO `visits` (`id`,`patient_id`,`department_id`,`doctor_id`,`visit_date`,`schedule`,`complaint`,`checked_in`,`priority`,`status`,`queue_number`,`checked_in_at`,`created_at`,`updated_at`) VALUES
(1,1,1,1,'2026-11-30','08:10:00','Keluhan umum',1,0,'Diperiksa',1,'2026-11-30 03:40:00','2026-11-30 03:40:00','2026-11-30 03:40:00'),
(2,2,1,1,'2026-11-30','08:25:00','Keluhan umum',1,0,'Siap diperiksa',2,'2026-11-30 03:40:00','2026-11-30 03:40:00','2026-11-30 03:40:00'),
(3,3,2,2,'2026-11-30','08:40:00','Keluhan umum',1,0,'Menunggu TTV',3,'2026-11-30 03:40:00','2026-11-30 03:40:00','2026-11-30 03:40:00'),
(4,4,3,3,'2026-11-30','08:55:00','Keluhan umum',1,0,'Menunggu TTV',4,'2026-11-30 03:40:00','2026-11-30 03:40:00','2026-11-30 03:40:00'),
(5,5,1,1,'2026-11-30','09:10:00','Keluhan umum',1,0,'Menunggu TTV',5,'2026-11-30 03:40:00','2026-11-30 03:40:00','2026-11-30 03:40:00'),
(6,6,1,1,'2026-11-30','09:25:00','Keluhan umum',1,0,'Siap diperiksa',6,'2026-11-30 03:40:00','2026-11-30 03:40:00','2026-11-30 03:40:00'),
(7,7,2,2,'2026-11-30','09:40:00','Keluhan umum',0,0,'Belum hadir',7,NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(8,8,3,3,'2026-11-30','09:50:00','Keluhan umum',0,0,'Belum hadir',8,NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(9,9,1,1,'2026-11-30','07:50:00','Keluhan umum',1,0,'Selesai',9,'2026-11-30 03:40:00','2026-11-30 03:40:00','2026-11-30 03:40:00'),
(10,10,1,1,'2026-11-30','07:30:00','Keluhan umum',1,0,'Selesai',10,'2026-11-30 03:40:00','2026-11-30 03:40:00','2026-11-30 03:40:00'),
(11,11,1,1,'2026-11-30','10:30:00','Keluhan umum',0,0,'Belum hadir',11,NULL,'2026-11-30 03:40:00','2026-11-30 03:40:00');

INSERT INTO `clinic_notifications` (`id`,`title`,`message`,`is_read`,`created_at`,`updated_at`) VALUES
(1,'Nama mirip terdeteksi','Nama mirip: Budi Santoso dan Budi Setiawan. Periksa NIK sebelum membuat kunjungan agar data tidak tertukar.',0,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(2,'Pra-registrasi baru','Eka Wulandari melakukan pra-registrasi untuk poli Umum pukul 10:30.',0,'2026-11-30 03:40:00','2026-11-30 03:40:00'),
(3,'Pra-registrasi baru','Doni Saputra melakukan pra-registrasi untuk poli Gigi pukul 11:00.',0,'2026-11-30 03:40:00','2026-11-30 03:40:00');

ALTER TABLE `users` AUTO_INCREMENT=5;
ALTER TABLE `departments` AUTO_INCREMENT=4;
ALTER TABLE `doctors` AUTO_INCREMENT=4;
ALTER TABLE `patients` AUTO_INCREMENT=12;
ALTER TABLE `visits` AUTO_INCREMENT=12;
ALTER TABLE `clinic_notifications` AUTO_INCREMENT=4;

-- Login demo (semua password: Sehat2026):
-- Resepsionis : resepsionis@kliniksihat.id
-- Dokter      : dokter@kliniksihat.id
-- Perawat     : perawat@kliniksihat.id
-- Apoteker    : apoteker@kliniksihat.id