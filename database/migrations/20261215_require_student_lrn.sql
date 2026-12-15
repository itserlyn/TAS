-- Backfill every existing student with their real LRN before running this migration.
ALTER TABLE `students`
    MODIFY COLUMN `student_lrn` VARCHAR(50) NOT NULL;
