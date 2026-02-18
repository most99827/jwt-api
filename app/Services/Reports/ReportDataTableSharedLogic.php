<?php

namespace App\Services\Reports;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

abstract class ReportDataTableSharedLogic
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

    /**
     * Get the default column for ordering the results.
     *
     * @return string
     */
    protected function getOrderColumn(): string
    {
        return $this->getSelectColumns() ? $this->getSelectColumns()[0] : '';
    }

    /**
     * Get the query after applying filters and additional logic.
     *
     * @return Builder|EloquentBuilder
     */
    private function buildReportQuery()
    {
        return $this->applyQueryModifications();
    }

    /**
     * Apply filters and additional logic to the query.
     *
     * @return Builder|EloquentBuilder
     */
    protected function applyQueryModifications()
    {
        return $this->applyFilters($this->getFilters(), $this->getQuery());
    }


    /**
     * Override this method to apply additional filters to the query.
     *
     * @return array
     */
    protected function getFilters(): array
    {
        return [];
    }

    /**
     * Get the count of rows in the report.
     *
     * @return JsonResponse
     */
    public function getReportCount(): JsonResponse
    {
        $rowCount = $this->buildReportQuery()
            ->select(DB::raw('COUNT(*) as count_rows'))
            ->value('count_rows') ?? 0;

        return response()->json([
            'count_rows' => $rowCount,
            'success' => true,
        ], 200);
    }

    /**
     * Get the report data with pagination.
     *
     * @param int $limit
     * @param int $offset
     * @return JsonResponse
     */
    public function getReportData(int $limit, int $offset): JsonResponse
    {

        $records = $this->buildReportQuery();
        if ($this->getSelectColumns()) {
            $records =  $records->select($this->getSelectColumns());
        }
        if ($this->getOrderColumn()) {
            $records = $records->orderBy($this->getOrderColumn(), 'DESC');
        }
        //->select($this->getSelectColumns() ?? ['*'])
        //->orderBy($this->getOrderColumn(), 'DESC')
        $records =  $records->limit($limit)
            ->offset($offset)
            ->get();

        return response()->json([
            'data' => $this->transformData($records),
            'success' => true,
        ], 200);
    }

    /**
     * Apply filters to the query based on the given criteria.
     *
     * @param array $filters
     * @param Builder|EloquentBuilder $query
     * @return Builder|EloquentBuilder
     */
    public function applyFilters(array $filters, $query)
    {
        foreach ($filters as $input => $filter) {
            $query->when(request()->input($input), function ($query) use ($filter, $input) {
                is_callable($filter)
                    ? $filter($query, request()->input($input))
                    : $query->where($filter, request()->input($input));
            });
        }

        return $query;
    }

    /**
     * Transform the data before returning it in the response.
     *
     * @param $records
     * @return mixed
     */
    protected function transformData($records)
    {
        return $records->toArray();
    }


    /**
     * Format date
     *
     * @param string|null $date
     * @return string
     */
    protected function formatDate(?string $date): string
    {
        return $date ? Carbon::parse($date)->format('Y-m-d') : '';
    }
}
