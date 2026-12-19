<?php

namespace App\Support;

/**
 * The "Gold & silver bullion" block on the home page, editable in Admin → Homepage bullion.
 * Saved as one setting (home_bullion); anything not saved falls back to the wording the site shipped with.
 */
class HomeBullion
{
    public const ROWS = 3;

    public static function defaults(): array
    {
        return [
            'show' => true,
            'image' => null,                      // 'home/….webp' uploaded; null = the photo of a gold bar from the shop
            'label' => 'Gold & silver bullion',
            'title' => 'Pure gold and silver, *at today’s rate.*',
            'text' => '99.99% pure bars and coins from RCM, PAMP and Valcambi — plus Lakshmi Diwali gold bars and Lakshmi Ganpati silver coins. Every bar and coin comes sealed, with an assay certificate where applicable.',
            'rows' => [
                ['name' => 'Gold bars', 'value' => '1 g · 2.5 g · 5 g · 10 g · 1 oz · 50 g · 100 g'],
                ['name' => 'Silver', 'value' => '1 kg and 100 oz bars · 1 oz, 5 g and 10 g coins'],
            ],
            'show_rates' => true,                 // today's gold and silver price (set in Settings → Gold & silver)
            'buy_title' => 'We buy',
            'buy_main' => 'Gold & silver bullion',
            'buy_sub' => 'Sealed, or purity-tested first',
            'button1_label' => 'Ask today’s price',
            'button1_message' => 'Hi Avya Jewels, could you share today’s gold and silver prices?',
            'button2_label' => 'Browse bars & coins',
            'button2_link' => '',                 // blank = the shop's gold & silver page
        ];
    }

    /** What is saved, filled in with the shipped wording wherever a field is missing. */
    public static function current(?array $saved): array
    {
        $d = self::defaults();
        $saved = is_array($saved) ? $saved : [];
        foreach ($d as $key => $default) {
            if (array_key_exists($key, $saved) && $key !== 'rows') {
                $d[$key] = $saved[$key];
            }
        }
        if (isset($saved['rows']) && is_array($saved['rows'])) {
            $d['rows'] = array_values(array_filter($saved['rows'], fn ($r) => is_array($r) && (filled($r['name'] ?? null) || filled($r['value'] ?? null))));
        }

        return $d;
    }

    /** For the storefront: text is escaped here (the page inserts it as HTML); the WhatsApp message stays plain because the page URL-encodes it. */
    public static function forSite(?array $saved): array
    {
        $c = self::current($saved);

        return [
            'show' => (bool) $c['show'],
            'image' => $c['image'] ? asset('uploads/'.$c['image']) : null,
            'label' => e((string) $c['label']),
            'title' => preg_replace('/\*(.+?)\*/', '<i>$1</i>', e((string) $c['title'])),
            'text' => e((string) $c['text']),
            'rows' => array_map(fn ($r) => ['name' => e((string) ($r['name'] ?? '')), 'value' => e((string) ($r['value'] ?? ''))], $c['rows']),
            'show_rates' => (bool) $c['show_rates'],
            'buy_title' => e((string) $c['buy_title']),
            'buy_main' => e((string) $c['buy_main']),
            'buy_sub' => e((string) $c['buy_sub']),
            'button1_label' => e((string) $c['button1_label']),
            'button1_message' => (string) $c['button1_message'],
            'button2_label' => e((string) $c['button2_label']),
            'button2_link' => e((string) $c['button2_link']),
        ];
    }
}
