<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Migration_add_class_id_to_exam_class_exams extends CI_Migration
{
    private $table = 'exam_group_class_batch_exams';
    private $class_index = 'idx_exam_group_class_batch_exams_class_id';
    private $class_foreign_key = 'exam_group_class_batch_exams_class_id_fk';

    private function indexExists($index_name)
    {
        return $this->db->query(
            'SHOW INDEX FROM `' . $this->table . '` WHERE Key_name = ?',
            array($index_name)
        )->num_rows() > 0;
    }

    private function foreignKeyExists($constraint_name)
    {
        return $this->db->query(
            'SELECT 1 FROM information_schema.KEY_COLUMN_USAGE ' .
            'WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? LIMIT 1',
            array($this->table, $constraint_name)
        )->num_rows() > 0;
    }

    public function up()
    {
        if (!$this->db->field_exists('class_id', $this->table)) {
            $this->db->query(
                'ALTER TABLE `' . $this->table . '` ADD COLUMN `class_id` INT NULL DEFAULT NULL AFTER `exam`'
            );
        }

        $this->db->query(
            'UPDATE `' . $this->table . '` AS exam_row ' .
            'INNER JOIN `classes` AS class_row ON class_row.`class` = exam_row.`exam` ' .
            'SET exam_row.`class_id` = class_row.`id` ' .
            'WHERE exam_row.`class_id` IS NULL'
        );

        if (!$this->indexExists($this->class_index)) {
            $this->db->query(
                'ALTER TABLE `' . $this->table . '` ADD INDEX `' . $this->class_index . '` (`class_id`)'
            );
        }

        if (!$this->foreignKeyExists($this->class_foreign_key)) {
            $this->db->query(
                'ALTER TABLE `' . $this->table . '` ADD CONSTRAINT `' . $this->class_foreign_key . '` ' .
                'FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL'
            );
        }
    }

    public function down()
    {
        if (!$this->db->field_exists('class_id', $this->table)) {
            return;
        }

        if ($this->foreignKeyExists($this->class_foreign_key)) {
            $this->db->query(
                'ALTER TABLE `' . $this->table . '` DROP FOREIGN KEY `' . $this->class_foreign_key . '`'
            );
        }

        if ($this->indexExists($this->class_index)) {
            $this->db->query(
                'ALTER TABLE `' . $this->table . '` DROP INDEX `' . $this->class_index . '`'
            );
        }

        $this->db->query('ALTER TABLE `' . $this->table . '` DROP COLUMN `class_id`');
    }
}
