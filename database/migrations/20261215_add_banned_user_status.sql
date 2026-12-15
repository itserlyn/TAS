ALTER TABLE `users`
    MODIFY COLUMN `status` ENUM('active', 'inactive', 'banned')
    NOT NULL DEFAULT 'active';
