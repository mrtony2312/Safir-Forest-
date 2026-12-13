<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class PageController extends Controller
{
    protected function pages(): array
    {
        static $pages;

        return $pages ??= collect(
            json_decode(File::get(database_path('data/pages.json')), true)
        )->keyBy('slug')->all();
    }

    public function show(string $slug): View
    {
        $page = $this->pages()[$slug] ?? abort(404);

        if ($slug === 'metode-de-plata') {
            $page['content'] = str_replace(
                '<!--site-text:payment.exclusive-->',
                '<p>'.__('Il pagamento sullo shop avviene esclusivamente tramite bonifico anticipato. Nessun altro metodo è disponibile al momento dell’ordine.').'</p>',
                $page['content']
            );
            $page['content'] = str_replace(
                '<!--bank-transfer-instructions-->',
                view('partials.bank-transfer-instructions', ['inline' => true])->render(),
                $page['content']
            );
        }

        if (! empty($page['legal'])) {
            return view('legal-page', [
                'page' => $page,
                'tableOfContents' => $this->tableOfContents($page['content']),
                'legalPages' => collect($this->pages())
                    ->filter(fn (array $legalPage) => ! empty($legalPage['legal']))
                    ->map(fn (array $legalPage) => ['slug' => $legalPage['slug'], 'title' => $legalPage['title']])
                    ->values()
                    ->all(),
            ]);
        }

        return view('page', ['page' => $page]);
    }

    /**
     * @return list<array{id: string, title: string}>
     */
    protected function tableOfContents(string $content): array
    {
        preg_match_all('/<h2 id="([^"]+)">(.*?)<\/h2>/su', $content, $matches, PREG_SET_ORDER);

        return array_map(fn (array $match) => [
            'id' => $match[1],
            'title' => html_entity_decode(strip_tags($match[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        ], $matches);
    }
}
