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
 * RoyalController
 */
class RoyalController extends SliderBaseController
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
        $settings = $this->settings;
        $settings['sliderType'] = $this->sliderName;
        $news = $this->findNews();
        $id = '';
        $type = '';
        $this->view->assignMultiple([
            'news' => $news,
            'settings' => $settings
        ]);

        $this->addStyleSheet(
            'ns-news-slider-royal-style',
            $this->publicResource('slider/Royal-Slider/css/style.css')
        );
        $this->addStyleSheet(
            'ns-news-slider-royal',
            $this->publicResource('slider/Royal-Slider/css/vendor/royalslider.css')
        );
        $this->addStyleSheet(
            'ns-news-slider-royal-skin',
            $this->publicResource('slider/Royal-Slider/css/vendor/skins/minimal-white/rs-minimal-white.css')
        );

        $pluginName = $this->request->getPluginName();

        // @extensionScannerIgnoreLine
        $getContentId = $this->request->getAttribute('currentContentObject')->data['uid'];

        // set js value for slider
        $configurationManager = GeneralUtility::makeInstance(ConfigurationManagerInterface::class);
        $typoScriptSetup = $configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FULL_TYPOSCRIPT);
        $constant = $typoScriptSetup['plugin.']['tx_nsnewsslider_royalslider.']['settings.'];

        if ($constant['jQuery']) {
            $this->addFooterJsFile(
                'ns-news-slider-jquery',
                $this->publicResource('Js/jquery-3.6.0.min.js')
            );
        }

        $this->addFooterJsFile(
            'ns-news-slider-royal',
            $this->publicResource('slider/Royal-Slider/js/vendor/jquery.royalslider.min.js')
        );
        $this->addFooterJsFile(
            'ns-news-slider-royal-easing',
            $this->publicResource('slider/Royal-Slider/js/vendor/jquery.easing.js')
        );

        $slider_type = (string)($this->settings['slider_type_royal'] ?? 'fullwidth');

        $this->view->assign('slider_type', $slider_type);

        if ($slider_type == 'fullwidth') {
            $id = '
                (function($) {
                    $(\'#full-width-slider-' . (int)$getContentId . '\').royalSlider({';
            $deeplinkingEnabled = isset($this->settings['deeplinking_enabled']) && $this->settings['deeplinking_enabled'] != ''
                ? $this->settings['deeplinking_enabled']
                : (($constant['deeplinking_enabled'] ?? '') === '' ? 'false' : 'true');
            $deeplinkingChange = isset($this->settings['deeplinking_change']) && $this->settings['deeplinking_change'] != ''
                ? $this->settings['deeplinking_change']
                : (($constant['deeplinking_change'] ?? '') === '' ? 'false' : 'true');
            $deeplinkingPrefix = isset($this->settings['deeplinking_prefix']) && $this->settings['deeplinking_prefix'] != ''
                ? $this->settings['deeplinking_prefix']
                : (($constant['deeplinking_prefix'] ?? '') === '' ? 'false' : $constant['deeplinking_prefix']);
            $imgWidth = isset($this->settings['imgWidth']) && $this->settings['imgWidth'] != ''
                ? $this->settings['imgWidth']
                : (($constant['imgWidth'] ?? '') === '' ? 'false' : $constant['imgWidth']);
            $imgHeight = isset($this->settings['imgHeight']) && $this->settings['imgHeight'] != ''
                ? $this->settings['imgHeight']
                : (($constant['imgHeight'] ?? '') === '' ? 'false' : $constant['imgHeight']);
            $thumbsAppendSpan = isset($this->settings['thumbs_appendSpan']) && $this->settings['thumbs_appendSpan'] != ''
                ? $this->settings['thumbs_appendSpan']
                : (($constant['thumbs_appendSpan'] ?? '') === '' ? 'false' : 'true');
            $thumbsFirstMargin = isset($this->settings['thumbs_firstMargin']) && $this->settings['thumbs_firstMargin'] != ''
                ? $this->settings['thumbs_firstMargin']
                : (($constant['thumbs_firstMargin'] ?? '') === '' ? 'false' : 'true');
            $thumbDrag = isset($this->settings['thumb_drag']) && $this->settings['thumb_drag'] != ''
                ? $this->settings['thumb_drag']
                : (($constant['thumb_drag'] ?? '') === '' ? 'false' : 'true');
            $thumbTouch = isset($this->settings['thumb_touch']) && $this->settings['thumb_touch'] != ''
                ? $this->settings['thumb_touch']
                : (($constant['thumb_touch'] ?? '') === '' ? 'false' : 'true');
            $thumbOrientation = isset($this->settings['thumb_orientation']) && $this->settings['thumb_orientation'] != ''
                ? $this->settings['thumb_orientation']
                : (($constant['thumb_orientation'] ?? '') === '' ? 'false' : $constant['thumb_orientation']);
            $thumbArrows = isset($this->settings['thumb_arrows']) && $this->settings['thumb_arrows'] != ''
                ? $this->settings['thumb_arrows']
                : (($constant['thumb_arrows'] ?? '') === '' ? 'false' : 'true');
            $thumbSpacing = isset($this->settings['thumb_spacing']) && $this->settings['thumb_spacing'] != ''
                ? $this->settings['thumb_spacing']
                : (($constant['thumb_spacing'] ?? '') === '' ? 'false' : $constant['thumb_spacing']);
            $thumbArrowsAutoHide = isset($this->settings['thumb_arrowsAutoHide']) && $this->settings['thumb_arrowsAutoHide'] != ''
                ? $this->settings['thumb_arrowsAutoHide']
                : (($constant['thumb_arrowsAutoHide'] ?? '') === '' ? 'false' : 'true');
            $thumbAutoCenter = isset($this->settings['thumb_autoCenter']) && $this->settings['thumb_autoCenter'] != ''
                ? $this->settings['thumb_autoCenter']
                : (($constant['thumb_autoCenter'] ?? '') === '' ? 'false' : 'true');
            $thumbTransitionSpeed = isset($this->settings['thumb_transitionSpeed']) && $this->settings['thumb_transitionSpeed'] != ''
                ? $this->settings['thumb_transitionSpeed']
                : (($constant['thumb_transitionSpeed'] ?? '') === '' ? 'false' : $constant['thumb_transitionSpeed']);
            $thumbFitInViewport = isset($this->settings['thumb_fitInViewport']) && $this->settings['thumb_fitInViewport'] != ''
                ? $this->settings['thumb_fitInViewport']
                : (($constant['thumb_fitInViewport'] ?? '') === '' ? 'false' : 'true');

            // fullwidth: empty constant for arrows stayed as raw constant (often 0)
            $arrowLeft = isset($this->settings['thumb_arrowLeft']) && $this->settings['thumb_arrowLeft'] != ''
                ? $this->jsJquerySelector($this->settings['thumb_arrowLeft'])
                : (($constant['thumb_arrowLeft'] ?? '') === '' ? '0' : $this->jsScalar($constant['thumb_arrowLeft']));
            $arrowRight = isset($this->settings['thumb_arrowRight']) && $this->settings['thumb_arrowRight'] != ''
                ? $this->jsJquerySelector($this->settings['thumb_arrowRight'])
                : (($constant['thumb_arrowRight'] ?? '') === '' ? '0' : $this->jsScalar($constant['thumb_arrowRight']));

            $type = '
                    deeplinking: {
                        enabled: ' . $this->jsScalar($deeplinkingEnabled) . ',
                        change: ' . $this->jsScalar($deeplinkingChange) . ',
                        prefix: ' . $this->jsString($deeplinkingPrefix) . '
                    },
                    imgWidth: ' . $this->jsScalar($imgWidth) . ',
                    imgHeight: ' . $this->jsScalar($imgHeight) . ',
                    thumbs: {
                        appendSpan: ' . $this->jsScalar($thumbsAppendSpan) . ',
                        firstMargin: ' . $this->jsScalar($thumbsFirstMargin) . ',
                        drag: ' . $this->jsScalar($thumbDrag) . ',
                        touch: ' . $this->jsScalar($thumbTouch) . ',
                        orientation: ' . $this->jsString($thumbOrientation) . ',
                        arrows: ' . $this->jsScalar($thumbArrows) . ',
                        spacing: ' . $this->jsScalar($thumbSpacing) . ',
                        arrowsAutoHide: ' . $this->jsScalar($thumbArrowsAutoHide) . ',
                        autoCenter: ' . $this->jsScalar($thumbAutoCenter) . ',
                        transitionSpeed: ' . $this->jsScalar($thumbTransitionSpeed) . ',
                        fitInViewport: ' . $this->jsScalar($thumbFitInViewport) . ',
                        arrowLeft: ' . $arrowLeft . ',
                        arrowRight: ' . $arrowRight . ',
                    }
                    ';
        } elseif ($slider_type == 'fullscreen') {
            $id = '(function($) { $(\'#full-width-slider-' . (int)$getContentId . '\').royalSlider({';
            $imgWidth = !empty($this->settings['imgWidth'])
                ? $this->settings['imgWidth']
                : (($constant['imgWidth'] ?? '') === '' ? '0' : $constant['imgWidth']);
            $imgHeight = !empty($this->settings['imgHeight'])
                ? $this->settings['imgHeight']
                : (($constant['imgHeight'] ?? '') === '' ? '0' : $constant['imgHeight']);
            $arrowsNavHideOnTouch = !empty($this->settings['arrowsNavHideOnTouch'])
                ? $this->settings['arrowsNavHideOnTouch']
                : (($constant['arrowsNavHideOnTouch'] ?? '') === '' ? 'false' : $constant['arrowsNavHideOnTouch']);
            $fullScreenEnabled = !empty($this->settings['fullScreen_enabled'])
                ? $this->settings['fullScreen_enabled']
                : (($constant['fullScreen_enabled'] ?? '') === '' ? 'false' : $constant['fullScreen_enabled']);
            $fullScreenKeyboardNav = !empty($this->settings['fullScreen_keyboardNav'])
                ? $this->settings['fullScreen_keyboardNav']
                : (($constant['fullScreen_keyboardNav'] ?? '') === '' ? 'false' : $constant['fullScreen_keyboardNav']);
            $fullScreenButtonFS = !empty($this->settings['fullScreen_buttonFS'])
                ? $this->settings['fullScreen_buttonFS']
                : (($constant['fullScreen_buttonFS'] ?? '') === '' ? 'false' : $constant['fullScreen_buttonFS']);
            $fullScreenNativeFS = !empty($this->settings['fullScreen_nativeFS'])
                ? $this->settings['fullScreen_nativeFS']
                : (($constant['fullScreen_nativeFS'] ?? '') === '' ? 'false' : $constant['fullScreen_nativeFS']);
            $thumbsAppendSpan = !empty($this->settings['thumbs_appendSpan'])
                ? $this->settings['thumbs_appendSpan']
                : (($constant['thumbs_appendSpan'] ?? '') === '' ? 'false' : $constant['thumbs_appendSpan']);
            $thumbsFirstMargin = !empty($this->settings['thumbs_firstMargin'])
                ? $this->settings['thumbs_firstMargin']
                : (($constant['thumbs_firstMargin'] ?? '') === '' ? 'false' : $constant['thumbs_firstMargin']);
            $thumbDrag = !empty($this->settings['thumb_drag'])
                ? $this->settings['thumb_drag']
                : (($constant['thumb_drag'] ?? '') === '' ? 'false' : $constant['thumb_drag']);
            $thumbTouch = !empty($this->settings['thumb_touch'])
                ? $this->settings['thumb_touch']
                : (($constant['thumb_touch'] ?? '') === '' ? 'false' : $constant['thumb_touch']);
            $thumbOrientation = !empty($this->settings['thumb_orientation'])
                ? $this->settings['thumb_orientation']
                : (($constant['thumb_orientation'] ?? '') === '' ? 'horizontal' : $constant['thumb_orientation']);
            $thumbArrows = !empty($this->settings['thumb_arrows'])
                ? $this->settings['thumb_arrows']
                : (($constant['thumb_arrows'] ?? '') === '' ? 'false' : $constant['thumb_arrows']);
            $thumbSpacing = !empty($this->settings['thumb_spacing'])
                ? $this->settings['thumb_spacing']
                : (($constant['thumb_spacing'] ?? '') === '' ? '0' : $constant['thumb_spacing']);
            $thumbArrowsAutoHide = !empty($this->settings['thumb_arrowsAutoHide'])
                ? $this->settings['thumb_arrowsAutoHide']
                : (($constant['thumb_arrowsAutoHide'] ?? '') === '' ? 'false' : $constant['thumb_arrowsAutoHide']);
            $thumbAutoCenter = !empty($this->settings['thumb_autoCenter'])
                ? $this->settings['thumb_autoCenter']
                : (($constant['thumb_autoCenter'] ?? '') === '' ? 'false' : $constant['thumb_autoCenter']);
            $thumbTransitionSpeed = !empty($this->settings['thumb_transitionSpeed'])
                ? $this->settings['thumb_transitionSpeed']
                : (($constant['thumb_transitionSpeed'] ?? '') === '' ? '300' : $constant['thumb_transitionSpeed']);
            $thumbFitInViewport = !empty($this->settings['thumb_fitInViewport'])
                ? $this->settings['thumb_fitInViewport']
                : (($constant['thumb_fitInViewport'] ?? '') === '' ? 'false' : $constant['thumb_fitInViewport']);

            $arrowLeft = isset($this->settings['thumb_arrowLeft']) && $this->settings['thumb_arrowLeft'] != ''
                ? $this->jsJquerySelector($this->settings['thumb_arrowLeft'])
                : (($constant['thumb_arrowLeft'] ?? '') === '' ? '0' : $this->jsJquerySelector($constant['thumb_arrowLeft']));
            $arrowRight = isset($this->settings['thumb_arrowRight']) && $this->settings['thumb_arrowRight'] != ''
                ? $this->jsJquerySelector($this->settings['thumb_arrowRight'])
                : (($constant['thumb_arrowRight'] ?? '') === '' ? '0' : $this->jsJquerySelector($constant['thumb_arrowRight']));

            $type = '
                    imgWidth: ' . $this->jsScalar($imgWidth) . ',
                    imgHeight: ' . $this->jsScalar($imgHeight) . ',
                    arrowsNavHideOnTouch: ' . $this->jsScalar($arrowsNavHideOnTouch) . ',
                    fullscreen:{
                        enabled : ' . $this->jsScalar($fullScreenEnabled) . ',
                        keyboardNav : ' . $this->jsScalar($fullScreenKeyboardNav) . ',
                        buttonFS : ' . $this->jsScalar($fullScreenButtonFS) . ',
                        nativeFS : ' . $this->jsScalar($fullScreenNativeFS) . ',
                    },
                    thumbs: {
                        appendSpan: ' . $this->jsScalar($thumbsAppendSpan) . ',
                        firstMargin: ' . $this->jsScalar($thumbsFirstMargin) . ',
                        drag: ' . $this->jsScalar($thumbDrag) . ',
                        touch: ' . $this->jsScalar($thumbTouch) . ',
                        orientation: ' . $this->jsString($thumbOrientation) . ',
                        arrows: ' . $this->jsScalar($thumbArrows) . ',
                        spacing: ' . $this->jsScalar($thumbSpacing) . ',
                        arrowsAutoHide: ' . $this->jsScalar($thumbArrowsAutoHide) . ',
                        autoCenter: ' . $this->jsScalar($thumbAutoCenter) . ',
                        transitionSpeed: ' . $this->jsScalar($thumbTransitionSpeed) . ',
                        fitInViewport: ' . $this->jsScalar($thumbFitInViewport) . ',
                        arrowLeft: ' . $arrowLeft . ',
                        arrowRight: ' . $arrowRight . ',
                    }';
        }

        $arrowsNav = !empty($this->settings['arrowsNav'])
            ? $this->settings['arrowsNav']
            : (($constant['arrowsNav'] ?? '') === '' ? 'false' : 'true');
        $loop = !empty($this->settings['loop'])
            ? $this->settings['loop']
            : (($constant['loop'] ?? '') === '' ? 'false' : 'true');
        $keyboardNavEnabled = !empty($this->settings['keyboardNavEnabled'])
            ? $this->settings['keyboardNavEnabled']
            : (($constant['keyboardNavEnabled'] ?? '') === '' ? 'false' : 'true');
        $controlsInside = !empty($this->settings['controlsInside'])
            ? $this->settings['controlsInside']
            : (($constant['controlsInside'] ?? '') === '' ? 'false' : 'true');
        $imageScaleMode = !empty($this->settings['imageScaleMode'])
            ? $this->settings['imageScaleMode']
            : (($constant['imageScaleMode'] ?? '') === '' ? 'fit-if-smaller' : $constant['imageScaleMode']);
        $arrowsNavAutoHide = !empty($this->settings['arrowsNavAutoHide'])
            ? $this->settings['arrowsNavAutoHide']
            : (($constant['arrowsNavAutoHide'] ?? '') === '' ? 'false' : 'true');
        $autoScaleSlider = !empty($this->settings['autoScaleSlider'])
            ? $this->settings['autoScaleSlider']
            : (($constant['autoScaleSlider'] ?? '') === '' ? 'false' : 'true');
        $autoScaleSliderWidth = !empty($this->settings['autoScaleSliderWidth'])
            ? $this->settings['autoScaleSliderWidth']
            : (($constant['autoScaleSliderWidth'] ?? '') === '' ? '0' : $constant['autoScaleSliderWidth']);
        $autoScaleSliderHeight = !empty($this->settings['autoScaleSliderHeight'])
            ? $this->settings['autoScaleSliderHeight']
            : (($constant['autoScaleSliderHeight'] ?? '') === '' ? '0' : $constant['autoScaleSliderHeight']);
        $controlNavigation = !empty($this->settings['controlNavigation'])
            ? $this->settings['controlNavigation']
            : (($constant['controlNavigation'] ?? '') === '' ? 'thumbnails' : $constant['controlNavigation']);
        $navigateByClick = !empty($this->settings['navigateByClick'])
            ? $this->settings['navigateByClick']
            : (($constant['navigateByClick'] ?? '') === '' ? 'false' : 'true');
        $startSlideId = !empty($this->settings['startSlideId'])
            ? $this->settings['startSlideId']
            : (($constant['startSlideId'] ?? '') === '' ? '0' : $constant['startSlideId']);
        $transitionType = !empty($this->settings['transitionType'])
            ? $this->settings['transitionType']
            : (($constant['transitionType'] ?? '') === '' ? 'move' : $constant['transitionType']);
        $globalCaption = !empty($this->settings['globalCaption'])
            ? $this->settings['globalCaption']
            : (($constant['globalCaption'] ?? '') === '' ? 'false' : 'true');
        $imageAlignCenter = !empty($this->settings['imageAlignCenter'])
            ? $this->settings['imageAlignCenter']
            : (($constant['imageAlignCenter'] ?? '') === '' ? 'false' : 'true');
        $slidesSpacing = !empty($this->settings['slidesSpacing'])
            ? $this->settings['slidesSpacing']
            : (($constant['slidesSpacing'] ?? '') === '' ? '0' : $constant['slidesSpacing']);
        $loopRewind = !empty($this->settings['loopRewind'])
            ? $this->settings['loopRewind']
            : (($constant['loopRewind'] ?? '') === '' ? 'false' : 'true');
        $randomizeSlides = !empty($this->settings['randomizeSlides'])
            ? $this->settings['randomizeSlides']
            : (($constant['randomizeSlides'] ?? '') === '' ? 'false' : $constant['randomizeSlides']);
        $numImagesToPreload = !empty($this->settings['numImagesToPreload'])
            ? $this->settings['numImagesToPreload']
            : (($constant['numImagesToPreload'] ?? '') === '' ? '0' : $constant['numImagesToPreload']);
        $usePreloader = !empty($this->settings['usePreloader'])
            ? $this->settings['usePreloader']
            : (($constant['usePreloader'] ?? '') === '' ? 'false' : $constant['usePreloader']);
        $slidesOrientation = !empty($this->settings['slidesOrientation'])
            ? $this->settings['slidesOrientation']
            : (($constant['slidesOrientation'] ?? '') === '' ? 'horizontal' : $constant['slidesOrientation']);
        $transitionSpeed = !empty($this->settings['transitionSpeed'])
            ? $this->settings['transitionSpeed']
            : (($constant['transitionSpeed'] ?? '') === '' ? '500' : $constant['transitionSpeed']);
        $easeInOut = !empty($this->settings['easeInOut'])
            ? $this->settings['easeInOut']
            : (($constant['easeInOut'] ?? '') === '' ? 'easeInOutSine' : $constant['easeInOut']);
        $easeOut = !empty($this->settings['easeOut'])
            ? $this->settings['easeOut']
            : (($constant['easeOut'] ?? '') === '' ? 'easeOutSine' : $constant['easeOut']);
        $sliderDrag = !empty($this->settings['sliderDrag'])
            ? $this->settings['sliderDrag']
            : (($constant['sliderDrag'] ?? '') === '' ? 'false' : 'true');
        $sliderTouch = !empty($this->settings['sliderTouch'])
            ? $this->settings['sliderTouch']
            : (($constant['sliderTouch'] ?? '') === '' ? 'false' : 'true');
        $allowCSS3 = !empty($this->settings['allowCSS3'])
            ? $this->settings['allowCSS3']
            : (($constant['allowCSS3'] ?? '') === '' ? 'false' : $constant['allowCSS3']);
        $addActiveClass = !empty($this->settings['addActiveClass'])
            ? $this->settings['addActiveClass']
            : (($constant['addActiveClass'] ?? '') === '' ? 'false' : $constant['addActiveClass']);
        $minSlideOffset = !empty($this->settings['minSlideOffset'])
            ? $this->settings['minSlideOffset']
            : (($constant['minSlideOffset'] ?? '') === '' ? '0' : $constant['minSlideOffset']);
        $autoHeight = !empty($this->settings['autoHeight'])
            ? $this->settings['autoHeight']
            : (($constant['autoHeight'] ?? '') === '' ? 'false' : 'true');
        $autoPlayEnabled = !empty($this->settings['autoPlay'])
            ? $this->settings['autoPlay']
            : (($constant['autoPlay'] ?? '') === '' ? 'false' : 'true');
        $autoPlayStopAtAction = !empty($this->settings['autoPlay_stopAtAction'])
            ? $this->settings['autoPlay_stopAtAction']
            : (($constant['autoPlay_stopAtAction'] ?? '') === '' ? 'false' : 'true');
        $autoPlayPauseOnHover = !empty($this->settings['autoPlay_pauseOnHover'])
            ? $this->settings['autoPlay_pauseOnHover']
            : (($constant['autoPlay_pauseOnHover'] ?? '') === '' ? 'false' : 'true');
        $autoPlayDelay = !empty($this->settings['autoPlay_delay'])
            ? $this->settings['autoPlay_delay']
            : (($constant['autoPlay_delay'] ?? '') === '' ? '5000' : $constant['autoPlay_delay']);

        $this->addFooterInlineJs(
            'ns-news-slider-royal-init-' . (int)$getContentId,
            '
            if (typeof jQuery == \'undefined\') {
                alert(\'Please include Jquery library first!\');
            }
                    ' . $id . '
                    arrowsNav: ' . $this->jsScalar($arrowsNav) . ',
                    loop: ' . $this->jsScalar($loop) . ',
                    keyboardNavEnabled: ' . $this->jsScalar($keyboardNavEnabled) . ',
                    controlsInside: ' . $this->jsScalar($controlsInside) . ',
                    imageScaleMode: ' . $this->jsString($imageScaleMode) . ',
                    arrowsNavAutoHide: ' . $this->jsScalar($arrowsNavAutoHide) . ',
                    autoScaleSlider: ' . $this->jsScalar($autoScaleSlider) . ',
                    autoScaleSliderWidth: ' . $this->jsScalar($autoScaleSliderWidth) . ',
                    autoScaleSliderHeight: ' . $this->jsScalar($autoScaleSliderHeight) . ',
                    controlNavigation: ' . $this->jsString($controlNavigation) . ',
                    navigateByClick: ' . $this->jsScalar($navigateByClick) . ',
                    startSlideId: ' . $this->jsScalar($startSlideId) . ',
                    transitionType: ' . $this->jsString($transitionType) . ',
                    globalCaption: ' . $this->jsScalar($globalCaption) . ',
                    imageAlignCenter: ' . $this->jsScalar($imageAlignCenter) . ',
                    slidesSpacing: ' . $this->jsScalar($slidesSpacing) . ',
                    loopRewind: ' . $this->jsScalar($loopRewind) . ',
                    randomizeSlides: ' . $this->jsScalar($randomizeSlides) . ',
                    numImagesToPreload: ' . $this->jsScalar($numImagesToPreload) . ',
                    usePreloader: ' . $this->jsScalar($usePreloader) . ',
                    slidesOrientation: ' . $this->jsString($slidesOrientation) . ',
                    transitionSpeed: ' . $this->jsScalar($transitionSpeed) . ',
                    easeInOut: ' . $this->jsString($easeInOut) . ',
                    easeOut: ' . $this->jsString($easeOut) . ',
                    sliderDrag: ' . $this->jsScalar($sliderDrag) . ',
                    sliderTouch: ' . $this->jsScalar($sliderTouch) . ',
                    allowCSS3: ' . $this->jsScalar($allowCSS3) . ',
                    addActiveClass: ' . $this->jsScalar($addActiveClass) . ',
                    minSlideOffset: ' . $this->jsScalar($minSlideOffset) . ',
                    autoHeight: ' . $this->jsScalar($autoHeight) . ',
                    autoPlay: {
                        enabled: ' . $this->jsScalar($autoPlayEnabled) . ',
                        stopAtAction: ' . $this->jsScalar($autoPlayStopAtAction) . ',
                        pauseOnHover: ' . $this->jsScalar($autoPlayPauseOnHover) . ',
                        delay: ' . $this->jsScalar($autoPlayDelay) . ',
                    },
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
