<?php

namespace Silverstripe\CSP\Fragments;

use Silverstripe\CSP\Directive;
use Silverstripe\CSP\Keyword;
use Silverstripe\CSP\Policies\Policy;

/**
 * Allows the Cookiebot consent banner to load, check consent and log it.
 *
 * Covers Cookiebot's default `.com` servers only; a site on its EU CDN adds the `.eu` domains in its own policy.
 *
 * Allows inline styles for the `<style>` block the banner injects. Browsers ignore `'unsafe-inline'` once a policy
 * calls `addNonceForDirective(Directive::STYLE)`, so a site with a style nonce must allow the banner's styles itself.
 *
 * https://support.cookiebot.com/hc/en-us/articles/360018907220-Cookiebot-and-Content-Security-Protocol-CSP
 */
class Cookiebot implements Fragment
{
    public static function addTo(Policy $policy): void
    {
        $domains = [
            'https://consent.cookiebot.com',
            'https://consentcdn.cookiebot.com',
        ];

        $policy
            ->addDirective(Directive::SCRIPT, $domains)
            ->addDirective(Directive::CONNECT, $domains)
            ->addDirective(Directive::FRAME, 'https://consentcdn.cookiebot.com')
            ->addDirective(Directive::IMG, 'https://imgsct.cookiebot.com')
            ->addDirective(Directive::STYLE, Keyword::UNSAFE_INLINE);
    }
}
