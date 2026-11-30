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
 * SliderjsController
 */
class SliderjsController extends SliderBaseController
{
    /**
     * @var string
     */
    protected string $sliderName = '';

    /**
     * @var string
     */
    protected string $extKey = '';

    /**
     * action list
     *
     * @return ResponseInterface
     */
    public function listAction(?array $overwriteDemand = null): ResponseInterface
    {
        // Get settings.
        $settings = $this->settings;
        $settings['sliderType'] = $this->sliderName;
        $news = $this->findNews();
        $type = '';
        $this->view->assignMultiple([
            'news' => $news,
            'settings' => $settings
        ]);
        $pluginName = $this->request->getPluginName();

        // @extensionScannerIgnoreLine
        $getContentId = $this->request->getAttribute('currentContentObject')->data['uid'];

        // set js value for slider
        $configurationManager = GeneralUtility::makeInstance(ConfigurationManagerInterface::class);
        $typoScriptSetup = $configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FULL_TYPOSCRIPT);
        $constant = $typoScriptSetup['plugin.']['tx_nsnewsslider_sliderjs.']['settings.'];

        if ($constant['jQuery']) {
            $this->addFooterJsFile(
                'ns-news-slider-jquery',
                $this->publicResource('Js/jquery-3.6.0.min.js')
            );
        }

        $this->addFooterJsFile(
            'ns-news-slider-slidesjs',
            $this->publicResource('slider/Slides-SlidesJS/source/jquery.slides.min.js')
        );

        $slider_type = (string)($this->settings['slider_type'] ?? 'fade');
        $this->view->assign('slider_type', $slider_type);

        $start = isset($this->settings['start']) && $this->settings['start'] > 0
            ? $this->settings['start']
            : $constant['Constart'];
        $navigationActive = isset($this->settings['navigation']) && $this->settings['navigation'] != ''
            ? $this->settings['navigation']
            : (empty($constant['ConnavigationActive']) || $constant['ConnavigationActive'] == 'false' ? 'false' : 'true');
        $navigationEffect = isset($this->settings['navigation_effect']) && $this->settings['navigation_effect'] != ''
            ? $this->settings['navigation_effect']
            : (($constant['Connavigation_effect'] ?? '') === '' ? '1' : $constant['Connavigation_effect']);
        $paginationActive = isset($this->settings['pagination']) && $this->settings['pagination'] != ''
            ? $this->settings['pagination']
            : (empty($constant['ConpaginationActive']) || $constant['ConpaginationActive'] == 'false' ? 'false' : 'true');
        $paginationEffect = isset($this->settings['pagination_effect']) && $this->settings['pagination_effect'] != ''
            ? $this->settings['pagination_effect']
            : (($constant['Conpagination_effect'] ?? '') === '' ? '1' : $constant['Conpagination_effect']);

        $basicOpt = '
                start: ' . $this->jsString((string)$start) . ',
                navigation: {
                    active: ' . $this->jsScalar($navigationActive) . ',
                    effect: ' . $this->jsString($navigationEffect) . ',
                },
                pagination: {
                  active: ' . $this->jsScalar($paginationActive) . ',
                  effect: ' . $this->jsString($paginationEffect) . ',
                },
                ';

        $this->addStyleSheet(
            'ns-news-slider-slidesjs-custom',
            $this->publicResource('slider/Slides-SlidesJS/css/custom.css')
        );

