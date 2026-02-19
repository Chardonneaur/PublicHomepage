<?php
/**
 * Matomo - free/libre analytics platform
 *
 * @link https://matomo.org
 * @license http://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\PublicHomepage;

use Piwik\Common;
use Piwik\Nonce;
use Piwik\Option;
use Piwik\Piwik;
use Piwik\Plugins\PrivacyManager\Config as PrivacyConfig;
use Piwik\Plugins\SitesManager\API as SitesManagerApi;
use Piwik\Url;
use Piwik\View;

class Controller extends \Piwik\Plugin\ControllerAdmin
{
    public const CONTENT_OPTION = 'PublicHomepage.customContent';
    private const EDIT_NONCE = 'PublicHomepage.manageContent';

    public function index(): string
    {
        $view = new View('@PublicHomepage/index');
        $this->setBasicVariablesViewAs($view, 'basic');

        $sites = SitesManagerApi::getInstance()->getSitesWithAtLeastViewAccess();
        $view->sites = array_map(static function (array $site): array {
            return [
                'name' => $site['name'] ?? '',
                'main_url' => $site['main_url'] ?? '',
            ];
        }, $sites);

        $privacyConfig = new PrivacyConfig();

        $view->isIpAnonymizationEnabled = (bool) $privacyConfig->ipAnonymizerEnabled;
        $view->ipMaskLength = (int) $privacyConfig->ipAddressMaskLength;
        $view->isDoNotTrackEnabled = (bool) $privacyConfig->doNotTrackEnabled;
        $view->locationProviderId = Common::getCurrentLocationProviderId();

        $view->loginUrl = Url::getCurrentQueryStringWithParametersModified([
            'module' => Piwik::getLoginPluginName(),
            'action' => 'login',
        ]);
        $view->optOutUrl = Url::getCurrentQueryStringWithParametersModified([
            'module' => 'CoreAdminHome',
            'action' => 'optOut',
        ]);
        $view->customContent = (string) Option::get(self::CONTENT_OPTION);

        $view->pageTitle = Piwik::translate('PublicHomepage_PublicPageTitle');

        return $view->render();
    }

    public function manage(): string
    {
        Piwik::checkUserHasSuperUserAccess();

        $isSaved = false;
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            Nonce::checkNonce(self::EDIT_NONCE, Common::getRequestVar('nonce', '', 'string'));
            $customContent = trim(Common::getRequestVar('customContent', '', 'string'));
            Option::set(self::CONTENT_OPTION, $customContent);
            $isSaved = true;
        }

        return $this->renderTemplate('manage', [
            'customContent' => (string) Option::get(self::CONTENT_OPTION),
            'nonce' => Nonce::getNonce(self::EDIT_NONCE),
            'isSaved' => $isSaved,
        ], 'admin');
    }
}
