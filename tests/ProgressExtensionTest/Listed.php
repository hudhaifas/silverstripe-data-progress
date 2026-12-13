<?php

namespace HudhaifaS\DataProgress\Tests\ProgressExtensionTest;

use SilverStripe\Dev\TestOnly;
use SilverStripe\ORM\DataObject;

/** a record that lists its tracked fields, a has_one among them, by name only */
class Listed extends DataObject implements TestOnly {

    private static $table_name = 'DataProgressTest_Listed';
    private static $db = [
        'Name' => 'Varchar',
        'Place' => 'Varchar',
    ];
    private static $has_one = [
        'Mentor' => Record::class,
    ];
    private static $progress_fields = ['Name', 'Place', 'Mentor'];

}
