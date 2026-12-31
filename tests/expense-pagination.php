<?php

// Run with php tests/expense-pagination.php (requires pdo_sqlite).
use App\Http\Controllers\ExpenseController;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
config(['database.default' => 'pagination_test', 'database.connections.pagination_test' => [
    'driver' => 'sqlite', 'database' => ':memory:',
]]);

DB::statement('CREATE TABLE expenses (id INTEGER PRIMARY KEY, user_id INTEGER, expense_date TEXT, item TEXT, category TEXT, notes TEXT, price NUMERIC)');
$user = new User;
$user->id = 1;
auth()->setUser($user);

for ($i = 1; $i <= 25; $i++) {
    DB::table('expenses')->insert([
        'user_id' => 1, 'expense_date' => sprintf('2026-01-%02d', $i),
        'item' => 'Lunch', 'category' => $i <= 18 ? 'Food' : 'Other',
        'notes' => $i <= 15 ? 'Office' : '', 'price' => $i + 0.25,
    ]);
}
DB::table('expenses')->insert(['user_id' => 2, 'price' => 999, 'notes' => 'Office']);

foreach ([
    [[], 25, 331.25],
    [['category' => 'Food'], 18, 175.50],
    [['search' => 'Office'], 15, 123.75],
    [['from' => '2026-01-03', 'to' => '2026-01-14'], 12, 105.00],
    [['search' => 'Office', 'category' => 'Food', 'from' => '2026-01-03', 'to' => '2026-01-14'], 12, 105.00],
    [['search' => 'Missing'], 0, 0.00],
] as [$filters, $count, $total]) {
    $url = '/expenses?'.http_build_query($filters);
    for ($page = 1; $page <= max(1, ceil($count / 10)); $page++) {
        $request = Request::create($url);
        $app->instance('request', $request);
        $data = (new ExpenseController)->index($request)->getData();
        $rows = $data['expenses'];
        if ($rows->currentPage() !== $page || $rows->total() !== $count ||
            $rows->count() !== min(10, $count - 10 * ($page - 1)) ||
            (float) $data['filteredTotal'] !== $total) {
            throw new RuntimeException("Unexpected results for $url, total ".$data['filteredTotal']);
        }
        $url = $rows->nextPageUrl();
    }
}
echo "Pagination checks passed.\n";
