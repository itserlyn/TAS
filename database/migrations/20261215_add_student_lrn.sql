ALTER TABLE `students`
    ADD COLUMN `student_lrn` VARCHAR(50) NULL AFTER `section_id`,
    ADD CONSTRAINT `uq_students_lrn` UNIQUE (`student_lrn`);
