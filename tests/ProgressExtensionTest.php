<?php

namespace HudhaifaS\DataProgress\Tests;

use HudhaifaS\DataProgress\Tests\ProgressExtensionTest\Listed;
use HudhaifaS\DataProgress\Tests\ProgressExtensionTest\Many;
use HudhaifaS\DataProgress\Tests\ProgressExtensionTest\Plain;
use HudhaifaS\DataProgress\Tests\ProgressExtensionTest\Record;
use LogicException;
use ProgressExtension;
use SilverStripe\Dev\SapphireTest;
use SilverStripe\Forms\SearchableDropdownField;
use SilverStripe\Forms\TextField;

class ProgressExtensionTest extends SapphireTest {

    protected $usesDatabase = true;
    protected static $extra_dataobjects = [Record::class, Plain::class, Listed::class, Many::class];

    private function record(array $data = []) {
        $r = Record::create($data);
        $r->write();
        return $r;
    }

    //////// as it was: these hold before and after this change ////////
    public function testCountsTheTrackedFields() {
        $r = $this->record(['Name' => 'Salem']);
        $p = $r->getProgress();
        $this->assertSame("id{$r->ID}", $p['ObjectID']);
        $this->assertSame(1, $p['Done']);
        $this->assertSame(4, $p['Total']);
        $this->assertEquals(25, $p['Percentage']);
        $this->assertSame(['Place', 'Born', 'Mentor'], $p['Incomplete']);
        $this->assertFalse($p['IsCompleted']);
        $this->assertTrue((bool) $r->IsNotCompleted());
    }

    public function testCompleteWhenAllAreFilled() {
        $m = $this->record(['Name' => 'Huda']);
        $r = $this->record(['Name' => 'Salem', 'Place' => 'Irbid', 'Born' => '1950-01-01', 'MentorID' => $m->ID]);
        $p = $r->getProgress();
        $this->assertSame(4, $p['Done']);
        $this->assertEquals(100, $p['Percentage']);
        $this->assertSame([], $p['Incomplete']);
        $this->assertTrue($p['IsCompleted']);
        $this->assertFalse((bool) $r->IsNotCompleted());
    }

    public function testNothingTrackedGivesNothing() {
        $r = Plain::create(['Name' => 'x']);
        $r->write();
        $this->assertNull($r->getProgress());
        $this->assertNull($r->getProgressBar());
        $this->assertFalse((bool) $r->IsNotCompleted());
        $this->assertNull($r->getImportantItems());
    }

    public function testImportantItemsAreTheEmptyFields() {
        $r = $this->record(['Name' => 'Salem', 'Born' => '1950-01-01']);
        $items = $r->getImportantItems();
        $this->assertSame(['Place', 'Mentor'], array_map(fn($f) => $f->getName(), $items));
        $this->assertSame($r->fieldLabel('Place'), $items[0]->Title());
    }

    public function testTheBarShowsThePercentage() {
        $r = $this->record(['Name' => 'Salem', 'Place' => 'Irbid']);
        $html = (string) $r->getProgressBar();
        $this->assertStringContainsString("id=\"id{$r->ID}\"", $html);
        $this->assertStringContainsString('50', $html);
    }

    //////// new ////////
    public function testTheBarIsAnAccessibleProgressbarWithNoScript() {
        $r = $this->record(['Name' => 'Salem', 'Place' => 'Irbid']);
        $html = (string) $r->getProgressBar();
        $this->assertStringContainsString('role="progressbar"', $html);
        $this->assertStringContainsString('aria-valuenow="50"', $html);
        $this->assertStringContainsString('width: 50%', $html);
        $this->assertStringNotContainsString('<script', $html);
    }

    public function testASaveIsSeenInTheSameRequest() {
        $r = $this->record(['Name' => 'Salem']);
        $this->assertSame(1, $r->getProgress()['Done']);
        $r->Place = 'Irbid';
        $r->write();
        $this->assertSame(2, $r->getProgress()['Done']);
    }

    public function testADeleteForgetsTheCachedProgress() {
        $r = $this->record(['Name' => 'Salem']);
        $id = $r->ID;
        $this->assertSame(1, $r->getProgress()['Done']);
        $r->delete();
        // asking with no result reads the cache: nothing is left for the deleted record
        $this->assertNull(ProgressExtension::cache_progress_check(Record::class, $id));
    }

    public function testFieldsListedByNameAloneGetTheirDefaultFormField() {
        $r = Listed::create(['Name' => 'Salem']);
        $r->write();
        $this->assertSame(['Place', 'Mentor'], $r->getProgress()['Incomplete']);
        $items = $r->getImportantItems();
        $this->assertSame(['Place', 'MentorID'], array_map(fn($f) => $f->getName(), $items));
        $this->assertInstanceOf(TextField::class, $items[0]);
    }

    public function testAHasOneListedByNameAloneIsChosenByItsID() {
        $m = $this->record(['Name' => 'Huda']);
        $r = Listed::create(['Name' => 'Salem', 'Place' => 'Irbid']);
        $r->write();
        $items = $r->getImportantItems();
        $this->assertCount(1, $items);
        $this->assertInstanceOf(SearchableDropdownField::class, $items[0]);
        $this->assertSame('MentorID', $items[0]->getName());
        $this->assertSame($r->fieldLabel('Mentor'), $items[0]->Title());

        $r->MentorID = $m->ID;
        $r->write();
        $this->assertTrue($r->getProgress()['IsCompleted']);
        $this->assertSame([], $r->getImportantItems());
    }

    public function testAManyRelationListedByNameAloneIsRefused() {
        $r = Many::create(['Name' => 'Salem']);
        $r->write();
        $this->assertSame(['Friends'], $r->getProgress()['Incomplete']);
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage("'Friends'");
        $r->getImportantItems();
    }

}
