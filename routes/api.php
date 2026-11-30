<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AccountingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CessSlabController;
use App\Http\Controllers\ComboController;
use App\Http\Controllers\DayClosingController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\GrnController;
use App\Http\Controllers\GuestIdentityFileController;
use App\Http\Controllers\DietaryTypeController;
use App\Http\Controllers\HousekeepingChecklistController;
use App\Http\Controllers\HousekeepingController;
use App\Http\Controllers\HospitalityReportController;
use App\Http\Controllers\HousekeepingRoomStockController;
use App\Http\Controllers\InventoryCategoryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\InventoryLocationController;
use App\Http\Controllers\InventoryReportController;
use App\Http\Controllers\InventoryTaxController;
use App\Http\Controllers\InventoryUomController;
use App\Http\Controllers\LaundryRequestController;
use App\Http\Controllers\MenuCategoryController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\MenuAvailabilityController;
use App\Http\Controllers\MenuPricingController;
use App\Http\Controllers\MenuSubCategoryController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\PortalNotificationController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProcurementRequisitionController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\QzSignController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\RestaurantMasterController;
use App\Http\Controllers\RoomCleaningReleaseController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomParController;
use App\Http\Controllers\RoomStatusBlockController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\StoreRequestController;
use App\Http\Controllers\TableCategoryController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\TableReservationController;
use App\Http\Controllers\AiosellIntegrationController;
use App\Http\Controllers\AiosellWebhookController;
use App\Http\Controllers\DoorloomIntegrationController;
use App\Http\Controllers\DoorloomWebhookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/doorloom/webhook', [DoorloomWebhookController::class, 'store']);
Route::post('/aiosell/webhook', [AiosellWebhookController::class, 'reservation']);
Route::post('/aiosell/messages', [AiosellWebhookController::class, 'message']);
// Signed, short-lived links issued in booking JSON (`guest_identity_urls`); <img> cannot send the bearer token.
Route::get('/guest-identity-files/{path}', [GuestIdentityFileController::class, 'show'])
    ->where('path', '.*')
    ->name('guest-identity.file');

Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('notifications', [PortalNotificationController::class, 'index']);
    Route::post('notifications/read-all', [PortalNotificationController::class, 'markAllRead']);
    Route::post('notifications/clear-read', [PortalNotificationController::class, 'clearRead']);
    Route::post('notifications/{notification}/read', [PortalNotificationController::class, 'markRead']);
    Route::post('notifications/{notification}/clear', [PortalNotificationController::class, 'clear']);

    // Room Types
    Route::post('room-types/{roomType}/restore', [RoomTypeController::class, 'restore'])->withTrashed();
    Route::post('rooms/{room}/restore', [RoomController::class, 'restore'])->withTrashed();
    Route::apiResource('room-types', RoomTypeController::class);

    // Rooms
    Route::apiResource('rooms', RoomController::class);
    Route::post('rooms/sync-inventory-locations', [RoomController::class, 'syncInventoryLocations']);
    Route::apiResource('room-status-blocks', RoomStatusBlockController::class);

    // Room Par configuration
    Route::get('room-par/templates', [RoomParController::class, 'index']);
    Route::post('room-par/templates', [RoomParController::class, 'store']);
    Route::get('room-par/templates/{template}', [RoomParController::class, 'show']);
    Route::put('room-par/templates/{template}', [RoomParController::class, 'update']);
    Route::post('room-par/fill', [RoomParController::class, 'fill']);
    Route::post('room-par/allocate', [RoomParController::class, 'allocate']);
    Route::post('room-par/assign', [RoomParController::class, 'assign']);
    Route::get('room-par/stock-summary', [RoomParController::class, 'stockSummary']);
    Route::get('room-par/rooms/{room}/context', [RoomParController::class, 'roomContext']);
    Route::post('room-par/rooms/{room}/assign', [RoomParController::class, 'assignRoom']);
    Route::post('room-par/rooms/{room}/ensure-location', [RoomParController::class, 'ensureRoomLocation']);
    Route::post('room-par/rooms/{room}/issue-to-par', [RoomParController::class, 'issueToPar']);

    // Users, Roles & Departments
    Route::apiResource('users', UserController::class);
    Route::get('dashboard/financial-summary', [AdminDashboardController::class, 'financialSummary']);
    Route::get('dashboard/admin-summary', [AdminDashboardController::class, 'adminSummary']);
    Route::get('accounting/trial-balance', [AccountingController::class, 'trialBalance']);
    Route::get('accounting/compliance/gstr1', [AccountingController::class, 'gstr1Summary']);
    Route::get('accounting/compliance/gstr1/export', [AccountingController::class, 'gstr1Export']);
    Route::get('accounting/compliance/kvat', [AccountingController::class, 'kvatSummary']);
    Route::get('accounting/compliance/kvat/export', [AccountingController::class, 'kvatExport']);
    Route::apiResource('roles', RoleController::class);
    Route::apiResource('departments', DepartmentController::class);
    Route::get('permissions', [RoleController::class, 'permissions']);

    // Bookings & Room Chart
    Route::get('housekeeping/checklist-master/meta', [HousekeepingChecklistController::class, 'meta']);
    Route::post('housekeeping/checklist-master/reorder', [HousekeepingChecklistController::class, 'reorder']);
    Route::apiResource('housekeeping/checklist-master', HousekeepingChecklistController::class)
        ->parameters(['checklist-master' => 'housekeepingChecklistItem']);

    Route::get('housekeeping', [HousekeepingController::class, 'index']);
    Route::get('housekeeping/dirty-rooms-board', [HousekeepingController::class, 'dirtyRoomsBoard']);
    Route::get('housekeeping/nav-counts', [HousekeepingController::class, 'navCounts']);
    Route::get('housekeeping/dashboard-summary', [HousekeepingController::class, 'dashboardSummary']);

    // Hospitality / rooms & housekeeping reports
    Route::get('reports/rooms-performance', [HospitalityReportController::class, 'roomsPerformance']);
    Route::get('reports/front-office-daily-flash', [HospitalityReportController::class, 'frontOfficeDailyFlash']);
    Route::get('reports/housekeeping-productivity', [HospitalityReportController::class, 'housekeepingProductivity']);
    Route::get('reports/cleaning-schedule-adherence', [HospitalityReportController::class, 'cleaningScheduleAdherence']);
    Route::get('reports/channel-source-mix', [HospitalityReportController::class, 'channelSourceMix']);
    Route::get('reports/unpaid-checkouts', [HospitalityReportController::class, 'unpaidCheckouts']);

    Route::get('housekeeping/rooms/{room}/cleaning-history', [HousekeepingController::class, 'roomCleaningHistory']);
    Route::get('housekeeping/rooms/{room}/cleaning-history/detail', [HousekeepingController::class, 'roomCleaningHistoryDetail']);
    Route::get('housekeeping/catalog', [HousekeepingController::class, 'catalog']);
    Route::get('housekeeping/room-stock', [HousekeepingRoomStockController::class, 'index']);
    Route::get('housekeeping/room-stock/rooms/{room}', [HousekeepingRoomStockController::class, 'roomContext']);
    Route::post('housekeeping/room-stock/refill', [HousekeepingRoomStockController::class, 'refill']);
    Route::post('housekeeping/room-stock/rooms/{room}/refill-item', [HousekeepingRoomStockController::class, 'refillItem']);
    Route::get('housekeeping/room-stock/refill-history', [HousekeepingRoomStockController::class, 'refillHistory']);
    Route::post('housekeeping/room-stock/request', [HousekeepingRoomStockController::class, 'requestRestock']);
    Route::get('housekeeping/room-stock/requests', [HousekeepingRoomStockController::class, 'requestHistory']);
    Route::get('housekeeping/rooms/{room}/checkout-inspection-context', [HousekeepingController::class, 'checkoutInspectionContext']);
    Route::post('housekeeping/blocks/{roomStatusBlock}/start-cleaning', [HousekeepingController::class, 'startCleaning']);
    Route::post('housekeeping/blocks/{roomStatusBlock}/assign-staff', [HousekeepingController::class, 'assignCleaningStaff']);
    Route::post('housekeeping/blocks/{roomStatusBlock}/job', [HousekeepingController::class, 'upsertJob']);
    Route::post('housekeeping/blocks/{roomStatusBlock}/finish', [HousekeepingController::class, 'finish']);
    Route::post('housekeeping/blocks/{roomStatusBlock}/checkout-inspection/clear', [HousekeepingController::class, 'checkoutInspectionClear']);
    Route::post('housekeeping/blocks/{roomStatusBlock}/checkout-inspection/validate', [HousekeepingController::class, 'checkoutInspectionValidate']);
    Route::post('housekeeping/blocks/{roomStatusBlock}/checkout-inspection/apply', [HousekeepingController::class, 'checkoutInspectionApply']);
    Route::post('housekeeping/blocks/{roomStatusBlock}/mark-inspected', [HousekeepingController::class, 'markInspected']);
    Route::post('housekeeping/blocks/{roomStatusBlock}/mark-cleaned', [HousekeepingController::class, 'markCleaned']);
    Route::get('housekeeping/daily-cleaning', [HousekeepingController::class, 'dailyCleaningIndex']);
    Route::post('housekeeping/daily-cleaning/status', [HousekeepingController::class, 'dailyCleaningUpdateStatus']);
    Route::post('housekeeping/daily-cleaning/consumption', [HousekeepingController::class, 'dailyCleaningRecordConsumption']);
    Route::get('housekeeping/daily-cleaning/history', [HousekeepingController::class, 'dailyCleaningHistory']);
    Route::get('housekeeping/daily-cleaning/history-board', [HousekeepingController::class, 'dailyCleaningHistoryBoard']);

    Route::get('housekeeping/cleaning-availability/metrics', [RoomCleaningReleaseController::class, 'metrics']);
    Route::get('housekeeping/rooms/{room}/cleaning-release-context', [RoomCleaningReleaseController::class, 'roomContext']);
    Route::post('housekeeping/cleaning-releases', [RoomCleaningReleaseController::class, 'store']);
    Route::post('housekeeping/cleaning-releases/{roomCleaningRelease}/extend', [RoomCleaningReleaseController::class, 'extend']);
    Route::post('housekeeping/cleaning-releases/{roomCleaningRelease}/reschedule', [RoomCleaningReleaseController::class, 'reschedule']);
    Route::post('housekeeping/cleaning-releases/{roomCleaningRelease}/cancel', [RoomCleaningReleaseController::class, 'cancel']);
    Route::post('housekeeping/cleaning-releases/{roomCleaningRelease}/mark-inspected', [RoomCleaningReleaseController::class, 'markInspected']);
    Route::get('housekeeping/cleaning-releases/{roomCleaningRelease}/audits', [RoomCleaningReleaseController::class, 'audits']);

    Route::get('housekeeping/laundry/prefill', [LaundryRequestController::class, 'prefill']);
    Route::get('housekeeping/laundry/checked-in-rooms', [LaundryRequestController::class, 'checkedInRooms']);
    Route::get('housekeeping/laundry', [LaundryRequestController::class, 'index']);
    Route::post('housekeeping/laundry', [LaundryRequestController::class, 'store']);
    Route::get('housekeeping/laundry/{laundryRequest}', [LaundryRequestController::class, 'show']);
    Route::patch('housekeeping/laundry/{laundryRequest}', [LaundryRequestController::class, 'update']);
    Route::post('housekeeping/laundry/{laundryRequest}/pickup', [LaundryRequestController::class, 'pickup']);
    Route::post('housekeeping/laundry/{laundryRequest}/lines', [LaundryRequestController::class, 'syncLines']);
    Route::post('housekeeping/laundry/{laundryRequest}/status', [LaundryRequestController::class, 'updateStatus']);
    Route::post('housekeeping/laundry/{laundryRequest}/post-to-room', [LaundryRequestController::class, 'postToRoom']);

    Route::get('bookings/guest-search', [BookingController::class, 'guestSearch']);
    Route::get('bookings/chart', [BookingController::class, 'chart']);
    Route::get('bookings/summary', [BookingController::class, 'summary']);
    Route::post('bookings/{booking}/request-inspection', [BookingController::class, 'requestInspection']);
    Route::post('bookings/{booking}/early-checkin', [BookingController::class, 'earlyCheckin']);
    Route::post('bookings/{booking}/late-checkout', [BookingController::class, 'lateCheckout']);
    Route::post('bookings/{booking}/extend', [BookingController::class, 'extendReservation']);
    Route::post('bookings/{booking}/preview-extend', [BookingController::class, 'previewExtend']);
    Route::post('bookings/{booking}/preview-early-checkout', [BookingController::class, 'previewEarlyCheckout']);
    Route::post('bookings/{booking}/early-checkout', [BookingController::class, 'applyEarlyCheckout']);
    Route::post('bookings/{booking}/preview-change-check-in', [BookingController::class, 'previewChangeCheckIn']);
    Route::post('bookings/{booking}/change-check-in', [BookingController::class, 'changeCheckIn']);
    Route::post('bookings/{booking}/preview-checkout', [BookingController::class, 'previewCheckout']);
    Route::post('bookings/{booking}/preview-cancellation', [BookingController::class, 'previewCancellation']);
    Route::post('bookings/{booking}/cancel', [BookingController::class, 'cancelReservation']);
    Route::post('bookings/{booking}/extend-hours', [BookingController::class, 'extendHourlyReservation']);
    Route::post('bookings/{booking}/preview-extend-hours', [BookingController::class, 'previewHourlyExtension']);
    Route::get('bookings/{booking}/voucher', [BookingController::class, 'reservationVoucher']);
    Route::get('bookings/{booking}/billing', [BookingController::class, 'reservationBilling']);
    Route::get('bookings/{booking}/folio-postings', [BookingController::class, 'folioPostings']);
    Route::get('bookings/{booking}/payments', [BookingController::class, 'listPayments']);
    Route::post('bookings/{booking}/payments', [BookingController::class, 'storePayment']);
    Route::post('bookings/{booking}/payments/{payment}/void', [BookingController::class, 'voidPayment']);
    Route::get('bookings/{booking}/inspection-charges', [BookingController::class, 'inspectionCharges']);
    Route::get('bookings/{booking}/folio-orders/{order}', [BookingController::class, 'folioOrderDetail'])->whereNumber('order');
    Route::post('bookings/{booking}/split-stay', [BookingController::class, 'splitStay']);
    Route::get('bookings/{booking}/room-transfers', [BookingController::class, 'listRoomTransfers']);
    Route::post('bookings/{booking}/preview-room-transfer', [BookingController::class, 'previewRoomTransfer']);
    Route::post('bookings/{booking}/room-transfer', [BookingController::class, 'roomTransfer']);
    Route::get('bookings/available-rooms', [BookingController::class, 'getAvailableRooms']);
    Route::post('booking-groups', [BookingController::class, 'storeGroup']);
    Route::apiResource('bookings', BookingController::class);

    // F&B Module (Restaurant Master)
    Route::apiResource('restaurant-masters', RestaurantMasterController::class);
    Route::post('restaurant-masters/{restaurantMaster}/logo', [RestaurantMasterController::class, 'uploadLogo']);

    // QZ Tray signing (for silent receipt printing)
    Route::prefix('qz')->group(function () {
        Route::get('sign', [QzSignController::class, 'sign']);
        Route::get('certificate', [QzSignController::class, 'certificate']);
    });

    // Settings (receipt defaults + company profile for procurement / accounts / reports)
    Route::get('settings/receipt', [SettingController::class, 'receiptDefaults']);
    Route::get('settings/company-profile', [SettingController::class, 'companyProfile']);
    Route::match(['put', 'post'], 'settings/receipt', [SettingController::class, 'updateReceiptDefaults']);
    Route::get('settings/global', [SettingController::class, 'globalConfig']);
    Route::put('settings/global', [SettingController::class, 'updateGlobalConfig']);
    Route::get('settings/invoice-profile', [SettingController::class, 'invoiceProfile']);
    Route::put('settings/invoice-profile', [SettingController::class, 'updateInvoiceProfile']);
    Route::get('settings/invoice-bank', [SettingController::class, 'invoiceBank']);
    Route::put('settings/invoice-bank', [SettingController::class, 'updateInvoiceBank']);
    Route::get('settings/inventory-costing', [SettingController::class, 'inventoryCosting']);
    Route::put('settings/inventory-costing', [SettingController::class, 'updateInventoryCosting']);
    Route::get('settings/bom-deduction', [SettingController::class, 'bomDeduction']);
    Route::put('settings/bom-deduction', [SettingController::class, 'updateBomDeduction']);

    Route::get('doorloom/status', [DoorloomIntegrationController::class, 'status']);
    Route::get('doorloom', [DoorloomIntegrationController::class, 'show']);
    Route::put('doorloom', [DoorloomIntegrationController::class, 'update']);
    Route::post('doorloom/listings', [DoorloomIntegrationController::class, 'pushListings']);
    Route::post('doorloom/catch-up', [DoorloomIntegrationController::class, 'catchUp']);
    Route::post('doorloom/sync', [DoorloomIntegrationController::class, 'fullSync']);
    Route::get('doorloom/calendar', [DoorloomIntegrationController::class, 'calendar']);

    Route::get('aiosell/status', [AiosellIntegrationController::class, 'status']);
    Route::get('aiosell', [AiosellIntegrationController::class, 'show']);
    Route::put('aiosell', [AiosellIntegrationController::class, 'update']);
    Route::post('aiosell/mapping', [AiosellIntegrationController::class, 'loadMapping']);
    Route::post('aiosell/push', [AiosellIntegrationController::class, 'pushNow']);
    Route::post('aiosell/catch-up', [AiosellIntegrationController::class, 'catchUp']);
    Route::post('aiosell/restrictions', [AiosellIntegrationController::class, 'restrictions']);
    Route::post('aiosell/multiplier', [AiosellIntegrationController::class, 'multiplier']);
    Route::get('aiosell/bookings/{booking}/messages', [AiosellIntegrationController::class, 'messages']);
    Route::post('aiosell/bookings/{booking}/messages', [AiosellIntegrationController::class, 'reply']);
    Route::post('aiosell/bookings/{booking}/no-show', [AiosellIntegrationController::class, 'noShow']);

    // F&B Module (Table Master)
    Route::apiResource('table-categories', TableCategoryController::class);
    Route::apiResource('tables', TableController::class);
    Route::post('table-reservations/{tableReservation}/check-in', [TableReservationController::class, 'checkIn']);
    Route::post('table-reservations/{tableReservation}/complete', [TableReservationController::class, 'complete']);
    Route::post('table-reservations/{tableReservation}/cancel', [TableReservationController::class, 'cancel']);
    Route::apiResource('table-reservations', TableReservationController::class);

    // POS Module
    Route::prefix('pos')->group(function () {
        Route::get('restaurants', [PosController::class, 'restaurants']);
        Route::get('receipt-config/{restaurant}', [PosController::class, 'receiptConfig']);
        Route::get('waiters', [PosController::class, 'waiters']);
        Route::get('tables', [PosController::class, 'tables']);
        Route::get('rooms', [PosController::class, 'rooms']);
        Route::get('active-orders', [PosController::class, 'activeOrders']);
        Route::get('menu', [PosController::class, 'menu']);
        Route::get('menu-visibility', [PosController::class, 'menuVisibility']);
        Route::post('orders', [PosController::class, 'openOrder']);
        Route::get('orders/history', [PosController::class, 'orderHistory']);
        Route::get('orders/{order}', [PosController::class, 'getOrder']);
        Route::patch('orders/{order}', [PosController::class, 'updateOrder']);
        Route::post('orders/{order}/transfer-table', [PosController::class, 'transferTable']);
        Route::post('orders/{order}/merge', [PosController::class, 'merge']);
        Route::put('orders/{order}/items', [PosController::class, 'syncItems']);
        Route::post('orders/{order}/items/void', [PosController::class, 'voidItems']);
        Route::post('orders/{order}/kot', [PosController::class, 'sendKot']);
        Route::post('orders/{order}/kot-hold-items', [PosController::class, 'setKotHoldItems']);
        Route::post('orders/{order}/kot-fire-items', [PosController::class, 'fireKotItems']);
        Route::post('orders/{order}/open-bill', [PosController::class, 'openBill']);
        Route::post('orders/{order}/reopen', [PosController::class, 'reopen']);
        Route::post('orders/{order}/settle', [PosController::class, 'settle']);
        Route::post('orders/{order}/void', [PosController::class, 'void']);
        Route::post('orders/{order}/refund', [PosController::class, 'refund']);
        Route::post('orders/{order}/amend-payments', [PosController::class, 'amendPayments']);
        Route::get('reports/sales', [PosController::class, 'salesReport']);
        Route::get('reports/dashboard-summary', [PosController::class, 'salesDashboardSummary']);
        Route::get('reports/mini-dash', [PosController::class, 'miniDash']);
        Route::get('reports/sales/export', [PosController::class, 'salesReportExport']);
        Route::get('reports/sales/orders', [PosController::class, 'salesReportOrders']);
        Route::get('reports/liquor-sales', [PosController::class, 'liquorSalesReport']);
        Route::get('reports/liquor-sales/export', [PosController::class, 'liquorSalesExport']);
        Route::get('reports/food-sales', [PosController::class, 'foodSalesReport']);
        Route::get('reports/food-sales/export', [PosController::class, 'foodSalesExport']);
        Route::get('reports/pax-by-outlet', [PosController::class, 'paxByOutletReport']);
        Route::get('reports/pax-by-outlet/export', [PosController::class, 'paxByOutletExport']);
        Route::get('reports/order-type-mix/export', [PosController::class, 'orderTypeMixExport']);
        Route::get('reports/order-type-mix', [PosController::class, 'orderTypeMixReport']);
        Route::get('reports/menu-performance/export', [PosController::class, 'menuPerformanceExport']);
        Route::get('reports/menu-performance', [PosController::class, 'menuPerformanceReport']);
        Route::get('reports/tax-gst-summary/export', [PosController::class, 'taxGstSummaryExport']);
        Route::get('reports/tax-gst-summary', [PosController::class, 'taxGstSummaryReport']);
        Route::get('reports/kgst-bar-tot', [PosController::class, 'kgstBarTotReport']);
        Route::get('reports/refunds-adjustments/export', [PosController::class, 'refundsAdjustmentsExport']);
        Route::get('reports/refunds-adjustments', [PosController::class, 'refundsAdjustmentsReport']);
        Route::get('reports/voids-discounts/export', [PosController::class, 'voidsDiscountsExport']);
        Route::get('reports/voids-discounts', [PosController::class, 'voidsDiscountsReport']);
        Route::get('reports/b2b-sales/export', [PosController::class, 'b2bSalesReportExport']);

        // Day Closing
        Route::get('day-closing/preview', [DayClosingController::class, 'preview']);
        Route::post('day-closing', [DayClosingController::class, 'close']);
        Route::post('day-closing/unlock', [DayClosingController::class, 'unlock']);
        Route::get('day-closings', [DayClosingController::class, 'index']);
        Route::get('day-closings/export', [DayClosingController::class, 'export']);
    });

    // Kitchen Display
    Route::get('kitchen/display', [PosController::class, 'kitchenDisplay']);

    Route::prefix('pos')->group(function () {
        Route::patch('orders/{order}/kitchen-status', [PosController::class, 'updateKitchenStatus']);
        Route::post('orders/{order}/start-kot-prep', [PosController::class, 'startKotPrep']);
        Route::post('orders/{order}/mark-batch-ready', [PosController::class, 'markBatchReady']);
        Route::post('orders/{order}/mark-order-item-ready', [PosController::class, 'markOrderItemReady']);
        Route::post('orders/{order}/mark-order-item-served', [PosController::class, 'markOrderItemServed']);
        Route::post('orders/{order}/mark-batch-delivered', [PosController::class, 'markBatchDelivered']);
        Route::post('orders/{order}/force-clear-kds', [PosController::class, 'forceClearKds']);
    });

    // F&B Module (Menu Configuration)
    Route::apiResource('menu-categories', MenuCategoryController::class);
    Route::apiResource('menu-sub-categories', MenuSubCategoryController::class);
    Route::apiResource('menu-items', MenuItemController::class);
    Route::get('menu-pricing', [MenuPricingController::class, 'index']);
    Route::put('menu-pricing/{menuItem}', [MenuPricingController::class, 'update']);
    Route::get('menu-availability', [MenuAvailabilityController::class, 'index']);
    Route::patch('menu-availability', [MenuAvailabilityController::class, 'update']);
    Route::apiResource('menu-dietary-types', DietaryTypeController::class);
    Route::apiResource('menu-combos', ComboController::class);

    // BOM / Recipe Module
    Route::get('recipes', [RecipeController::class, 'index']);
    Route::get('recipes/production', [RecipeController::class, 'productionList']);
    Route::get('recipes/inventory-item/{inventoryItemId}', [RecipeController::class, 'showInventoryRecipe']);
    Route::put('recipes/menu-item/{menuItemId}', [RecipeController::class, 'upsert']);
    Route::put('recipes/inventory-item/{inventoryItemId}', [RecipeController::class, 'upsertInventoryRecipe']);
    Route::post('recipes/preview-cost', [RecipeController::class, 'previewCost']);
    Route::post('recipes/{recipe}/produce', [RecipeController::class, 'produce']);
    Route::get('production-logs', [RecipeController::class, 'productionLogs']);
    Route::get('production-logs/{log}/details', [RecipeController::class, 'productionLogDetails']);

    // Inventory Module
    Route::prefix('inventory')->group(function () {
        Route::get('stats', [InventoryController::class, 'stats']);
        Route::post('issue', [InventoryController::class, 'issue']);

        // Inventory Reports
        Route::get('reports/summary', [InventoryReportController::class, 'dashboardSummary']);
        Route::get('reports/status', [InventoryReportController::class, 'stockStatus']);
        Route::get('reports/reorder', [InventoryReportController::class, 'reorderReport']);
        Route::get('reports/overstock', [InventoryReportController::class, 'overstockReport']);
        Route::get('reports/slow-moving', [InventoryReportController::class, 'slowMovingReport']);
        Route::get('reports/ledger', [InventoryReportController::class, 'stockLedger']);
        Route::get('reports/consumption', [InventoryReportController::class, 'consumption']);
        Route::get('reports/adjustments', [InventoryReportController::class, 'adjustments']);
        Route::get('reports/recovery', [InventoryReportController::class, 'recovery']);
        Route::get('reports/purchase-history', [InventoryReportController::class, 'purchaseHistory']);
        Route::get('reports/excise-bar', [InventoryReportController::class, 'exciseBar']);
        Route::get('reports/excise-bar/export', [InventoryReportController::class, 'exciseBarExport']);
        Route::get('reports/excise-bar/category-order', [InventoryReportController::class, 'exciseCategoryOrder']);
        Route::put('reports/excise-bar/category-order', [InventoryReportController::class, 'updateExciseCategoryOrder']);
        Route::apiResource('items', InventoryController::class);
        Route::apiResource('categories', InventoryCategoryController::class);
        Route::apiResource('uoms', InventoryUomController::class);
        Route::apiResource('taxes', InventoryTaxController::class);
        Route::apiResource('vendors', VendorController::class);
        Route::apiResource('locations', InventoryLocationController::class);
        Route::apiResource('store-requests', StoreRequestController::class);
        Route::post('adjust-stock', [InventoryController::class, 'adjustStock']);
        Route::post('recovery-breakdown', [InventoryController::class, 'recoveryBreakdown']);
        Route::post('store-requests/{storeRequest}/approve', [StoreRequestController::class, 'approve']);
        Route::post('store-requests/{storeRequest}/issue', [StoreRequestController::class, 'issue']);
        Route::post('store-requests/{storeRequest}/accept', [StoreRequestController::class, 'accept']);
        Route::post('store-requests/{storeRequest}/recall-issue', [StoreRequestController::class, 'recallIssue']);
        Route::post('store-requests/{storeRequest}/reject', [StoreRequestController::class, 'reject']);
        Route::post('store-requests/{storeRequest}/cancel', [StoreRequestController::class, 'cancel']);

        Route::apiResource('cess-slabs', CessSlabController::class)->except(['show']);
        Route::apiResource('purchase-orders', PurchaseOrderController::class);
        Route::post('purchase-orders/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receive']);
        Route::post('purchase-orders/{purchaseOrder}/send', [PurchaseOrderController::class, 'send']);
        Route::post('purchase-orders/{purchaseOrder}/cancel', [PurchaseOrderController::class, 'cancel']);
        Route::post('purchase-orders/{purchaseOrder}/pay', [PurchaseOrderController::class, 'pay']);

        Route::get('purchase-orders/{purchaseOrder}/grn-remaining', [GrnController::class, 'poRemaining']);
        Route::get('grns/meta', [GrnController::class, 'meta']);
        Route::apiResource('grns', GrnController::class)->except(['destroy']);
        Route::post('grns/{grn}/submit', [GrnController::class, 'submit']);
        Route::post('grns/{grn}/inspect', [GrnController::class, 'inspect']);
        Route::post('grns/{grn}/approve', [GrnController::class, 'approve']);
        Route::post('grns/{grn}/cancel', [GrnController::class, 'cancel']);
        Route::post('grns/{grn}/attachments', [GrnController::class, 'storeAttachment']);

        Route::apiResource('procurement-requisitions', ProcurementRequisitionController::class);
        Route::post('procurement-requisitions/{procurement_requisition}/request-quotes', [ProcurementRequisitionController::class, 'requestQuotes']);
        Route::post('procurement-requisitions/{procurement_requisition}/start-comparison', [ProcurementRequisitionController::class, 'startComparison']);
        Route::get('procurement-requisitions/{procurement_requisition}/quote-slips', [ProcurementRequisitionController::class, 'quoteSlips']);
        Route::post('procurement-requisitions/{procurement_requisition}/generate-purchase-orders', [ProcurementRequisitionController::class, 'generatePurchaseOrders']);
        Route::delete('procurement-requisition-items/{procurement_requisition_item}/vendors/{vendor}', [ProcurementRequisitionController::class, 'removeVendor']);
        Route::patch('procurement-requisition-items/{procurement_requisition_item}/price', [ProcurementRequisitionController::class, 'updateItemPrice']);
    });

    Route::apiResource('payment-methods', PaymentMethodController::class);

    Route::prefix('inventory')->group(function () {
        Route::get('movements', [StockMovementController::class, 'index']);
    });
});
