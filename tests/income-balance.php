<?php

// php tests/income-balance.php
use App\Http\Controllers\BalanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeController;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
config(['database.default' => 'ledger_test', 'database.connections.ledger_test' => [
    'driver' => 'sqlite', 'database' => ':memory:',
], 'session.driver' => 'array', 'cache.default' => 'array']);
foreach (['users', 'expenses', 'incomes'] as $table) {
    (require glob(__DIR__."/../database/migrations/*_create_{$table}_table.php")[0])->up();
}
function checkLedger($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
}
$app->setLocale('mr');
view()->share('errors', new Illuminate\Support\ViewErrorBag);
foreach ([1, 2] as $id) {
    $user = User::create(['name'=>'Test', 'email'=>"$id@test.local", 'password'=>'test']);
    auth()->setUser($user);
    $incomes = new IncomeController;
    $payload = ['income_date'=>'2026-12-31', 'source'=>'विक्री', 'amount'=>'७००००', 'category'=>"दुकान$id", 'notes'=>'आजची कमाई'];
    $incomes->store(Request::create('/incomes', 'POST', $payload));
}
$entry = $user->incomes()->firstOrFail();
checkLedger($entry->source === 'विक्री' && $entry->notes === 'आजची कमाई', 'Unicode');
try {
    $incomes->destroy(User::find(1)->incomes()->firstOrFail());
    throw new RuntimeException('Cross-account deletion');
} catch (HttpException $e) {
    checkLedger($e->getStatusCode() === 403, 'Authorization');
}
$expenses = new ExpenseController;
$expenses->store(Request::create('/expenses', 'POST', [
    'expense_date'=>'2027-01-01', 'item'=>'वीज', 'price'=>'८००',
]));
$request = Request::create('/balance?from=2027-01-01');
$request->setUserResolver(fn () => $user);
$app->instance('request', $request);
$balance = new BalanceController;
$page = $balance->index($request);
checkLedger($page->opening == 7000000 && $page->closing == 6920000 && $page->rows->first()->running == 6920000, 'Carry forward');
checkLedger(str_contains($page->render(), '69,200.00'), 'Balance page');
foreach (['en', 'mr'] as $locale) {
    $app->setLocale($locale);
    foreach (['' => '69,200.00', '?from=2027-01-01' => '69,200.00', '?to=2026-12-31' => '70,000.00'] as $query => $expected) {
        $filter = Request::create('/balance'.$query);
        $filter->setUserResolver(fn () => $user);
        $app->instance('request', $filter);
        $html = $balance->index($filter)->render();
        checkLedger(str_contains($html, __('Opening balance')) === $filter->filled('from'), 'Opening visibility');
        checkLedger(str_contains($html, __('Track your income, expenses and remaining balance.')), 'Subtitle');
        $summary = substr(explode(__('Filtered balance:'), $html)[1] ?? '', 0, 140);
        checkLedger(str_contains($summary, $expected), "Filtered balance $locale $query $summary");
    }
}
$app->instance('request', $request);
checkLedger(!str_contains($incomes->create()->render(), 'दुकान1'), 'Private categories');
foreach ([$incomes->edit($entry), $incomes->index(Request::create('/incomes')), $expenses->create(), (new DashboardController)->index()] as $view) {
    checkLedger(str_contains($view->render(), 'उत्पन्न'), 'Marathi navigation');
}
foreach ([$incomes, $expenses, $balance] as $controller) {
    foreach (['csv', 'xlsx'] as $format) {
        $export = Request::create('/?export='.$format.($controller === $balance ? '&from=2027-01-01' : ''));
        $export->setUserResolver(fn () => $user);
        $response = $controller->index($export);
        ob_start();
        $response->sendContent();
        $data = ob_get_clean();
        if ($format === 'xlsx') {
            $path = tempnam(sys_get_temp_dir(), 'test');
            file_put_contents($path, $data);
            $zip = new ZipArchive;
            checkLedger($zip->open($path) === true, 'Excel archive');
            for ($i = 0; $i < $zip->numFiles; $i++) {
                checkLedger((new DOMDocument)->loadXML($zip->getFromIndex($i)), 'Workbook XML');
            }
            $data = $zip->getFromName('xl/worksheets/sheet1.xml');
            $zip->close();
            unlink($path);
        } else {
            checkLedger(str_starts_with($data, "\xEF\xBB\xBF"), 'CSV Unicode marker');
        }
        checkLedger(!str_contains($data, 'दुकान1'), 'Private export');
        checkLedger(str_contains($data, $controller === $incomes ? 'विक्री' : 'वीज'), 'Exported description');
        if ($controller === $balance) {
            checkLedger(str_contains($data, '69200') && !str_contains($data, 'विक्री'), 'Filtered running balance');
        }
    }
}
$payload['amount'] = '१०००.२५';
$incomes->update(Request::create('/incomes', 'PUT', $payload), $entry);
checkLedger($balance->index($request)->closing == 20025, 'Updated amount');
$incomes->destroy($entry);
checkLedger($balance->index($request)->closing == -80000, 'Negative balance');
for ($i = 0; $i < 12; $i++) {
    $user->expenses()->create(['expense_date'=>'2027-01-02', 'item'=>'=sample', 'category'=>'Office', 'price'=>1]);
}
ob_start();
$expenses->index(Request::create('/expenses?category=Office&page=2&export=csv'))->sendContent();
$csv = ob_get_clean();
checkLedger(substr_count($csv, "'=sample") === 12 && !str_contains($csv, 'वीज'), 'All filtered pages and safe text');
echo "Income and balance checks passed.\n";
