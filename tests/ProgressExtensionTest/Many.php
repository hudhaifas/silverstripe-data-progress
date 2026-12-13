<?php

namespace HudhaifaS\DataProgress\Tests\ProgressExtensionTest;

use SilverStripe\Dev\TestOnly;
use SilverStripe\ORM\DataObject;

/** a record that lists a many_many relation by name only, which has no single field to fill */
class Many extends DataObject implements TestOnly {

    private static $table_name = 'DataProgressTest_Many';
    private static $db = [
        'Name' => 'Varchar',
    ];
    private static $many_many = [
        'Friends' => Plain::class,
    ];
    private static $progress_fields = ['Name', 'Friends'];

}
