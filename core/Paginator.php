<?php

declare(strict_types=1);


class Paginator
{

    public array $items;
    public int $total;
    public int $currentPage;
    public int $perPage;

    public function __construct(
        array $items,
        int $total,
        int $currentPage,
        int $perPage,
    ) {
        $this->items = $items;
        $this->total = $total;
        $this->currentPage = $currentPage;
        $this->perPage = $perPage;
    }


    public static function fromQuery(
        string $countSql,
        string $dataSql,
        array $params,
        int $page,
        int $perPage,
    ): self {
        $page = max(1, $page);
        $perPage = max(1, $perPage);

        $total = (int) (Database::fetch($countSql, $params)['total'] ?? 0);

        $totalPages = (int) ceil($total / $perPage);

        if ($page > $totalPages && $totalPages > 0) {
            $page = $totalPages;
        }

        $offset = ($page - 1) * $perPage;

        $items = Database::fetchAll(
            $dataSql . ' LIMIT ' . $perPage . ' OFFSET ' . $offset,
            $params
        );

        return new self($items, $total, $page, $perPage);
    }

    public function totalPages(): int
    {
        return (int) ceil($this->total / max(1, $this->perPage));
    }

    public function hasPrevious(): bool
    {
        return $this->currentPage > 1;
    }

    public function hasNext(): bool
    {
        return $this->currentPage < $this->totalPages();
    }

    public function previousPage(): int
    {
        return max(1, $this->currentPage - 1);
    }

    public function nextPage(): int
    {
        return min($this->totalPages(), $this->currentPage + 1);
    }


    public function from(): int
    {
        if ($this->total === 0) {
            return 0;
        }

        return ($this->currentPage - 1) * $this->perPage + 1;
    }


    public function to(): int
    {
        return min($this->total, $this->currentPage * $this->perPage);
    }


    public function pageRange(int $surround = 2): array
    {
        $totalPages = $this->totalPages();

        if ($totalPages <= 1) {
            return [];
        }

        if ($totalPages <= ($surround * 2 + 5)) {
            return range(1, $totalPages);
        }

        $pages = [];
        $pages[] = 1;

        $rangeStart = max(2, $this->currentPage - $surround);
        $rangeEnd = min($totalPages - 1, $this->currentPage + $surround);

        if ($rangeStart > 2) {
            $pages[] = null;
        }

        for ($i = $rangeStart; $i <= $rangeEnd; $i++) {
            $pages[] = $i;
        }

        if ($rangeEnd < $totalPages - 1) {
            $pages[] = null;
        }

        $pages[] = $totalPages;

        return $pages;
    }

    public function isEmpty(): bool
    {
        return $this->items === [];
    }

    public function count(): int
    {
        return count($this->items);
    }
}
