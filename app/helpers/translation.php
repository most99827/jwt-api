<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

if (!function_exists('protectPlaceholders')) {
    function protectPlaceholders(string $text): array
    {
        preg_match_all('/:\w+/', $text, $m);
        $placeholders = array_unique($m[0] ?? []);
        $map = [];
        foreach ($placeholders as $i => $ph) {
            $token = "__PH_{$i}__";
            $map[$token] = $ph;
            $text = str_replace($ph, $token, $text);
        }
        return [$text, $map];
    }
}

if (!function_exists('restorePlaceholders')) {
    function restorePlaceholders(string $text, array $map): string
    {
        foreach ($map as $token => $ph) {
            $text = str_replace($token, $ph, $text);
        }
        return $text;
    }
}

if (!function_exists('___')) {
    function ___($key, array $replace = [])
    {
        $locale = app()->getLocale();
        if ($locale === 'en') {
            $text = $key;
        } else {
            $slug = Str::slug($key, '_') ?: $key;
            $path = base_path("lang/{$locale}.json");
            $translations = File::exists($path) ? json_decode(File::get($path), true) : [];

            if (isset($translations[$slug])) {
                $text = $translations[$slug];
            } elseif (isset($translations[$key])) {
                $text = $translations[$key];
            } else {
                $text = $key;
                // [$protected, $map] = protectPlaceholders($key);
                // $translated = translate($protected, 'en', $locale);
                // $text = restorePlaceholders($translated, $map);

                // $translations[$slug] = $text;
                // if (!File::exists(dirname($path))) mkdir(dirname($path), 0775, true);
                // File::put($path, json_encode($translations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            }
        }

        foreach ($replace as $placeholder => $value) {
            $text = str_replace(':' . $placeholder, $value, $text);
        }

        return $text;
    }
}

if (!function_exists('translate')) {
    function translate(string $text, string $source = 'en', string $target = 'ar')
    {
        if (empty($text)) return '';
        $url = "https://translate.googleapis.com/translate_a/single?client=gtx&sl={$source}&tl={$target}&dt=t&q=" . urlencode($text);
        $context = stream_context_create([
            'http' => ['method' => 'GET'],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        $response = @file_get_contents($url, false, $context);
        $data = json_decode($response, true);
        return $data[0][0][0] ?? $text;
    }
}