        if ($slider_type == 'fade') {
            $this->addStyleSheet(
                'ns-news-slider-slidesjs-example',
                $this->publicResource('slider/Slides-SlidesJS/types/standard/css/example.css')
            );
            $this->addStyleSheet(
                'ns-news-slider-slidesjs-fa',
                $this->publicResource('slider/Slides-SlidesJS/types/standard/css/font-awesome.min.css')
            );
            $this->addStyleSheet(
                'ns-news-slider-slidesjs-type-custom',
                $this->publicResource('slider/Slides-SlidesJS/types/standard/css/custom.css')
            );

            $fadeSpeed = isset($this->settings['effect_fade_speed']) && $this->settings['effect_fade_speed'] != ''
                ? $this->settings['effect_fade_speed']
                : (($constant['Coneffect_fade_speed'] ?? '') === '' ? 'false' : $constant['Coneffect_fade_speed']);
            $crossFade = isset($this->settings['crossFade']) && $this->settings['crossFade'] != ''
                ? $this->settings['crossFade']
                : (empty($constant['Coneffect_cross_fade']) || $constant['Coneffect_cross_fade'] == 'false' ? 'false' : 'true');

            $type =
                $basicOpt . '
                effect: {
                  fade: {
                    speed: ' . $this->jsScalar($fadeSpeed) . ',
                    crossfade: ' . $this->jsScalar($crossFade) . ',
                  }
                }';
        } elseif ($slider_type == 'slide') {
            // add css js in header
            $this->addStyleSheet(
                'ns-news-slider-slidesjs-example',
                $this->publicResource('slider/Slides-SlidesJS/types/standard/css/example.css')
            );
            $this->addStyleSheet(
                'ns-news-slider-slidesjs-fa',
                $this->publicResource('slider/Slides-SlidesJS/types/standard/css/font-awesome.min.css')
            );
            $this->addStyleSheet(
                'ns-news-slider-slidesjs-type-custom',
                $this->publicResource('slider/Slides-SlidesJS/types/standard/css/custom.css')
            );

            $type = $basicOpt;
        } elseif ($slider_type == 'playing') {
            // add css js in header
            $this->addStyleSheet(
                'ns-news-slider-slidesjs-example',
                $this->publicResource('slider/Slides-SlidesJS/types/playing/css/example.css')
            );
            $this->addStyleSheet(
                'ns-news-slider-slidesjs-fa',
                $this->publicResource('slider/Slides-SlidesJS/types/playing/css/font-awesome.min.css')
            );
            $this->addStyleSheet(
                'ns-news-slider-slidesjs-type-custom',
                $this->publicResource('slider/Slides-SlidesJS/types/playing/css/custom.css')
            );

            $playActive = isset($this->settings['play_active']) && $this->settings['play_active'] != ''
                ? $this->settings['play_active']
                : (empty($constant['Conplay_active']) || $constant['Conplay_active'] == 'false' ? 'false' : 'true');
            $playAuto = isset($this->settings['play_auto']) && $this->settings['play_auto'] != ''
                ? $this->settings['play_auto']
                : (empty($constant['Conplay_auto']) || $constant['Conplay_auto'] == 'false' ? 'false' : 'true');
            $playInterval = isset($this->settings['play_interval']) && $this->settings['play_interval'] != ''
                ? $this->settings['play_interval']
                : (($constant['Conplay_interval'] ?? '') === '' ? '1' : $constant['Conplay_interval']);
            $playSwap = isset($this->settings['play_swap']) && $this->settings['play_swap'] != ''
                ? $this->settings['play_swap']
                : (empty($constant['Conplay_swap']) || $constant['Conplay_swap'] == 'false' ? 'false' : 'true');
            $playPauseOnHover = isset($this->settings['play_pauseOnHover']) && $this->settings['play_pauseOnHover'] != ''
                ? $this->settings['play_pauseOnHover']
                : (empty($constant['ConplayPauseOnHover']) || $constant['ConplayPauseOnHover'] == 'false' ? 'false' : 'true');
            $playRestartDelay = isset($this->settings['play_restartDelay']) && $this->settings['play_restartDelay'] != ''
                ? $this->settings['play_restartDelay']
                : (($constant['ConrestartDelay'] ?? '') === '' ? '1' : $constant['ConrestartDelay']);
            $playEffect = isset($this->settings['play_effect']) && $this->settings['play_effect'] != ''
                ? $this->settings['play_effect']
                : (($constant['Conplay_effect'] ?? '') === '' ? '1' : $constant['Conplay_effect']);

            $type =
                $basicOpt . '
                    play: {
                        active: ' . $this->jsScalar($playActive) . ',
                        auto: ' . $this->jsScalar($playAuto) . ',
                        interval: ' . $this->jsScalar($playInterval) . ',
                        swap: ' . $this->jsScalar($playSwap) . ',
                        pauseOnHover: ' . $this->jsScalar($playPauseOnHover) . ',
                        restartDelay: ' . $this->jsString((string)$playRestartDelay) . ',
                        effect: ' . $this->jsString($playEffect) . ',
                    }
                ';
        }

        $slideWidth = isset($this->settings['slidewidth']) && $this->settings['slidewidth'] != ''
            ? $this->settings['slidewidth']
            : (($constant['Conslidewidth'] ?? '') === '' ? '1' : $constant['Conslidewidth']);
        $slideHeight = isset($this->settings['slideheight']) && $this->settings['slideheight'] != ''
            ? $this->settings['slideheight']
            : (($constant['Conslideheight'] ?? '') === '' ? '1' : $constant['Conslideheight']);

        $this->extKey = $this->extKey ?? '';
        $this->addFooterInlineJs(
            'ns-news-slider-slidesjs-init-' . (int)$getContentId,
            '
                    if (typeof jQuery == \'undefined\') {
                        alert(\'Please include Jquery library first!\');
                    }
                    (function($) {
                      $(\'#slides-' . (int)$getContentId . '\').slidesjs({
                          width: ' . $this->jsScalar($slideWidth) . ',
                          height: ' . $this->jsScalar($slideHeight) . ',
                          ' . $type . '
                      });
                    })(jQuery);'
        );

        //variable saved in flexform
        $this->view->assign('settings', $this->settings);

        // show pluging name
        $this->view->assign('pluginName', $pluginName);
        return $this->htmlResponse();
    }
}