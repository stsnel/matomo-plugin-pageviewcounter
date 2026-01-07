<?php

namespace Piwik\Plugins\PageViewCounter;

use Piwik\Access;

class PageViewCounter extends \Piwik\Plugin
{
    public static function getPageViewData($idSite, $pageUrl) {
        $pageViewData = Access::getInstance()->doAsSuperUser(function () use ($idSite, $pageUrl) {
            return \Piwik\API\Request::processRequest('Actions.getPageUrl', array(
		'pageUrl' => $pageurl,
		'idSite' => $idSite,
                'period' => "year",
                'date' => "last100",
            ))->getFirstRow()->export()[0];
        });
        return $pageViewData;
    }

}
