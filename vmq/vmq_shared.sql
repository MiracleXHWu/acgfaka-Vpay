-- ============================================================
-- 青柚支付 · 共用发卡数据库导入脚本（vmq_ 表前缀）
-- 适用：面板只能新建表、不能新建数据库
-- 安全特性：
--   * 仅创建 vmq_ 开头的 7 张表，绝不 DROP、绝不改动发卡已有表
--   * CREATE TABLE IF NOT EXISTS，可反复执行
--   * INSERT IGNORE，重复导入不会重置你已修改的后台密码
--   * InnoDB 引擎（支持事务）+ utf8mb4（可存 emoji）
-- 前置：.env 中 PREFIX 必须填 vmq_
-- 说明：不导入本脚本也能运行——程序首次访问会自动补建表与字段；
--       若数据库账号无建表权限，则必须手工导入本脚本。
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8mb4;
SET time_zone = "+00:00";

--
-- 订单表
--
CREATE TABLE IF NOT EXISTS `vmq_pay_order` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `close_date` bigint NOT NULL,
  `create_date` bigint NOT NULL,
  `is_auto` int NOT NULL,
  `notify_url` varchar(255) DEFAULT NULL,
  `order_id` varchar(255) DEFAULT NULL,
  `param` varchar(255) DEFAULT NULL,
  `pay_date` bigint NOT NULL,
  `pay_id` varchar(255) DEFAULT NULL,
  `pay_url` varchar(255) DEFAULT NULL,
  `price` double NOT NULL,
  `really_price` double NOT NULL,
  `return_url` varchar(255) DEFAULT NULL,
  `state` int NOT NULL,
  `type` int NOT NULL,
  `user_id` bigint NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 收款二维码表
--
CREATE TABLE IF NOT EXISTS `vmq_pay_qrcode` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `pay_url` varchar(255) DEFAULT NULL,
  `price` double NOT NULL,
  `type` int NOT NULL,
  `user_id` bigint NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 注册用户表（用户中心，多用户收款）
--
CREATE TABLE IF NOT EXISTS `vmq_user` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `username` varchar(64) NOT NULL,
  `password` varchar(255) NOT NULL DEFAULT '',
  `api_key` varchar(64) NOT NULL DEFAULT '',
  `wxpay` varchar(512) NOT NULL DEFAULT '',
  `zfbpay` varchar(512) NOT NULL DEFAULT '',
  `status` tinyint NOT NULL DEFAULT 1,
  `expire_time` bigint NOT NULL DEFAULT 0,
  `create_time` bigint NOT NULL DEFAULT 0,
  `last_login` bigint NOT NULL DEFAULT 0,
  `lastheart` bigint NOT NULL DEFAULT 0,
  `lastpay` bigint NOT NULL DEFAULT 0,
  `jkstate` tinyint NOT NULL DEFAULT -1,
  `remark` varchar(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_username` (`username`),
  KEY `idx_api_key` (`api_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 续费订单表（用户月付）
--
CREATE TABLE IF NOT EXISTS `vmq_renew_order` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `order_id` varchar(64) NOT NULL DEFAULT '',
  `user_id` bigint NOT NULL DEFAULT 0,
  `months` int NOT NULL DEFAULT 1,
  `amount` double NOT NULL DEFAULT 0,
  `really_price` double NOT NULL DEFAULT 0,
  `type` tinyint NOT NULL DEFAULT 1,
  `state` tinyint NOT NULL DEFAULT 0,
  `pay_url` varchar(512) NOT NULL DEFAULT '',
  `create_time` bigint NOT NULL DEFAULT 0,
  `pay_date` bigint NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_order_id` (`order_id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_state` (`state`),
  KEY `idx_really` (`really_price`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 用户级配置表（普通用户自己的回调地址 / 订单有效期等）
-- 主键按 (user_id, vkey) 唯一，与全站的 vmq_setting 隔离
--
CREATE TABLE IF NOT EXISTS `vmq_user_setting` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `user_id` bigint NOT NULL DEFAULT 0,
  `vkey` varchar(64) NOT NULL DEFAULT '',
  `vvalue` text,
  `update_time` bigint NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_key` (`user_id`,`vkey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 系统设置表（后台账号、通讯密钥、回调地址等都在这）
--
CREATE TABLE IF NOT EXISTS `vmq_setting` (
  `vkey` varchar(255) NOT NULL,
  `vvalue` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`vkey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 临时金额表（扫码支付时暂存金额与订单号）
--
CREATE TABLE IF NOT EXISTS `vmq_tmp_price` (
  `price` varchar(255) NOT NULL,
  `oid` varchar(255) NOT NULL,
  PRIMARY KEY (`price`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 初始数据：INSERT IGNORE，已存在则跳过，不会覆盖你改过的密码
--
INSERT IGNORE INTO `vmq_setting` (`vkey`, `vvalue`) VALUES
('user', 'admin'),
('pass', 'admin'),
('notifyUrl', ''),
('returnUrl', ''),
('key', ''),
('lastheart', '0'),
('lastpay', '0'),
('jkstate', '-1'),
('close', '5'),
('payQf', '1'),
('wxpay', ''),
('zfbpay', ''),
('renewPrice', '9.9'),
('renewMonths', '1'),
('trialDays', '3'),
('allowRegister', '1');
