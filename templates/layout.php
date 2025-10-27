<?php
/** @var string $body */
/** @var array $navigation */
/** @var string $language */
/** @var ?\App\Docs\Document $document */
/** @var \App\Http\Request $request */
/** @var string $currentSlug */
/** @var string $pageType */

use App\Config;

$languageMeta = Config::languageMeta();
$titleParts = [];
if ($pageType === '404') {
    $titleParts[] = 'ไม่พบหน้านี้';
} elseif ($document) {
    $titleParts[] = $document->title;
}
$titleParts[] = Config::SITE_NAME;
$title = implode(' | ', array_filter($titleParts));
$description = $document ? $document->description : Config::languageMeta()['description'];
$canonicalSlug = $pageType === 'document' && $document ? $document->slug : '';
$canonical = $request->urlFor($canonicalSlug);
$themeColor = '#0d1b2a';
$basePath = rtrim($request->basePath(), '/');
$asset = function ($path) use ($basePath) {
    return ($basePath ?: '').'/assets/'.ltrim($path, '/');
};

/**
 * Find title from navigation by slug
 * @param array $nav
 * @param string $slug
 * @return string|null
 */
function findTitleBySlug(array $nav, string $slug): ?string
{
    foreach ($nav as $item) {
        if ($item['slug'] === $slug) {
            return $item['title'];
        }
        if (!empty($item['children'])) {
            $result = findTitleBySlug($item['children'], $slug);
            if ($result !== null) {
                return $result;
            }
        }
    }
    return null;
}

