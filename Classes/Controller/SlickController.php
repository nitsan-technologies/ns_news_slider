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
 * SlickController
 */
class SlickController extends SliderBaseController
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
     * @param array|null $overwriteDemand
     * @return ResponseInterface
     */
    public function listAction(?array $overwriteDemand = null): ResponseInterface
    {

        // Get settings.
        $settings = $this->settings;
        $settings['sliderType'] = $this->sliderName;
        $news = $this->findNews();
        $this->view->assignMultiple([
            'news' => $news,
            'settings' => $settings
        ]);

        $this->addStyleSheet(
            'ns-news-slider-slick',
            $this->publicResource('slider/Slick-Slider/css/slick.css')
        );
        $this->addStyleSheet(
            'ns-news-slider-slick-theme',
            $this->publicResource('slider/Slick-Slider/css/slick-theme.css')
        );
        $this->addStyleSheet(
            'ns-news-slider-slick-custom',
            $this->publicResource('slider/Slick-Slider/css/slick-custom.css')
        );

        $pluginName = $this->request->getPluginName();
        // @extensionScannerIgnoreLine
        $getContentId = $this->request->getAttribute('currentContentObject')->data['uid'];

        // set js value for slider
        $configurationManager = GeneralUtility::makeInstance(ConfigurationManagerInterface::class);
        $typoScriptSetup = $configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FULL_TYPOSCRIPT);
        $constant = $typoScriptSetup['plugin.']['tx_nsnewsslider_slickslider.']['settings.'];

        if ($constant['jQuery']) {
            $this->addFooterJsFile(
                'ns-news-slider-jquery',
                $this->publicResource('Js/jquery-3.6.0.min.js')
            );
        }

        $this->addFooterJsFile(
            'ns-news-slider-slick',
            $this->publicResource('slider/Slick-Slider/js/slick.js')
        );

        $slideWidth = isset($this->settings['slicksldwidth']) && $this->settings['slicksldwidth'] != ''
            ? $this->settings['slicksldwidth']
            : (($constant['slideWidth'] ?? '') === '' ? 'false' : $constant['slideWidth']);
        $dots = isset($this->settings['slickdots']) && $this->settings['slickdots'] != ''
            ? $this->settings['slickdots']
            : (empty($constant['dots']) || $constant['dots'] == 'false' ? 'false' : 'true');
        $autoplay = !empty($this->settings['slickautoplay'])
            ? $this->settings['slickautoplay']
            : (empty($constant['autoplay']) || $constant['autoplay'] == 'false' ? 'false' : 'true');
        $autoplaySpeed = !empty($this->settings['slickautoplaySpeed'])
            ? $this->settings['slickautoplaySpeed']
            : (($constant['autoplaySpeed'] ?? '') === '' ? '0' : $constant['autoplaySpeed']);
        $speed = !empty($this->settings['slickspeed'])
            ? $this->settings['slickspeed']
            : (($constant['speed'] ?? '') === '' ? '0' : $constant['speed']);
        $accessibility = !empty($this->settings['slickaccessibility'])
            ? $this->settings['slickaccessibility']
            : (empty($constant['accessibility']) || $constant['accessibility'] == 'false' ? 'false' : 'true');
        $adaptiveHeight = !empty($this->settings['slickadaptiveHeight'])
            ? $this->settings['slickadaptiveHeight']
            : (empty($constant['adaptiveHeight']) || $constant['adaptiveHeight'] == 'false' ? 'false' : 'true');
        $arrows = isset($this->settings['slickarrows']) && $this->settings['slickarrows'] != ''
            ? $this->settings['slickarrows']
            : (empty($constant['arrows']) || $constant['arrows'] == 'false' ? 'false' : 'true');
        $centerPadding = isset($this->settings['slickcenterPadding']) && $this->settings['slickcenterPadding'] != ''
            ? $this->settings['slickcenterPadding']
            : (empty($constant['centerPadding']) || $constant['centerPadding'] == 'false' ? 'false' : 'true');
        $cssEase = isset($this->settings['slickcssEase']) && $this->settings['slickcssEase'] != ''
            ? $this->settings['slickcssEase']
            : (($constant['cssEase'] ?? '') === '' ? 'false' : $constant['cssEase']);
        $draggable = isset($this->settings['slickdraggable']) && $this->settings['slickdraggable'] != ''
            ? $this->settings['slickdraggable']
            : (empty($constant['draggable']) || $constant['draggable'] == 'false' ? 'false' : 'true');
        $fade = isset($this->settings['slickfade']) && $this->settings['slickfade'] != ''
            ? $this->settings['slickfade']
            : (empty($constant['fade']) || $constant['fade'] == 'false' ? 'false' : 'true');
        $focusOnSelect = isset($this->settings['slickfocusOnSelect']) && $this->settings['slickfocusOnSelect'] != ''
            ? $this->settings['slickfocusOnSelect']
            : (empty($constant['focusOnSelect']) || $constant['focusOnSelect'] == 'false' ? 'false' : 'true');
        $initialSlide = isset($this->settings['slickinitialSlide']) && $this->settings['slickinitialSlide'] > 0
            ? $this->settings['slickinitialSlide']
            : (($constant['initialSlide'] ?? '') === '' ? 'false' : $constant['initialSlide']);
        $mobileFirst = isset($this->settings['slickmobileFirst']) && $this->settings['slickmobileFirst'] != ''
            ? $this->settings['slickmobileFirst']
            : (($constant['mobileFirst'] ?? '') === '' ? 'false' : 'true');
        $pauseOnFocus = isset($this->settings['slickpauseOnFocus']) && $this->settings['slickpauseOnFocus'] != ''
            ? $this->settings['slickpauseOnFocus']
            : (empty($constant['pauseOnFocus']) || $constant['pauseOnFocus'] == 'false' ? 'false' : 'true');
        $pauseOnHover = isset($this->settings['slickpauseOnHover']) && $this->settings['slickpauseOnHover'] != ''
            ? $this->settings['slickpauseOnHover']
            : (empty($constant['pauseOnHover']) || $constant['pauseOnHover'] == 'false' ? 'false' : 'true');
        $pauseOnDotsHover = isset($this->settings['slickpauseOnDotsHover']) && $this->settings['slickpauseOnDotsHover'] != ''
            ? $this->settings['slickpauseOnDotsHover']
            : (($constant['pauseOnDotsHover'] ?? '') === '' ? 'false' : 'true');
        $swipe = isset($this->settings['slickswipe']) && $this->settings['slickswipe'] != ''
            ? $this->settings['slickswipe']
            : (empty($constant['swipe']) || $constant['swipe'] == 'false' ? 'false' : 'true');
        $swipeToSlide = isset($this->settings['slickswipeToSlide']) && $this->settings['slickswipeToSlide'] != ''
            ? $this->settings['slickswipeToSlide']
            : (empty($constant['swipeToSlide']) || $constant['swipeToSlide'] == 'false' ? 'false' : 'true');
        $touchMove = isset($this->settings['slicktouchMove']) && $this->settings['slicktouchMove'] != ''
            ? $this->settings['slicktouchMove']
            : (empty($constant['touchMove']) || $constant['touchMove'] == 'false' ? 'false' : 'true');
        $touchThreshold = isset($this->settings['slicktouchThreshold']) && $this->settings['slicktouchThreshold'] != ''
            ? $this->settings['slicktouchThreshold']
            : (empty($constant['touchThreshold']) || $constant['touchThreshold'] == 'false' ? 'false' : 'true');
        $useCSS = isset($this->settings['slickuseCSS']) && $this->settings['slickuseCSS'] != ''
            ? $this->settings['slickuseCSS']
            : (empty($constant['useCSS']) || $constant['useCSS'] == 'false' ? 'false' : 'true');
        $useTransform = isset($this->settings['slickuseTransform']) && $this->settings['slickuseTransform'] != ''
            ? $this->settings['slickuseTransform']
            : (empty($constant['useTransform']) || $constant['useTransform'] == 'false' ? 'false' : 'true');
        $variableWidth = isset($this->settings['slickvariableWidth']) && $this->settings['slickvariableWidth'] != ''
            ? $this->settings['slickvariableWidth']
            : (empty($constant['variableWidth']) || $constant['variableWidth'] == 'false' ? 'false' : 'true');
        $rtl = isset($this->settings['slickrtl']) && $this->settings['slickrtl'] != ''
            ? $this->settings['slickrtl']
            : (empty($constant['rtl']) || $constant['rtl'] == 'false' ? 'false' : 'true');
        $waitForAnimate = isset($this->settings['slickwaitForAnimate']) && $this->settings['slickwaitForAnimate'] != ''
            ? $this->settings['slickwaitForAnimate']
            : (empty($constant['waitForAnimate']) || $constant['waitForAnimate'] == 'false' ? 'false' : 'true');
        $vertical = isset($this->settings['slickvertical']) && $this->settings['slickvertical'] != ''
            ? $this->settings['slickvertical']
            : (empty($constant['vertical']) || $constant['vertical'] == 'false' ? 'false' : 'true');
        $verticalSwiping = isset($this->settings['slickverticalSwiping']) && $this->settings['slickverticalSwiping'] != ''
            ? $this->settings['slickverticalSwiping']
            : (empty($constant['verticalSwiping']) || $constant['verticalSwiping'] == 'false' ? 'false' : 'true');
        $centerMode = isset($this->settings['slickdisplay']) && $this->settings['slickdisplay'] != ''
            ? $this->settings['slickdisplay']
            : (empty($constant['centerMode']) || $constant['centerMode'] == 'false' ? 'false' : 'true');
        $lazyLoad = isset($this->settings['slicklazyLoad']) && $this->settings['slicklazyLoad'] != ''
            ? $this->settings['slicklazyLoad']
            : (($constant['lazyLoad'] ?? '') === '' ? 'false' : $constant['lazyLoad']);
        $slidesToShow = isset($this->settings['slickslidesToShow']) && $this->settings['slickslidesToShow'] > 0
            ? $this->settings['slickslidesToShow']
            : (($constant['slidesToShow'] ?? '') === '' ? 'false' : $constant['slidesToShow']);
        $slidesToScroll = isset($this->settings['slickslidesToScroll']) && $this->settings['slickslidesToScroll'] >= 1
            ? $this->settings['slickslidesToScroll']
            : (($constant['slidesToScroll'] ?? '') === '' ? 'false' : $constant['slidesToScroll']);
        $infinite = isset($this->settings['slickinfinite']) && $this->settings['slickinfinite'] != ''
            ? $this->settings['slickinfinite']
            : (empty($constant['infinite']) || $constant['infinite'] == 'false' ? 'false' : 'true');

        // centerPadding was historically unquoted; keep scalar encoding but allow CSS length strings
        $centerPaddingJs = ($centerPadding === 'false' || $centerPadding === 'true'
            || (is_string($centerPadding) && preg_match('/^-?\d+(\.\d+)?$/', $centerPadding) === 1))
            ? $this->jsScalar($centerPadding)
            : $this->jsString($centerPadding);

        $sliderOption = '
                slideWidth: ' . $this->jsScalar($slideWidth) . ',
                dots: ' . $this->jsScalar($dots) . ',
                autoplay: ' . $this->jsScalar($autoplay) . ',
                autoplaySpeed: ' . $this->jsScalar($autoplaySpeed) . ',
                speed: ' . $this->jsScalar($speed) . ',
                accessibility: ' . $this->jsScalar($accessibility) . ',
                adaptiveHeight: ' . $this->jsScalar($adaptiveHeight) . ',
                arrows: ' . $this->jsScalar($arrows) . ',
                centerPadding: ' . $centerPaddingJs . ',
                cssEase: ' . $this->jsString($cssEase) . ',
                draggable: ' . $this->jsScalar($draggable) . ',
                fade: ' . $this->jsScalar($fade) . ',
                focusOnSelect: ' . $this->jsScalar($focusOnSelect) . ',
                initialSlide: ' . $this->jsScalar($initialSlide) . ',
                mobileFirst: ' . $this->jsScalar($mobileFirst) . ',
                pauseOnFocus: ' . $this->jsScalar($pauseOnFocus) . ',
                pauseOnHover: ' . $this->jsScalar($pauseOnHover) . ',
                pauseOnDotsHover: ' . $this->jsScalar($pauseOnDotsHover) . ',
                swipe: ' . $this->jsScalar($swipe) . ',
                swipeToSlide: ' . $this->jsScalar($swipeToSlide) . ',
                touchMove: ' . $this->jsScalar($touchMove) . ',
                touchThreshold: ' . $this->jsScalar($touchThreshold) . ',
                useCSS: ' . $this->jsScalar($useCSS) . ',
                useTransform: ' . $this->jsScalar($useTransform) . ',
                variableWidth: ' . $this->jsScalar($variableWidth) . ',
                rtl: ' . $this->jsScalar($rtl) . ',
                waitForAnimate: ' . $this->jsScalar($waitForAnimate) . ',
                vertical: ' . $this->jsScalar($vertical) . ',
                verticalSwiping: ' . $this->jsScalar($verticalSwiping) . ',
                centerMode: ' . $this->jsScalar($centerMode) . ',
                lazyLoad: ' . $this->jsString($lazyLoad) . ',
                slidesToShow: ' . $this->jsScalar($slidesToShow) . ',
                slidesToScroll: ' . $this->jsScalar($slidesToScroll) . ',
                infinite: ' . $this->jsScalar($infinite) . '
            ';

        $this->addFooterInlineJs(
            'ns-news-slider-slick-init-' . (int)$getContentId,
            '
                if (typeof jQuery == \'undefined\') {
                    alert(\'Please include Jquery library first!\');
                }
                (function($) {
                      $(\'.vertical-center-4-' . (int)$getContentId . '\').slick({
                        ' . $sliderOption . '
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