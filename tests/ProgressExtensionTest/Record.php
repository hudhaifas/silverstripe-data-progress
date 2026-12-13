<?php

namespace HudhaifaS\DataProgress\Tests\ProgressExtensionTest;

use SilverStripe\Dev\TestOnly;
use SilverStripe\Forms\DateField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;

/** a record that tracks three fields and a relation */
class Record extends DataObject implements TestOnly {

    private static $table_name = 'DataProgressTest_Record';
    private static $db = [
        'Name' => 'Varchar',
        'Place' => 'Varchar',
        'Born' => 'Date',
    ];
    private static $has_one = [
        'Mentor' => Record::class,
    ];
    private static $progress_fields = [
        'Name' => TextField::class,
        'Place' => TextField::class,
        'Born' => DateField::class,
        'Mentor' => TextField::class,
    ];

}
