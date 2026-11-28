-- ============================================================
-- V免签 · 共用发卡数据库导入脚本（vmq_ 表前缀）
-- 适用：面板只能新建表、不能新建数据库
-- 安全特性：
--   * 仅创建 vmq_ 开头的 4 张表，绝不 DROP、绝不改动发卡已有表
--   * CREATE TABLE IF NOT EXISTS，可反复执行
--   * INSERT IGNORE，重复导入不会重置你已修改的后台密码
--   * InnoDB 引擎（支持事务）+ utf8mb4（可存 emoji）
-- 前置：.env 中 PREFIX 必须填 vmq_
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 收款二维码表
--
CREATE TABLE IF NOT EXISTS `vmq_pay_qrcode` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `pay_url` varchar(255) DEFAULT NULL,
  `price` double NOT NULL,
  `type` int NOT NULL,
  PRIMARY KEY (`id`)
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
('zfbpay', '');
