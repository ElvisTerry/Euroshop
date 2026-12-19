<?php
namespace App\Core;

/**
 * Pagination : calcule la page courante et génère la navigation (en conservant les filtres de l'URL).
 *   $pager = new Paginator($total, 20);          // page lue dans ?page=
 *   $rows  = $model->list($pager->perPage, $pager->offset());   // pagination SQL
 *   $rows  = $pager->slice($allRows);                           // ou découpage d'un tableau
 *   echo $pager->render();
 */
class Paginator
{
    public int $page;
    public int $perPage;
    public int $total;
    public int $pages;

    public function __construct(int $total, int $perPage = 20, ?int $page = null)
    {
        $this->perPage = max(1, $perPage);
        $this->total   = max(0, $total);
        $this->pages   = max(1, (int) ceil($this->total / $this->perPage));
        $page ??= (int) ($_GET['page'] ?? 1);
        $this->page = min(max(1, $page), $this->pages);
    }

    public function offset(): int
    {
        return ($this->page - 1) * $this->perPage;
    }

    // Extrait la page courante d'un tableau complet
    public function slice(array $items): array
    {
        return array_slice(array_values($items), $this->offset(), $this->perPage);
    }

    // Numéros de pages à afficher (première, dernière, voisines) ; null = points de suspension
    public function window(): array
    {
        $list = [];
        $last = 0;
        for ($i = 1; $i <= $this->pages; $i++) {
            if ($i === 1 || $i === $this->pages || abs($i - $this->page) <= 2) {
                if ($last && $i - $last > 1) {
                    $list[] = null;
                }
                $list[] = $i;
                $last = $i;
            }
        }
        return $list;
    }

    private function link(int $page): string
    {
        $path  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $query = $_GET;
        $query['page'] = $page;
        return htmlspecialchars($path . '?' . http_build_query($query), ENT_QUOTES, 'UTF-8');
    }

    // Navigation HTML (vide s'il n'y a qu'une page)
    public function render(): string
    {
        if ($this->pages <= 1) {
            return '';
        }
        $html = '<nav class="pagination" aria-label="Pagination">';
        if ($this->page > 1) {
            $html .= '<a href="' . $this->link($this->page - 1) . '" rel="prev">←</a>';
        }
        foreach ($this->window() as $p) {
            if ($p === null) {
                $html .= '<span class="dots">…</span>';
            } elseif ($p === $this->page) {
                $html .= '<a class="active" aria-current="page" href="' . $this->link($p) . '">' . $p . '</a>';
            } else {
                $html .= '<a href="' . $this->link($p) . '">' . $p . '</a>';
            }
        }
        if ($this->page < $this->pages) {
            $html .= '<a href="' . $this->link($this->page + 1) . '" rel="next">→</a>';
        }
        return $html . '</nav>';
    }
}
