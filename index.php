<?php
// index.php

require_once __DIR__ . '/config/config.php';

// Simple Router
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$script_name = $_SERVER['SCRIPT_NAME'];
$base_path = dirname($script_name);

// Get the route (remove base path from URI)
$route = str_replace($base_path, '', $request_uri);
if (empty($route) || $route === '/') {
    $route = '/dashboard';
}

// Check auth
if (!isLoggedIn() && $route !== '/login') {
    redirect('/login');
}

// Basic Routing mapping
switch ($route) {
    case '/login':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } else {
            $controller->showLoginForm();
        }
        break;

    case '/logout':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;

    case '/dashboard':
        require_once 'controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;
        
    // Modules will be mapped here
    case '/master_data':
        require_once 'controllers/MasterDataController.php';
        $controller = new MasterDataController();
        $controller->index();
        break;

    case '/master_data/store':
        require_once 'controllers/MasterDataController.php';
        $controller = new MasterDataController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->store();
        } else {
            redirect('/master_data');
        }
        break;

    case '/master_data/update':
        require_once 'controllers/MasterDataController.php';
        $controller = new MasterDataController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->update();
        } else {
            redirect('/master_data');
        }
        break;

    case '/master_data/delete':
        require_once 'controllers/MasterDataController.php';
        $controller = new MasterDataController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->delete();
        } else {
            redirect('/master_data');
        }
        break;

    case '/daily_readings':
        require_once 'controllers/DailyNozzleController.php';
        $controller = new DailyNozzleController();
        $controller->index();
        break;
        
    case '/daily_readings/fetch':
        require_once 'controllers/DailyNozzleController.php';
        $controller = new DailyNozzleController();
        $controller->fetchReadings();
        break;
        
    case '/daily_readings/get_previous':
        require_once 'controllers/DailyNozzleController.php';
        $controller = new DailyNozzleController();
        $controller->getPreviousReadings();
        break;

    case '/daily_readings/store':
        require_once 'controllers/DailyNozzleController.php';
        $controller = new DailyNozzleController();
        $controller->store();
        break;

    case '/customer_credit':
        require_once 'controllers/CustomerCreditController.php';
        $controller = new CustomerCreditController();
        $controller->index();
        break;

    case '/customer_credit/store':
        require_once 'controllers/CustomerCreditController.php';
        $controller = new CustomerCreditController();
        $controller->store();
        break;

    case '/account_ledger':
        require_once 'controllers/AccountLedgerController.php';
        $controller = new AccountLedgerController();
        $controller->index();
        break;
        
    case '/account_ledger/fetch':
        require_once 'controllers/AccountLedgerController.php';
        $controller = new AccountLedgerController();
        $controller->fetchLedger();
        break;

    case '/account_ledger/store':
        require_once 'controllers/AccountLedgerController.php';
        $controller = new AccountLedgerController();
        $controller->saveTransaction();
        break;

    case '/account_ledger/update':
        require_once 'controllers/AccountLedgerController.php';
        $controller = new AccountLedgerController();
        $controller->updateTransaction();
        break;

    case '/account_ledger/delete':
        require_once 'controllers/AccountLedgerController.php';
        $controller = new AccountLedgerController();
        $controller->deleteTransaction();
        break;

    case '/account_ledger/add_account':
        require_once 'controllers/AccountLedgerController.php';
        $controller = new AccountLedgerController();
        $controller->saveAccount();
        break;

    case '/cash_book':
        require_once 'controllers/CashBookController.php';
        $controller = new CashBookController();
        $controller->index();
        break;
        
    case '/cash_book/store':
        require_once 'controllers/CashBookController.php';
        $controller = new CashBookController();
        $controller->saveTransaction();
        break;

    case '/cash_book/fetch':
        require_once 'controllers/CashBookController.php';
        $controller = new CashBookController();
        $controller->fetchTransactions();
        break;

    case '/cash_book/update':
        require_once 'controllers/CashBookController.php';
        $controller = new CashBookController();
        $controller->updateTransaction();
        break;

    case '/cash_book/delete':
        require_once 'controllers/CashBookController.php';
        $controller = new CashBookController();
        $controller->deleteTransaction();
        break;

    case '/bank_ledger':
        require_once 'controllers/BankLedgerController.php';
        $controller = new BankLedgerController();
        $controller->index();
        break;

    case '/bank_ledger/store':
        require_once 'controllers/BankLedgerController.php';
        $controller = new BankLedgerController();
        $controller->store();
        break;

    case '/supply_orders':
        require_once 'controllers/SupplyOrderController.php';
        $controller = new SupplyOrderController();
        $controller->index();
        break;
        
    case '/supply_orders/fetch':
        require_once 'controllers/SupplyOrderController.php';
        $controller = new SupplyOrderController();
        $controller->fetchOrders();
        break;
        
    case '/supply_orders/store':
        require_once 'controllers/SupplyOrderController.php';
        $controller = new SupplyOrderController();
        $controller->store();
        break;
        
    case '/supply_orders/update':
        require_once 'controllers/SupplyOrderController.php';
        $controller = new SupplyOrderController();
        $controller->update();
        break;
        
    case '/supply_orders/delete':
        require_once 'controllers/SupplyOrderController.php';
        $controller = new SupplyOrderController();
        $controller->delete();
        break;
        
    case '/supply_orders/add_payment':
        require_once 'controllers/SupplyOrderController.php';
        $controller = new SupplyOrderController();
        $controller->addPayment();
        break;

    case '/reports':
        require_once 'controllers/ReportsController.php';
        $controller = new ReportsController();
        $controller->index();
        break;
        
    case '/reports/fetch':
        require_once 'controllers/ReportsController.php';
        $controller = new ReportsController();
        $controller->fetchReport();
        break;

    case '/settings':
        require_once 'controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->index();
        break;

    case '/settings/update_company':
        require_once 'controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->updateCompany();
        break;

    case '/settings/update_profile':
        require_once 'controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->updateProfile();
        break;

    case '/settings/change_password':
        require_once 'controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->changePassword();
        break;

    case '/settings/factory_reset':
        require_once 'controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->factoryReset();
        break;

    case '/settings/backup_sql':
        require_once 'controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->backupSql();
        break;

    default:
        http_response_code(404);
        echo "404 - Page Not Found";
        break;
}
?>
