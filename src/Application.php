<?php

namespace App;

use App\Docs\DocumentRepository;
use App\Http\Request;
use App\Http\Response;
use App\Support\Str;
use App\Support\View;

class Application
{
    /** @var DocumentRepository */
    private $documents;

    /** @var View */
    private $view;

    /**
     * @param DocumentRepository $documents
     * @param View $view
     */
    public function __construct(DocumentRepository $documents, View $view)
    {
        $this->documents = $documents;
        $this->view = $view;
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function handle(Request $request): Response
    {
        $segments = $request->segments();
        $language = Config::LANGUAGE;

        if ($this->isSitemap($segments)) {
            return $this->renderSitemap($request);
        }

        $document = $this->documents->getDocument($language, $segments);
        if ($document === null) {
            return $this->notFound($language, $request);
        }

        $navigation = $this->documents->navigation($language);
        $breadcrumbs = $this->buildBreadcrumbs($document->slug, $request);
        $body = $this->view->render('document', [
            'document' => $document,
            'breadcrumbs' => $breadcrumbs,
            'language' => $language,
            'request' => $request
        ]);

        $content = $this->view->render('layout', [
            'body' => $body,
            'document' => $document,
            'language' => $language,
            'navigation' => $navigation,
            'currentSlug' => $document->slug,
            'request' => $request,
            'pageType' => 'document'
        ]);

        return Response::html($content);
    }



    /**
     * @param string $language
     * @param array $languages
     * @param Request $request
     */
    private function notFound(string $language, Request $request): Response
    {
        $navigation = $this->documents->navigation($language);
        $body = $this->view->render('404', [
            'language' => $language,
            'request' => $request
        ]);
        $content = $this->view->render('layout', [
            'body' => $body,
            'document' => null,
            'language' => $language,
            'navigation' => $navigation,
            'currentSlug' => '',
            'request' => $request,
            'pageType' => '404'
        ]);

        return Response::notFound($content);
    }

    /**
     * @param string $slug
     * @param Request $request
     * @return mixed
     */
    private function buildBreadcrumbs(string $slug, Request $request): array
    {
        if ($slug === 'index') {
            return [];
        }

        $segments = array_values(array_filter(explode('/', $slug)));
        if (empty($segments)) {
            return [];
        }

        // Get navigation to find titles
        $language = Config::LANGUAGE;
        $navigation = $this->documents->navigation($language);

        $breadcrumbs = [];
        $path = '';
        foreach ($segments as $segment) {
            $path = $path === '' ? $segment : $path.'/'.$segment;

            // Try to find title from navigation
            $title = $this->documents->getTitleBySlug($language, $path);

            // Fallback to humanized segment if not found
            if ($title === null) {
                $title = Str::humanize($segment);
            }

            $breadcrumbs[] = [
                'title' => $title,
                'slug' => $path,
                'url' => $request->urlFor($path)
            ];
        }

        return $breadcrumbs;
    }

    /**
     * @param array $segments
     * @return mixed
     */
    private function isSitemap(array $segments): bool
    {
        if (empty($segments)) {
            return false;
        }

        $last = end($segments);

        return $last === 'sitemap.xml';
    }

    /**
     * @param Request $request
     */
    private function renderSitemap(Request $request): Response
    {
        $language = Config::LANGUAGE;
        $navigation = $this->documents->navigation($language);
        $urls = [];
        $urls[] = $request->urlFor('');
        $urls = array_merge($urls, $this->flattenNavigation($navigation, $request));

        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;
        $urlset = $dom->createElement('urlset');
        $urlset->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        foreach (array_unique($urls) as $url) {
            $urlElement = $dom->createElement('url');
            $loc = $dom->createElement('loc', htmlspecialchars($url, ENT_XML1, 'UTF-8'));
            $urlElement->appendChild($loc);
            $urlset->appendChild($urlElement);
        }
        $dom->appendChild($urlset);

        return Response::xml($dom->saveXML());
    }

    /**
     * @param array $navigation
     * @param Request $request
     * @return mixed
     */
    private function flattenNavigation(array $navigation, Request $request): array
    {
        $urls = [];
        foreach ($navigation as $item) {
            if (!empty($item['slug'])) {
                $urls[] = $request->urlFor($item['slug']);
            }
            if (!empty($item['children'])) {
                $urls = array_merge($urls, $this->flattenNavigation($item['children'], $request));
            }
        }

        return $urls;
    }


}
