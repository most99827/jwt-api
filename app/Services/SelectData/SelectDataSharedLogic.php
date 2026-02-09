<?php

namespace App\Services\SelectData;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;

/**
 * SelectDataSharedLogic
 *
 * @package App\Services\SelectData
 * @author Eslam Elbanna <eslamelbanna02@gmail.com>
 * @copyright Eslam Elbanna
 */
abstract class SelectDataSharedLogic
{
    /**
     * Get the columns that will be selected in the report.
     *
     * @return array
     */
    abstract protected function getSelectColumns(): array;

    /**
     * Get the base query for the report.
     *
     * @return Builder|EloquentBuilder
     */
    abstract protected function getQuery();

    abstract protected function getFilters();

    /**
     * Get the default column for ordering the results.
     *
     * @return string
     */
    protected function getOrderColumn(): string
    {
        return $this->getSelectColumns()[0];
    }

    public function applySearch($query, array $filters)
    {
        $text = strtolower(request("searchText")) == strtolower("all") ? "%%" : strtolower(request("searchText"));
        if (count($filters) > 0) {
            $query->when($text, function ($query) use ($filters, $text) {
                $query->where(function ($q) use ($filters, $text) {
                    foreach ($filters as $key => $filter) {
                        if ($key === 0) {
                            $q->whereRaw("LOWER($filter) LIKE ?", ['%' . $text . '%']);
                        } else {
                            $q->orWhereRaw("LOWER($filter) LIKE ?", ['%' . $text . '%']);
                        }
                    }
                });
            });
        }
        return $query;
    }

    protected function baseQueryConditions()
    {
        return $this->getQuery();
    }

    /**
     * Get the query after applying filters and additional logic.
     *
     * @return Builder|EloquentBuilder
     */
    private function buildReportQuery()
    {
        return $this->applySearch($this->baseQueryConditions(), $this->getFilters());
    }

    /**
     * Get the count of rows in the report.
     *
     * @return JsonResponse
     */

    public function getSelectData(): JsonResponse
    {
        $records = $this->buildReportQuery()
            ->select($this->getSelectColumns())
            ->orderBy($this->getOrderColumn(), 'DESC')
            ->take($this->take())
            ->get();

        return response()->json([
            'items' => $this->transformData($records),
            'success' => true,
        ], 200);
    }

    public function take(): int
    {
        return 50;
    }


    /**
     * Transform the data before returning it in the response.
     *
     * @param $records
     * @return array
     */
    abstract protected function transformData($records): array;
}
