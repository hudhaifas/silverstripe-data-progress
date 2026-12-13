<?php

namespace HudhaifaS\DataProgress\Tests\ProgressExtensionTest;

use SilverStripe\Dev\TestOnly;
use SilverStripe\ORM\DataObject;

/** a record that tracks nothing */
class Plain extends DataObject implements TestOnly {

    private static $table_name = 'DataProgressTest_Plain';
    private static $db = [
        'Name' => 'Varchar',
    ];

}
