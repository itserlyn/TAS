UPDATE `attendance`
SET `status` = 'Absent'
WHERE `status` = 'Excused Absence';

ALTER TABLE `attendance`
    MODIFY COLUMN `status` ENUM('Present', 'Absent', 'Late') NOT NULL;
