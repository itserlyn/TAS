ALTER TABLE `sections`
    MODIFY COLUMN `day_of_week` SET(
        'Monday',
        'Tuesday',
        'Wednesday',
        'Thursday',
        'Friday'
    ) NOT NULL,
    ADD COLUMN `start_date` DATE NULL AFTER `day_of_week`,
    ADD COLUMN `end_date` DATE NULL AFTER `start_date`;

UPDATE `sections`
SET
    `start_date` = DATE(`created_at`),
    `end_date` = DATE_ADD(DATE(`created_at`), INTERVAL 1 YEAR)
WHERE `start_date` IS NULL OR `end_date` IS NULL;

ALTER TABLE `sections`
    MODIFY COLUMN `start_date` DATE NOT NULL,
    MODIFY COLUMN `end_date` DATE NOT NULL,
    ADD CONSTRAINT `chk_sections_valid_date_range`
        CHECK (`end_date` >= `start_date`);
