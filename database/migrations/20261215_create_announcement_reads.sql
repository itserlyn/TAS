CREATE TABLE `announcement_reads` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `announcement_id` BIGINT UNSIGNED NOT NULL,
    `teacher_id` BIGINT UNSIGNED NOT NULL,
    `read_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_announcement_teacher` (`announcement_id`, `teacher_id`),
    INDEX `idx_announcement_reads_teacher` (`teacher_id`),
    CONSTRAINT `fk_announcement_reads_announcement`
        FOREIGN KEY (`announcement_id`) REFERENCES `announcements` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `fk_announcement_reads_teacher`
        FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARACTER SET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
