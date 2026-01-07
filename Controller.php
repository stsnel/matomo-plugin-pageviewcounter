<?php
namespace Piwik\Plugins\PageViewCounter;

use Piwik\Common;

class Controller extends \Piwik\Plugin\Controller
{
	public function getPageViewData() {
		$request = \Piwik\Request::fromRequest();
		$idSite = $request->getIntegerParameter('idSite', $this->idSite);
		$pageUrl= $request->getStringParameter('pageUrl', $this->pageUrl);

		$data = getPageViewData($idSite, $pageUrl);
		$jsonData= [
			'nb_visits' => $dict['nb_visits'] ?? null,
			'nb_uniq_visitors' => $dict['nb_uniq_visitors'] ?? null,
			'nb_hits' => $dict['nb_hits'] ?? null
		];
		return new \Piwik\Http\JsonResponse($jsonData);
	}
}
