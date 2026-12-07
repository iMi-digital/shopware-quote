<?php

declare(strict_types=1);

namespace ImiDiQuote\Subscriber;

use Shopware\Core\System\Snippet\Event\SnippetsThemeResolveEvent;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * The plugin's snippet files replace cart/order wording with request wording.
 * Shopware filters snippet files by "unused themes" per sales channel, so the
 * files are marked unused wherever the override is not enabled.
 */
class SnippetSubscriber implements EventSubscriberInterface
{
    // Technical name of the plugin's snippet files (the bundle name)
    private const SNIPPET_SOURCE = 'ImiDiQuote';

    public function __construct(private readonly SystemConfigService $systemConfig)
    {
    }

    public static function getSubscribedEvents(): array
    {
        // Run after the storefront's ThemeSnippetsSubscriber, which replaces the unused list
        return [SnippetsThemeResolveEvent::class => ['onSnippetsThemeResolve', -100]];
    }

    public function onSnippetsThemeResolve(SnippetsThemeResolveEvent $event): void
    {
        $salesChannelId = $event->getSalesChannelId();

        if (
            $salesChannelId !== null
            && $this->systemConfig->getBool('ImiDiQuote.config.enabled', $salesChannelId)
            && $this->systemConfig->getBool('ImiDiQuote.config.overrideSnippets', $salesChannelId)
        ) {
            return;
        }

        $event->setUnusedThemes([...$event->getUnusedThemes(), self::SNIPPET_SOURCE]);
    }
}