$breadcrumbsJson = null;
if ($pageType === 'document' && $document) {
    $crumbs = [];
    $position = 1;
    $slugParts = explode('/', $document->slug);

    foreach ($slugParts as $index => $segment) {
        if ($segment === '') {
            continue;
        }

        // Build partial slug for this breadcrumb
        $partialSlug = implode('/', array_slice($slugParts, 0, $index + 1));

        // Try to find title from navigation
        $name = findTitleBySlug($navigation, $partialSlug);

        // Fallback to humanized segment if not found
        if ($name === null) {
            $name = App\Support\Str::humanize($segment);
        }

        $crumbs[] = [
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => $name,
            'item' => $request->urlFor($partialSlug)
        ];
    }
    if (!empty($crumbs)) {
        $breadcrumbsJson = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $crumbs
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}

/**
 * @param array $items
 * @param string $currentSlug
 * @param \App\Http\Request $request
 * @return mixed
 */
function renderNavigation(array $items, string $currentSlug, \App\Http\Request $request): string
{
    $html = '<ul class="toc">';
    foreach ($items as $item) {
        $isActive = $currentSlug === $item['slug'] || strpos($currentSlug, $item['slug'].'/') === 0;
        $classes = ['toc-item'];
        if ($isActive) {
            $classes[] = 'active';
        }
        if (!empty($item['children'])) {
            $classes[] = 'has-children';
        }
        // helper to check if any descendant is active
        $hasActiveDescendant = function (array $children) use (&$hasActiveDescendant, $currentSlug) {
            foreach ($children as $child) {
                if ($currentSlug === $child['slug'] || ($child['slug'] !== '' && strpos($currentSlug, $child['slug'].'/') === 0)) {
                    return true;
                }

                if (!empty($child['children']) && $hasActiveDescendant($child['children'])) {
                    return true;
                }
            }

            return false;
        };
        $html .= '<li class="'.implode(' ', $classes).'">';
        if (!empty($item['children'])) {
            $childActive = $hasActiveDescendant($item['children']);
            $html .= '<details'.(($isActive || $childActive) ? ' open' : '').'>';
            $html .= '<summary>';
            $html .= '<i class="bi bi-folder"></i>';
            $html .= '<span>'.htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8').'</span>';
            $html .= '<i class="bi bi-chevron-right toggle-icon"></i>';
            $html .= '</summary>';
            $html .= renderNavigation($item['children'], $currentSlug, $request);
            $html .= '</details>';
        } else {
            $href = htmlspecialchars($request->urlFor($item['slug']), ENT_QUOTES, 'UTF-8');
            $html .= '<a href="'.$href.'"><i class="bi bi-file-text"></i><span>'.htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8').'</span></a>';
        }
        $html .= '</li>';
    }
    $html .= '</ul>';

    return $html;
}
?>
<!DOCTYPE html>
<html lang="<?=htmlspecialchars($languageMeta['lang'] ?? substr($languageMeta['locale'], 0, 2), ENT_QUOTES, 'UTF-8');?>" dir="<?=htmlspecialchars($languageMeta['dir'], ENT_QUOTES, 'UTF-8');?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?=htmlspecialchars($description, ENT_QUOTES, 'UTF-8');?>">
    <meta name="theme-color" content="<?=$themeColor;?>">
    <title><?=htmlspecialchars($title, ENT_QUOTES, 'UTF-8');?></title>
    <link rel="canonical" href="<?=htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8');?>">
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:url" content="<?=htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8');?>">
    <meta property="og:title" content="<?=htmlspecialchars($title, ENT_QUOTES, 'UTF-8');?>">
    <meta property="og:description" content="<?=htmlspecialchars($description, ENT_QUOTES, 'UTF-8');?>">
    <meta property="og:site_name" content="<?=htmlspecialchars(Config::SITE_NAME, ENT_QUOTES, 'UTF-8');?>">
    <meta property="og:locale" content="<?=htmlspecialchars($languageMeta['locale'], ENT_QUOTES, 'UTF-8');?>">
    <meta property="og:image" content="<?=htmlspecialchars($request->urlFor('').'assets/images/og-image.png', ENT_QUOTES, 'UTF-8');?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?=htmlspecialchars(Config::SITE_NAME, ENT_QUOTES, 'UTF-8');?>">

    <!-- X (Twitter) -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?=htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8');?>">
    <meta name="twitter:title" content="<?=htmlspecialchars($title, ENT_QUOTES, 'UTF-8');?>">
    <meta name="twitter:description" content="<?=htmlspecialchars($description, ENT_QUOTES, 'UTF-8');?>">
    <meta name="twitter:image" content="<?=htmlspecialchars($request->urlFor('').'assets/images/og-image.png', ENT_QUOTES, 'UTF-8');?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Sarabun:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?=htmlspecialchars($asset('css/app.css'), ENT_QUOTES, 'UTF-8');?>">
    <link rel="stylesheet" href="<?=htmlspecialchars($asset('css/syntaxhighlightercomponent.css'), ENT_QUOTES, 'UTF-8');?>">
    <link rel="stylesheet" href="<?=htmlspecialchars($asset('css/quiz-styles.css'), ENT_QUOTES, 'UTF-8');?>">
    <link rel="stylesheet" href="<?=htmlspecialchars($asset('css/ai-chat.css'), ENT_QUOTES, 'UTF-8');?>">
<?php if ($breadcrumbsJson): ?>
    <script type="application/ld+json"><?=$breadcrumbsJson;?></script>
<?php endif; ?>
</head>
<body data-page-type="<?=htmlspecialchars($pageType, ENT_QUOTES, 'UTF-8');?>">
    <div class="layout">
        <aside class="sidebar" aria-label="Documentation navigation">
            <div class="sidebar-header">
                <a class="brand" href="<?=htmlspecialchars($request->urlFor(''), ENT_QUOTES, 'UTF-8');?>">
                    <i class="bi bi-code-square"></i>
                    <span>OpenLesson</span>
                </a>
                <button class="sidebar-toggle" data-sidebar-toggle aria-label="Toggle navigation">
                    <i class="bi bi-list"></i>
                </button>
            </div>
            <nav>
                <?=renderNavigation($navigation, $currentSlug, $request);?>
            </nav>
        </aside>
        <main class="content">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="sidebar-toggle" data-sidebar-toggle aria-label="Toggle navigation">
                        <i class="bi bi-list"></i>
                    </button>
                    <h1><?=htmlspecialchars(Config::SITE_NAME, ENT_QUOTES, 'UTF-8');?></h1>
                </div>
                <div class="topbar-actions">
                    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode">
                        <i class="bi bi-moon-stars"></i>
                    </button>
                </div>
            </header>
            <article class="doc-wrapper">
                <?=$body;?>
            </article>
        </main>
    </div>
    <script src="<?=htmlspecialchars($asset('js/app.js'), ENT_QUOTES, 'UTF-8');?>"></script>
    <script src="<?=htmlspecialchars($asset('js/SyntaxHighlighterComponent.js'), ENT_QUOTES, 'UTF-8');?>"></script>
    <script src="<?=htmlspecialchars($asset('js/playground.js'), ENT_QUOTES, 'UTF-8');?>"></script>
    <script src="<?=htmlspecialchars($asset('js/social-sharing.js'), ENT_QUOTES, 'UTF-8');?>"></script>
    <script src="<?=htmlspecialchars($asset('js/quiz.js'), ENT_QUOTES, 'UTF-8');?>"></script>
    <script src="<?=htmlspecialchars($asset('js/ai-chat.js'), ENT_QUOTES, 'UTF-8');?>"></script>
    <script>
    (function() {
        // Initialize SyntaxHighlighterComponent when available
        function initSH() {
            try {
                if (window.SyntaxHighlighterComponent && typeof window.SyntaxHighlighterComponent.init === 'function') {
                    window.SyntaxHighlighterComponent.init();

                    // Set locale based on current page language
                    try {
                        var pageLang = <?=json_encode($language);?> === 'th' ? 'th' : 'en';
                        if (window.SyntaxHighlighterComponent.state) {
                            window.SyntaxHighlighterComponent.state.currentLocale = pageLang;
                            if (typeof window.SyntaxHighlighterComponent.updateUIText === 'function') {
                                window.SyntaxHighlighterComponent.updateUIText();
                            }
                        }
                    } catch (e) {
                        // ignore
                    }

                    // Sync theme class
                    var theme = document.body.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
                    document.querySelectorAll('.highlighted-code').forEach(function(el) {
                        el.classList.remove('light', 'dark');
                        el.classList.add(theme);
                    });

                    return;
                }
            } catch (err) {
                console.error('init SyntaxHighlighterComponent error:', err);
            }

            // Retry shortly if not ready
            setTimeout(initSH, 150);
        }

        initSH();
    })();
    </script>
</body>
</html>
