<?php

declare(strict_types=1);

namespace NITSAN\NsNewsSlider\Controller;

use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;

/***************************************************************
 *
 *  Copyright notice
 *
 *  (c) 2023
 *
 *  All rights reserved
 *
 *  This script is part of the TYPO3 project. The TYPO3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 3 of the License, or
 *  (at your option) any later version.
 *
 *  The GNU General Public License can be found at
 *  http://www.gnu.org/copyleft/gpl.html.
 *
 *  This script is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/

/**
 * NivoController
 */
class NivoController extends SliderBaseController
{
    /**
     * @var string
     */
    protected string $sliderName = '';

    /**
     * action list
     *
     * @param array|null $overwriteDemand
     * @return ResponseInterface
     */
    public function listAction(?array $overwriteDemand = null): ResponseInterface
    {
        $news = $this->findNews();

        // Get settings.
        $settings = $this->settings;
        $settings['sliderType'] = $this->sliderName;
        $this->view->assignMultiple([
            'news' => $news,
            'settings' => $settings
        ]);

        $this->addStyleSheet(
            'ns-news-slider-nivo-theme-default',
            $this->publicResource('slider/Nivo-Slider/themes/default/default.css')
        );
        $this->addStyleSheet(
            'ns-news-slider-nivo',
            $this->publicResource('slider/Nivo-Slider/nivo-slider.css')
        );

        $pluginName = $this->request->getPluginName();

        // set js value for slider
        $configurationManager = GeneralUtility::makeInstance(ConfigurationManagerInterface::class);
        $typoScriptSetup = $configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FULL_TYPOSCRIPT);
        $constant = $typoScriptSetup['plugin.']['tx_nsnewsslider_nivoslider.']['settings.'];

        if ($constant['jQuery']) {
            $this->addFooterJsFile(
                'ns-news-slider-jquery',
                $this->publicResource('Js/jquery-3.6.0.min.js')
            );
        }
        $this->addFooterJsFile(
            'ns-news-slider-nivo',
            $this->publicResource('slider/Nivo-Slider/jquery.nivo.slider.js')
        );

        $effect = isset($this->settings['nivoeffect']) && $this->settings['nivoeffect'] != ''
            ? $this->settings['nivoeffect']
            : (($constant['effect'] ?? '') === '' ? 'false' : $constant['effect']);
        $slices = isset($this->settings['nivoslices']) && $this->settings['nivoslices'] != ''
            ? $this->settings['nivoslices']
            : (($constant['slices'] ?? '') === '' ? 'false' : $constant['slices']);
        $boxCols = isset($this->settings['nivoboxCols']) && $this->settings['nivoboxCols'] != ''
            ? $this->settings['nivoboxCols']
            : (($constant['boxCols'] ?? '') === '' ? 'false' : $constant['boxCols']);
        $boxRows = isset($this->settings['nivoboxRows']) && $this->settings['nivoboxRows'] != ''
            ? $this->settings['nivoboxRows']
            : (($constant['boxRows'] ?? '') === '' ? 'false' : $constant['boxRows']);
        $animSpeed = isset($this->settings['nivoanimSpeed']) && $this->settings['nivoanimSpeed'] != ''
            ? $this->settings['nivoanimSpeed']
            : (($constant['animSpeed'] ?? '') === '' ? 'false' : $constant['animSpeed']);
        $pauseTime = isset($this->settings['nivopauseTime']) && $this->settings['nivopauseTime'] != ''
            ? $this->settings['nivopauseTime']
            : (($constant['pauseTime'] ?? '') === '' ? 'false' : $constant['pauseTime']);
        $startSlide = isset($this->settings['nivostartSlide']) && $this->settings['nivostartSlide'] != ''
            ? $this->settings['nivostartSlide']
            : (($constant['startSlide'] ?? '') === '' ? 'false' : $constant['startSlide']);
        $directionNav = isset($this->settings['nivonavagation_arrow']) && $this->settings['nivonavagation_arrow'] != ''
            ? $this->settings['nivonavagation_arrow']
            : (($constant['nivonavagation_arrow'] ?? '') === '' ? 'false' : $constant['nivonavagation_arrow']);
        $controlNav = isset($this->settings['nivocontrolNav']) && $this->settings['nivocontrolNav'] != ''
            ? $this->settings['nivocontrolNav']
            : (empty($constant['controlNav']) || $constant['controlNav'] == 'false' ? 'false' : 'true');
        $controlNavThumbs = isset($this->settings['nivocontrolNavThumbs']) && $this->settings['nivocontrolNavThumbs'] != ''
            ? $this->settings['nivocontrolNavThumbs']
            : (empty($constant['controlNavThumbs']) || $constant['controlNavThumbs'] == 'false' ? 'false' : 'true');
        $pauseOnHover = isset($this->settings['nivopauseOnHover']) && $this->settings['nivopauseOnHover'] != ''
            ? $this->settings['nivopauseOnHover']
            : (empty($constant['pauseOnHover']) || $constant['pauseOnHover'] == 'false' ? 'false' : 'true');
        $manualAdvance = isset($this->settings['nivomanualAdvance']) && $this->settings['nivomanualAdvance'] != ''
            ? $this->settings['nivomanualAdvance']
            : (empty($constant['manualAdvance']) || $constant['manualAdvance'] == 'false' ? 'false' : 'true');
        $randomStart = isset($this->settings['nivorandomStart']) && $this->settings['nivorandomStart'] != ''
            ? $this->settings['nivorandomStart']
            : (empty($constant['randomStart']) || $constant['randomStart'] == 'false' ? 'false' : 'true');

        // @extensionScannerIgnoreLine
        $contentUid = (int)($this->request->getAttribute('currentContentObject')->data['uid'] ?? 0);
        $this->addFooterInlineJs(
            'ns-news-slider-nivo-init-' . $contentUid,
            '
                if (typeof jQuery == \'undefined\') {
                    alert(\'Please include Jquery library first!\');
                }
                $(\'#slider img\').removeAttr(\'width\').removeAttr(\'height\');
                (function($) {
                    $(window).on(\'load\',function() {
                        $(\'#slider\').nivoSlider({
                            effect: ' . $this->jsString($effect) . ',
                            slices: ' . $this->jsScalar($slices) . ',
                            boxCols: ' . $this->jsScalar($boxCols) . ',
                            boxRows: ' . $this->jsScalar($boxRows) . ',
                            animSpeed: ' . $this->jsScalar($animSpeed) . ',
                            pauseTime: ' . $this->jsScalar($pauseTime) . ',
                            startSlide: ' . $this->jsScalar($startSlide) . ',
                            directionNav: ' . $this->jsScalar($directionNav) . ',
                            controlNav: ' . $this->jsScalar($controlNav) . ',
                            controlNavThumbs: ' . $this->jsScalar($controlNavThumbs) . ',
                            pauseOnHover: ' . $this->jsScalar($pauseOnHover) . ',
                            manualAdvance: ' . $this->jsScalar($manualAdvance) . ',
                            randomStart: ' . $this->jsScalar($randomStart) . '
                        });
                    });
                })(jQuery);'
        );
        //variable saved in flexform
        $this->view->assign('settings', $this->settings);
        // show arrwo in slider
        $arrow = $this->settings['navagation_arrow'] ?? '';
        $this->view->assign('arrow', $arrow);

        // show pluging name
        $this->view->assign('pluginName', $pluginName);
        return $this->htmlResponse();
    }
}
