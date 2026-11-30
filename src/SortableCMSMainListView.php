<?php

namespace Sunnysideup\SortableListView;

use SilverStripe\Core\Extension;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\ORM\DataList;
use UndefinedOffset\SortableGridField\Forms\GridFieldSortableRows;

/**
 * Class \Sunnysideup\SortableListView\SortableCMSMainListView
 *
 * @property \SilverStripe\CMS\Controllers\CMSMain|SortableCMSMainListView $owner
 */
class SortableCMSMainListView extends Extension
{
    public function updateListView($listView)
    {
        $fields = $listView->Fields();
        if ($fields) {
            $field = $fields->dataFieldByName('Page');
            if ($field && $field instanceof GridField) {
                if (!($field->getList() instanceof DataList)) {
                    return;
                }
                $config = $field->getConfig();
                $config->addComponent(GridFieldSortableRows::create('Sort'));
            }
        }
    }
}
