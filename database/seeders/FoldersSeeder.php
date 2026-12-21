<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoldersSeeder extends Seeder
{
    /**
     * Seed the `folders` table (29 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'parent_id' => null, 'name' => 's', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-06-13 12:30:48', 'updated_at' => '2026-06-13 12:42:48', 'deleted_at' => '2026-06-13 12:42:48'],
            ['id' => 2, 'parent_id' => null, 'name' => 'HR', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-07-28 15:59:42', 'updated_at' => '2026-09-19 12:02:35', 'deleted_at' => '2026-09-19 12:02:35'],
            ['id' => 3, 'parent_id' => null, 'name' => 'PRO', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-11 09:41:13', 'updated_at' => '2026-09-11 09:52:00', 'deleted_at' => '2026-09-11 09:52:00'],
            ['id' => 4, 'parent_id' => null, 'name' => 'dfr', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-11 10:01:59', 'updated_at' => '2026-09-11 10:02:02', 'deleted_at' => '2026-09-11 10:02:02'],
            ['id' => 5, 'parent_id' => null, 'name' => 'efef', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-11 10:02:09', 'updated_at' => '2026-09-11 10:02:16', 'deleted_at' => '2026-09-11 10:02:16'],
            ['id' => 6, 'parent_id' => null, 'name' => 'hhh', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-19 11:54:31', 'updated_at' => '2026-09-19 11:55:55', 'deleted_at' => '2026-09-19 11:55:55'],
            ['id' => 7, 'parent_id' => null, 'name' => 'HR', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-19 12:06:51', 'updated_at' => '2026-09-19 12:07:11', 'deleted_at' => '2026-09-19 12:07:11'],
            ['id' => 8, 'parent_id' => null, 'name' => 'HR', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-19 12:07:15', 'updated_at' => '2026-09-19 12:19:30', 'deleted_at' => '2026-09-19 12:19:30'],
            ['id' => 9, 'parent_id' => null, 'name' => 'Mostech', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-19 12:07:26', 'updated_at' => '2026-09-19 12:07:45', 'deleted_at' => '2026-09-19 12:07:45'],
            ['id' => 10, 'parent_id' => null, 'name' => 'Mostech', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-19 12:07:55', 'updated_at' => '2026-09-19 12:11:33', 'deleted_at' => '2026-09-19 12:11:33'],
            ['id' => 11, 'parent_id' => 8, 'name' => 'Mostech', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-19 12:11:39', 'updated_at' => '2026-09-19 12:19:30', 'deleted_at' => '2026-09-19 12:19:30'],
            ['id' => 12, 'parent_id' => null, 'name' => 'HR', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-19 12:19:39', 'updated_at' => '2026-09-19 12:52:10', 'deleted_at' => '2026-09-19 12:52:10'],
            ['id' => 13, 'parent_id' => 12, 'name' => 'Mostech', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-19 12:19:53', 'updated_at' => '2026-09-19 12:52:10', 'deleted_at' => '2026-09-19 12:52:10'],
            ['id' => 14, 'parent_id' => 12, 'name' => 'Customers', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-19 12:30:03', 'updated_at' => '2026-09-19 12:52:10', 'deleted_at' => '2026-09-19 12:52:10'],
            ['id' => 15, 'parent_id' => 14, 'name' => 'Probim', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-19 12:30:16', 'updated_at' => '2026-09-19 12:52:10', 'deleted_at' => '2026-09-19 12:52:10'],
            ['id' => 16, 'parent_id' => 14, 'name' => 'something', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-19 12:32:18', 'updated_at' => '2026-09-19 12:52:10', 'deleted_at' => '2026-09-19 12:52:10'],
            ['id' => 17, 'parent_id' => null, 'name' => 'HR', 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-09-19 12:52:17', 'updated_at' => '2026-09-19 12:52:17', 'deleted_at' => null],
            ['id' => 18, 'parent_id' => 17, 'name' => 'Mostech', 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-09-19 12:52:28', 'updated_at' => '2026-09-19 12:52:28', 'deleted_at' => null],
            ['id' => 19, 'parent_id' => null, 'name' => 'Confidential', 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-09-19 13:12:29', 'updated_at' => '2026-09-19 13:12:29', 'deleted_at' => null],
            ['id' => 20, 'parent_id' => null, 'name' => 'Mostech', 'created_by' => 3, 'deleted_by' => null, 'created_at' => '2026-09-19 13:25:14', 'updated_at' => '2026-09-19 13:25:21', 'deleted_at' => null],
            ['id' => 21, 'parent_id' => null, 'name' => 'Test', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-22 10:08:28', 'updated_at' => '2026-09-22 10:09:50', 'deleted_at' => '2026-09-22 10:09:50'],
            ['id' => 22, 'parent_id' => 21, 'name' => 'test sub', 'created_by' => 1, 'deleted_by' => 1, 'created_at' => '2026-09-22 10:08:35', 'updated_at' => '2026-09-22 10:08:39', 'deleted_at' => '2026-09-22 10:08:39'],
            ['id' => 23, 'parent_id' => 20, 'name' => 'Dubai', 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-09-22 16:26:00', 'updated_at' => '2026-09-22 16:26:00', 'deleted_at' => null],
            ['id' => 24, 'parent_id' => 18, 'name' => 'Dubai', 'created_by' => 31, 'deleted_by' => 31, 'created_at' => '2026-09-22 16:30:42', 'updated_at' => '2026-09-22 16:33:40', 'deleted_at' => '2026-09-22 16:33:40'],
            ['id' => 25, 'parent_id' => 18, 'name' => 'Dubai', 'created_by' => 31, 'deleted_by' => 31, 'created_at' => '2026-09-22 16:33:49', 'updated_at' => '2026-09-22 16:35:37', 'deleted_at' => '2026-09-22 16:35:37'],
            ['id' => 26, 'parent_id' => 18, 'name' => 'Dubai', 'created_by' => 31, 'deleted_by' => 31, 'created_at' => '2026-09-22 16:35:47', 'updated_at' => '2026-09-22 16:36:17', 'deleted_at' => '2026-09-22 16:36:17'],
            ['id' => 27, 'parent_id' => 19, 'name' => 'super confidential', 'created_by' => 31, 'deleted_by' => null, 'created_at' => '2026-09-22 16:36:29', 'updated_at' => '2026-09-22 16:36:29', 'deleted_at' => null],
            ['id' => 28, 'parent_id' => 27, 'name' => 'useless', 'created_by' => 31, 'deleted_by' => 31, 'created_at' => '2026-09-22 16:36:38', 'updated_at' => '2026-09-22 16:39:46', 'deleted_at' => '2026-09-22 16:39:46'],
            ['id' => 29, 'parent_id' => 27, 'name' => 'nothing', 'created_by' => 31, 'deleted_by' => null, 'created_at' => '2026-09-22 16:39:51', 'updated_at' => '2026-09-22 16:39:51', 'deleted_at' => null],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('folders')->insert($chunk);
        }
    }
}
