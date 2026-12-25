<?php

namespace App\Services;

use App\Models\Organisation;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class UserPreferencesService
{
    /**
     * Get and update the user's page preferences for a specific page.
     */
    public static function getAndUpdatePagePreferences(string $page): array
    {
        $model = self::getModelForPage($page);
        $columns = $model->getPageColumns();
        $user = request()->user();

        // Get user's page preferences
        $userPreferences = $user->preferences['pages'][$page] ?? [];

        // Sync model columns
        $userPreferences['columns'] = self::syncModelColumns($columns, request()->input('columns', $userPreferences['columns'] ?? $columns));

        // Get default sort column and direction
        [$defaultSortColumn, $defaultSortDirection] = self::getDefaultSort($columns);

        // Get and validate sort direction
        $userPreferences['sortDirection'] = request()->input('sortDirection', $userPreferences['sortDirection'] ?? $defaultSortDirection);
        $userPreferences['sortDirection'] = in_array(strtolower($userPreferences['sortDirection']), ['asc', 'desc']) ? $userPreferences['sortDirection'] : 'asc';

        // Get and validate sort column
        $sortableColumns = array_filter($columns, function ($column) {
            return empty($column['unsortable']);
        });
        $columnKeys = array_column($sortableColumns, 'key');
        $userPreferences['sortColumn'] = request()->input('sortColumn', $userPreferences['sortColumn'] ?? $defaultSortColumn);
        $userPreferences['sortColumn'] = in_array($userPreferences['sortColumn'], $columnKeys) ? $userPreferences['sortColumn'] : $defaultSortColumn;

        // Get and validate number of items per page
        $defaultPerPage = 15;
        $userPreferences['perPage'] = request()->input('perPage', $userPreferences['perPage'] ?? $defaultPerPage);
        $userPreferences['perPage'] = is_numeric($userPreferences['perPage']) ? (int) $userPreferences['perPage'] : $defaultPerPage;

        // Update user preferences
        $preferences = $user->preferences ?? [];
        $preferences['pages'][$page] = $userPreferences;
        $user->preferences = $preferences;
        $user->save();

        // Return preferences and columns (with visibility)
        return [
            'columns' => $userPreferences['columns'],
            'sortDirection' => $userPreferences['sortDirection'],
            'sortColumn' => $userPreferences['sortColumn'],
            'perPage' => $userPreferences['perPage'],
        ];
    }

    /**
     * Get the model instance for a given page.
     */
    private static function getModelForPage(string $page): ?Model
    {
        switch ($page) {
            case 'users':
                return new User;
            case 'organisations':
                return new Organisation;
            default:
                return null;
        }
    }

    /**
     * Extract the default sort column and direction from columns definition.
     */
    private static function getDefaultSort(array $columns): array
    {
        $defaultSortColumn = 'id';
        $defaultSortDirection = 'asc';

        foreach ($columns as $column) {
            if (isset($column['default']) && $column['default'] == true) {
                $defaultSortColumn = $column['key'];
                $defaultSortDirection = $column['default'];
                break;
            }
        }

        return [$defaultSortColumn, $defaultSortDirection];
    }

    /**
     * Sync the columns from the model with the user's preferences, ensuring model columns are leading.
     * Columns the user already has keep their saved order. A column that is new in getPageColumns()
     * is inserted beside the neighbour it was added next to, instead of always being appended.
     */
    private static function syncModelColumns(array $modelColumns, $userColumns): array
    {
        $modelColumnsByKey = [];
        $modelColumnKeys = [];

        foreach ($modelColumns as $col) {
            if (!is_array($col) || !isset($col['key'])) {
                continue;
            }

            if (!isset($modelColumnsByKey[$col['key']])) {
                $modelColumnKeys[] = $col['key'];
            }

            $modelColumnsByKey[$col['key']] = $col;
        }

        $userColumnsByKey = [];
        $orderedKeys = [];

        if (is_array($userColumns)) {
            foreach ($userColumns as $col) {
                if (is_array($col) && isset($col['key']) && isset($modelColumnsByKey[$col['key']]) && !isset($userColumnsByKey[$col['key']])) {
                    $userColumnsByKey[$col['key']] = $col;
                    $orderedKeys[] = $col['key'];
                }
            }
        }

        foreach ($modelColumnKeys as $index => $key) {
            if (isset($userColumnsByKey[$key])) {
                continue;
            }

            $insertAt = self::indexForNewColumn($modelColumnKeys, $index, $orderedKeys);
            array_splice($orderedKeys, $insertAt, 0, [$key]);
        }

        $syncedColumns = [];

        foreach ($orderedKeys as $key) {
            if (isset($userColumnsByKey[$key])) {
                $syncedColumns[] = array_merge($modelColumnsByKey[$key], $userColumnsByKey[$key]);
            } else {
                $syncedColumns[] = $modelColumnsByKey[$key];
            }
        }

        return $syncedColumns;
    }

    /**
     * Index at which a column from getPageColumns() should be inserted into the saved order.
     * Place it directly after the closest preceding column the user already has, so a column
     * added between two existing columns lands between them. A column added at the front is
     * placed directly before the closest following saved column.
     */
    private static function indexForNewColumn(array $modelColumnKeys, int $modelIndex, array $orderedKeys): int
    {
        $positionByKey = array_flip($orderedKeys);

        for ($i = $modelIndex - 1; $i >= 0; $i--) {
            $neighbour = $modelColumnKeys[$i];

            if (isset($positionByKey[$neighbour])) {
                return $positionByKey[$neighbour] + 1;
            }
        }

        for ($i = $modelIndex + 1, $count = count($modelColumnKeys); $i < $count; $i++) {
            $neighbour = $modelColumnKeys[$i];

            if (isset($positionByKey[$neighbour])) {
                return $positionByKey[$neighbour];
            }
        }

        return count($orderedKeys);
    }
}
