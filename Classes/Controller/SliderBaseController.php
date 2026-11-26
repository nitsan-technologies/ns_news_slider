<?php

namespace NITSAN\NsNewsSlider\Controller;

use GeorgRinger\News\Controller\NewsController;
use TYPO3\CMS\Core\Page\AssetCollector;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

class SliderBaseController extends NewsController
{
    /**
     * @param array|null $overwriteDemand
     * @return QueryResultInterface|array
     */
    public function findNews(?array $overwriteDemand = null): QueryResultInterface|array
    {
        $demand = parent::createDemandObjectFromSettings($this->settings);
        if ($this->settings['disableOverrideDemand'] != 1 && $overwriteDemand !== null) {
            $demand = parent::overwriteDemandObject($demand, $overwriteDemand);
        }
        $news = $this->newsRepository->findDemanded($demand);
        if (!count($news)) {
            $this->addFlashMessage(
                LocalizationUtility::translate('fe.nonews', 'ns_news_slider'),
                LocalizationUtility::translate('fe.nonewsTitle', 'ns_news_slider'),
                ContextualFeedbackSeverity::WARNING
            );
        }
        return $news;
    }

    /**
     * Encode a value as a JavaScript string literal (including quotes).
     * Use wherever FlexForm/TypoScript values were previously concatenated inside quotes.
     */
    protected function jsString(mixed $value): string
    {
        return (string)json_encode(
            (string)$value,
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
        );
    }

    /**
     * Encode a value for an unquoted JS context (booleans / numbers).
     * Preserves previous behaviour for "true"/"false" and numeric strings; other
     * strings are emitted as JSON strings so they cannot break out of the script.
     */
    protected function jsScalar(mixed $value): string
    {
        if ($value === true || $value === 'true') {
            return 'true';
        }
        if ($value === false || $value === 'false' || $value === null) {
            return 'false';
        }
        if (is_int($value) || is_float($value)) {
            return (string)json_encode($value);
        }
        if (is_string($value) && preg_match('/^-?\d+(\.\d+)?$/', $value) === 1) {
            return $value;
        }

        return $this->jsString($value);
    }

    /**
     * Encode a jQuery selector for use as $(…).
     */
    protected function jsJquerySelector(mixed $selector): string
    {
        return '$(' . $this->jsString($selector) . ')';
    }

    /**
     * JSON-encode a full options object for safe embedding in inline JS.
     *
     * @param array<string, mixed> $options
     */
    protected function jsOptionsObject(array $options): string
    {
        return (string)json_encode(
            $options,
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
        );
    }

    /**
     * Public resource path for AssetCollector (works in classic and Composer mode).
     */
    protected function publicResource(string $pathUnderPublic): string
    {
        return 'EXT:ns_news_slider/Resources/Public/' . ltrim($pathUnderPublic, '/');
    }

    /**
     * Register a stylesheet so it is stored with the page cache (cacheable plugins).
     */
    protected function addStyleSheet(string $identifier, string $source): void
    {
        GeneralUtility::makeInstance(AssetCollector::class)->addStyleSheet(
            $identifier,
            $source,
            ['rel' => 'stylesheet', 'type' => 'text/css'],
            ['priority' => true]
        );
    }

    /**
     * Register a footer JavaScript file (persisted with page cache).
     */
    protected function addFooterJsFile(string $identifier, string $source): void
    {
        GeneralUtility::makeInstance(AssetCollector::class)->addJavaScript(
            $identifier,
            $source,
            [],
            ['priority' => false]
        );
    }

    /**
     * Register footer inline JavaScript (persisted with page cache).
     * Pass raw JS without surrounding <script> tags.
     */
    protected function addFooterInlineJs(string $identifier, string $javaScript): void
    {
        GeneralUtility::makeInstance(AssetCollector::class)->addInlineJavaScript(
            $identifier,
            $javaScript,
            [],
            ['priority' => false]
        );
    }
}
