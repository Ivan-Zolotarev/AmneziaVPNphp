<?php
/**
 * Knowledge base: a static registry of guides.
 * Each guide is rendered from templates/kb/articles/{slug}.twig.
 */
class KnowledgeBase {
    public static function articles(): array {
        return [
            'keenetic-amneziawg' => [
                'title' => 'Настройка AmneziaWG с обфускацией (asc) на роутерах Keenetic',
                'summary' => 'Импорт .conf в Keenetic и применение параметров Jc, Jmin, Jmax, S1, S2, H1–H4 через CLI.',
                'icon' => 'fa-network-wired',
                'tags' => ['Keenetic', 'AmneziaWG', 'CLI'],
            ],
        ];
    }

    public static function get(string $slug): ?array {
        $articles = self::articles();
        if (!isset($articles[$slug])) {
            return null;
        }
        return ['slug' => $slug] + $articles[$slug];
    }
}
