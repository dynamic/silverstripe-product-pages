<?php

namespace Dynamic\Products\Task;

use SilverStripe\Dev\BuildTask;
use SilverStripe\ORM\DB;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;

/**
 * Copies Product_Images.ImageID into Product_Images.FileID.
 *
 * Product::$many_many['Images'] changed from Image to File, which renamed the join column.
 * dev/build adds FileID but leaves the old ImageID column in place; this task copies the values.
 * Safe to re-run: only rows whose FileID is still empty are updated.
 */
class ManyImageRelationTask extends BuildTask
{
    protected string $title = 'Product Image Relation Update Task';

    protected static string $description =
        'Copy Product_Images.ImageID into the FileID column used since Images became a File relation.';

    protected static string $commandName = 'product-image-relation-update-task';

    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $columns = array_change_key_case(DB::field_list('Product_Images') ?: [], CASE_LOWER);
        if (!isset($columns['imageid'])) {
            $output->writeln('No Product_Images.ImageID column: nothing to migrate.');
            return Command::SUCCESS;
        }

        DB::query(
            'UPDATE "Product_Images" SET "FileID" = "ImageID"'
            . ' WHERE ("FileID" IS NULL OR "FileID" = 0) AND "ImageID" > 0'
        );
        $updated = DB::affected_rows();
        $total = (int) DB::query('SELECT COUNT(*) FROM "Product_Images"')->value();
        $missing = (int) DB::query(
            'SELECT COUNT(*) FROM "Product_Images" WHERE "FileID" IS NULL OR "FileID" = 0'
        )->value();

        $output->writeln("Updated {$updated} row(s); {$total} total; {$missing} without a file.");

        return $missing === 0 ? Command::SUCCESS : Command::FAILURE;
    }
}
