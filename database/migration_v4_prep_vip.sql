-- Add VIP discount setting (safe to re-run)
INSERT IGNORE INTO `settings` (`setting_key`, `setting_value`) VALUES ('vip_discount_percent', '20');

-- Sample VIP customer for testing (phone: 0771234567)
INSERT INTO `customers` (`user_id`, `customer_name`, `phone`)
SELECT NULL, 'VIP Member', '0771234567'
WHERE NOT EXISTS (SELECT 1 FROM `customers` WHERE `phone` = '0771234567');

INSERT IGNORE INTO `vip_customers` (`customer_id`)
SELECT `customer_id` FROM `customers` WHERE `phone` = '0771234567' LIMIT 1;
