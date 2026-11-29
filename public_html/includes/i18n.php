<?php

/** A language choice follows the visitor between the tree and the dashboard. */
function ft_locale(): string {
    static $locale = null;
    if ($locale !== null) return $locale;

    $languages = ['en', 'vi'];
    $choice = $_GET['lang'] ?? null;
    if (in_array($choice, $languages, true)) {
        $secure = str_starts_with(getenv('APP_URL') ?: '', 'https://')
            || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
        setcookie('ft_locale', $choice, ['expires' => time() + 31536000, 'path' => '/', 'secure' => $secure, 'samesite' => 'Lax']);
        return $locale = $choice;
    }
    $preference = $_COOKIE['ft_locale'] ?? getenv('FT_DEFAULT_LANG');
    return $locale = in_array($preference, $languages, true) ? $preference : 'en';
}

function ft_messages(): array {
    static $messages = null;
    return $messages ??= ft_locale() === 'vi'
        ? (json_decode(file_get_contents(__DIR__ . '/locales/vi.json'), true) ?: [])
        : [];
}

function ft_t(string $message): string {
    return ft_messages()[$message] ?? $message;
}

function ft_e(string $message): string {
    return htmlspecialchars(ft_t($message), ENT_QUOTES, 'UTF-8');
}

function ft_language_url(): string {
    $query = $_GET;
    $query['lang'] = ft_locale() === 'vi' ? 'en' : 'vi';
    return '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
}

/** Share the same catalogue with scripts that render the tree and admin views. */
function ft_i18n_script(): string {
    $messages = json_encode((object)ft_messages(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    $languageUrl = json_encode(ft_language_url(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    return <<<HTML
<script>
(() => {
    const messages = $messages;
    const valueLabels = { male: 'Male', female: 'Female', other: 'Other', owner: 'Owner', editor: 'Editor', viewer: 'Viewer' };
    window.ftT = (message) => Object.hasOwn(messages, message) ? messages[message] : message;
    window.ftValueLabel = (value) => value ? window.ftT(Object.hasOwn(valueLabels, value) ? valueLabels[value] : 'Other') : '';
    window.ftLanguageUrl = $languageUrl;
})();
</script>
HTML;
}
