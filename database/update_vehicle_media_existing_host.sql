-- Chỉ chạy file này trên database website ĐÃ cài trước đó.
-- Website cài mới bằng autolux_inet_dump.sql không cần chạy file này.

ALTER TABLE `vehicle_images`
    ADD COLUMN `media_type` VARCHAR(20) NOT NULL DEFAULT 'image' AFTER `thumbnail_path`,
    ADD COLUMN `mime_type` VARCHAR(100) NULL AFTER `media_type`,
    ADD COLUMN `original_name` VARCHAR(255) NULL AFTER `mime_type`,
    ADD COLUMN `file_size` BIGINT UNSIGNED NULL AFTER `original_name`,
    ADD INDEX `vehicle_images_vehicle_id_media_type_index` (`vehicle_id`, `media_type`);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_10_11_000004_add_media_fields_to_vehicle_images_table', COALESCE(MAX(`batch`), 0) + 1
FROM `migrations`
HAVING SUM(`migration` = '2026_10_11_000004_add_media_fields_to_vehicle_images_table') = 0;
