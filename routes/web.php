<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\HomeController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/flights/search', [HomeController::class, 'search'])->name('flights.search');
Route::post('/flights/quick-book', [HomeController::class, 'quickBook'])->name('flights.quickBook');
Route::get('/booking/confirmation/{pnr}', [HomeController::class, 'bookingConfirmation'])->name('flights.bookingConfirmation');
Route::get('/checkin/lookup', [HomeController::class, 'checkinLookup'])->name('flights.checkinLookup');
Route::post('/checkin/process', [HomeController::class, 'checkinProcess'])->name('flights.checkinProcess');
Route::get('/status/lookup', [HomeController::class, 'flightStatusLookup'])->name('flights.statusLookup');
Route::get('/manage/lookup', [HomeController::class, 'manageLookup'])->name('flights.manageLookup');
Route::post('/manage/cancel', [HomeController::class, 'manageCancel'])->name('flights.manageCancel');
Route::get('/api/coupons', [HomeController::class, 'getCoupons'])->name('flights.coupons');
Route::get('/api/flight-seats/{id}', [HomeController::class, 'getFlightSeats'])->name('flights.seats');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login_process', [AuthController::class, 'loginProcess'])->name('login.process');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register_process', [AuthController::class, 'registerProcess'])->name('register.process');
Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetCode'])->name('password.email');
Route::get('/reset-password', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {

    // Customer Specific Routes
    Route::get('/user-dashboard', [UserController::class, 'index'])->name('User.dashboard');
    Route::get('/user-dashboard-alias', [UserController::class, 'index'])->name('user.dashboard');
    
    Route::get('/book-flight', [UserController::class, 'book'])->name('User.book');
    Route::get('/book-flight-alias', [UserController::class, 'book'])->name('user.book');
    Route::get('/book-flight-alias2', [UserController::class, 'book'])->name('user.bookFlight');
    Route::get('/user/book-flight', [UserController::class, 'book']);

    Route::get('/history', [UserController::class, 'history'])->name('User.history');
    Route::get('/history-alias', [UserController::class, 'history'])->name('user.history');
    Route::get('/user/booking-history', [UserController::class, 'history']);

    Route::get('/modifications', [UserController::class, 'modifications'])->name('User.modifications');
    Route::get('/modifications-alias', [UserController::class, 'modifications'])->name('user.modifications');
    Route::get('/user/modifications', [UserController::class, 'modifications']);

    Route::get('/profile', [UserController::class, 'profile'])->name('User.profile');
    Route::get('/profile-alias', [UserController::class, 'profile'])->name('user.profile');
    Route::get('/user/profile', [UserController::class, 'profile']);
    Route::post('/profile/update', [UserController::class, 'updateProfile'])->name('user.updateProfile');
    Route::post('/profile/change-password', [UserController::class, 'changePassword'])->name('user.changePassword');

    Route::get('/user/flights/search', [UserController::class, 'searchFlights'])->name('user.searchFlights');
    Route::get('/booking-details/{id}', [UserController::class, 'bookingDetails'])->name('user.booking.details');
    Route::get('/booking/passenger-info/{id}', [UserController::class, 'passengerInfo'])->name('user.passengerInfo');
    Route::post('/booking/passenger-details/{id}', [UserController::class, 'showPassengerForm'])->name('user.passengerForm');
    Route::post('/booking/process/{id}', [UserController::class, 'processBooking'])->name('user.processBooking');
    Route::get('/booking/seats/{id}', [UserController::class, 'seatSelection'])->name('booking.seats');
    Route::get('/booking/seats/{id}/{modify?}', [UserController::class, 'seatSelection'])->name('user.seatSelection');
    
    // Connecting Flight Routes
    Route::get('/booking/connecting-seats/{leg1_id}/{leg2_id}', [UserController::class, 'connectingSeatSelection'])->name('booking.connectingSeats');
    Route::post('/booking/connecting-passenger-details/{leg1_id}/{leg2_id}', [UserController::class, 'showConnectingPassengerForm'])->name('user.connectingPassengerForm');
    Route::post('/booking/process-connecting/{leg1_id}/{leg2_id}', [UserController::class, 'processConnectingBooking'])->name('user.processConnectingBooking');

    Route::get('/booking/ticket/{id}', [UserController::class, 'viewTicket'])->name('user.viewTicket');
    Route::post('/modify/name/{id}', [UserController::class, 'updatePassengerName'])->name('user.updateName');
    Route::post('/booking/process-swap/{id}', [UserController::class, 'processSeatSwap'])->name('user.processSwap');
    Route::post('/apply-coupon', [UserController::class, 'applyCoupon'])->name('user.applyCoupon');
    Route::get('/remove-coupon', [UserController::class, 'removeCoupon'])->name('user.removeCoupon');
    Route::post('/booking/cancel/{id}', [UserController::class, 'cancelBooking'])->name('user.cancelBooking');

    // Customer Notifications & Check-in Routes
    Route::get('/user-notifications', [UserController::class, 'notifications'])->name('user.notifications');
    Route::get('/user/notifications', [UserController::class, 'notifications']);
    Route::post('/user-notifications/read/{id}', [UserController::class, 'markNotificationRead'])->name('user.notification.read');
    Route::post('/user-notifications/read-all', [UserController::class, 'markAllNotificationsRead'])->name('user.notifications.read_all');

    Route::get('/user-checkin', [UserController::class, 'checkinShow'])->name('user.checkin');
    Route::get('/user/checkin', [UserController::class, 'checkinShow']);
    Route::post('/user-checkin/process', [UserController::class, 'checkinProcess'])->name('user.checkin.process');

    // Admin Restricted Routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/admin-dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/admin-managers', [AdminController::class, 'manageManagers'])->name('admin.managers');
        Route::get('/admin-customers', [AdminController::class, 'manageCustomers'])->name('admin.customers');
        Route::get('/admin-directory', [AdminController::class, 'airportDirectory'])->name('admin.directory');
        Route::get('/admin-fleet', [AdminController::class, 'fleet'])->name('admin.fleet');
        Route::get('/admin-flights', [AdminController::class, 'flight'])->name('admin.flights');
        Route::get('/admin-maintenance', [AdminController::class, 'maintenance'])->name('admin.maintenance');
        Route::get('/admin-settings', [AdminController::class, 'settings'])->name('admin.settings');
        Route::get('/admin-audit', [AdminController::class, 'audit'])->name('admin.audit');
        Route::get('/admin/aircraft/create', [AdminController::class, 'createAircraft'])->name('aircraft.create');
        Route::post('/admin/aircraft/store', [AdminController::class, 'storeAircraft'])->name('aircraft.store');
        Route::get('/admin/airport/create', [AdminController::class, 'createAirport'])->name('airport.create');
        Route::post('/admin/airport/store', [AdminController::class, 'storeAirport'])->name('airport.store');
        Route::get('/admin/flight/create', [AdminController::class, 'createFlight'])->name('flight.create');
        Route::post('/admin/flight/store', [AdminController::class, 'storeFlight'])->name('flight.store');
        Route::get('/admin/maintenance/create', [AdminController::class, 'createMaintenanceLog'])->name('maintenance.create');
        Route::post('/admin/maintenance/store', [AdminController::class, 'storeMaintenanceLog'])->name('maintenance.store');
        Route::post('/admin-settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
        Route::post('/admin/managers/store', [AdminController::class, 'storeManager'])->name('admin.managers.store');
        Route::get('/admin/managers/{id}/edit', [AdminController::class, 'editManager'])->name('admin.editManager');
        Route::post('/admin/managers/{id}/update', [AdminController::class, 'updateManager'])->name('admin.updateManager');
        Route::post('/admin/managers/{id}/delete', [AdminController::class, 'deleteManager'])->name('admin.deleteManager');
        Route::get('/admin/customers/{id}/edit', [AdminController::class, 'editCustomer'])->name('admin.editCustomer');
        Route::post('/admin/customers/{id}/update', [AdminController::class, 'updateCustomer'])->name('admin.updateCustomer');
        Route::post('/admin/customers/{id}/delete', [AdminController::class, 'deleteCustomer'])->name('admin.deleteCustomer');
        Route::get('/admin/airports/{id}/edit', [AdminController::class, 'editAirport'])->name('admin.editAirport');
        Route::post('/admin/airports/{id}/update', [AdminController::class, 'updateAirport'])->name('admin.updateAirport');
        Route::post('/admin/airports/{id}/delete', [AdminController::class, 'deleteAirport'])->name('admin.deleteAirport');
        Route::get('/admin-fleet/{id}/edit', [AdminController::class, 'editFleet'])->name('admin.editFleet');
        Route::post('/admin-fleet/{id}/update', [AdminController::class, 'updateFleet'])->name('admin.updateFleet');
        Route::post('/admin-fleet/{id}/delete', [AdminController::class, 'deleteFleet'])->name('admin.deleteFleet');
        Route::get('/admin-flights/{id}/edit', [AdminController::class, 'editFlight'])->name('admin.editFlight');
        Route::post('/admin-flights/{id}/update', [AdminController::class, 'updateFlight'])->name('admin.updateFlight');
        Route::post('/admin-flights/{id}/delete', [AdminController::class, 'deleteFlight'])->name('admin.deleteFlight');

        // Admin Command Center Booking Terminal
        Route::get('/admin-bookings', [AdminController::class, 'manageBookings'])->name('admin.bookings');
        Route::post('/admin-bookings/{id}/cancel', [AdminController::class, 'cancelBooking'])->name('admin.bookings.cancel');
        Route::get('/admin-book', [AdminController::class, 'bookFlightSearch'])->name('admin.book.search');
        Route::get('/admin-book/search', [AdminController::class, 'bookFlightResults'])->name('admin.book.searchResults');
        Route::get('/admin-book/seats/{id}', [AdminController::class, 'bookFlightSeats'])->name('admin.book.seats');
        Route::post('/admin-book/passenger-details/{id}', [AdminController::class, 'bookFlightPassengerForm'])->name('admin.book.passengerForm');
        Route::post('/admin-book/process/{id}', [AdminController::class, 'bookFlightProcess'])->name('admin.book.process');
        Route::get('/admin-book/ticket/{id}', [AdminController::class, 'bookFlightTicket'])->name('admin.book.ticket');

        // GDS Airline Management Admin Panel
        Route::get('/admin-payments', [AdminController::class, 'payments'])->name('admin.payments');
        Route::post('/admin-payments/refund/{id}', [AdminController::class, 'refundPayment'])->name('admin.payments.refund');
        Route::post('/admin-payments/status/{id}', [AdminController::class, 'updatePaymentStatus'])->name('admin.payments.status');
        Route::get('/admin-reports', [AdminController::class, 'reports'])->name('admin.reports');
        Route::get('/admin-reports/export', [AdminController::class, 'exportReport'])->name('admin.reports.export');
        Route::get('/admin-notifications', [AdminController::class, 'notificationsLog'])->name('admin.notifications');
        Route::post('/admin-notifications/read/{id}', [AdminController::class, 'markNotificationRead'])->name('admin.notifications.read');
        Route::post('/admin-notifications/clear', [AdminController::class, 'clearNotifications'])->name('admin.notifications.clear');
        Route::post('/admin/managers/status/{id}', [AdminController::class, 'toggleManagerStatus'])->name('admin.staff.toggle');
        Route::post('/admin/managers/permissions/{id}', [AdminController::class, 'savePermissions'])->name('admin.managers.permissions');
        Route::post('/admin/customers/status/{id}', [AdminController::class, 'toggleCustomerStatus'])->name('admin.customers.toggle');
    });

    // Manager Restricted Routes
    Route::middleware(['manager'])->group(function () {
        Route::get('/manager-dashboard', [ManagerController::class, 'dashboard'])->name('manager.dashboard');
        Route::get('/manager-operations', [ManagerController::class, 'operations'])->name('manager.operations');
        Route::get('/manager-manifests', [ManagerController::class, 'manifest'])->name('manager.manifest');
        Route::get('/manager-coupons', [ManagerController::class, 'coupons'])->name('manager.coupons');
        Route::get('/manager-baggage', [ManagerController::class, 'baggage'])->name('manager.baggage');
        Route::get('/manager-flightboard', [ManagerController::class, 'flightBoard'])->name('manager.board');
        Route::get('/manager-flight-board', [ManagerController::class, 'flightBoard']);
        Route::get('/manager-reports', [ManagerController::class, 'reports'])->name('manager.reports');
        Route::get('/manager-updates', [ManagerController::class, 'updates'])->name('manager.updates');
        Route::post('/update-status/{id}', [ManagerController::class, 'updateStatus'])->name('manager.update_status');
        Route::post('/manager/store-coupon', [ManagerController::class, 'storeCoupon'])->name('manager.store_coupon');
        Route::get('/manager/delete-coupon/{id}', [ManagerController::class, 'deleteCoupon'])->name('manager.delete_coupon');
        Route::post('/manager-send-alert', [ManagerController::class, 'sendAlert'])->name('manager.send_alert');
        Route::get('/manager/flight/{id}/terminal/{terminal}', [ManagerController::class, 'updateTerminal']);
        Route::get('/admin/baggage/{id}/edit', [ManagerController::class, 'editBaggage'])->name('admin.editBaggage');
        Route::post('/admin/baggage/{id}/update', [ManagerController::class, 'updateBaggage'])->name('admin.updateBaggage');

        // New operational modules
        Route::get('/manager-bookings', [ManagerController::class, 'bookings'])->name('manager.bookings');
        Route::get('/manager-bookings/{id}/details', [ManagerController::class, 'bookingDetails'])->name('manager.booking.details');
        Route::post('/manager-bookings/{id}/confirm', [ManagerController::class, 'confirmBooking'])->name('manager.booking.confirm');
        Route::post('/manager-bookings/{id}/cancel', [ManagerController::class, 'cancelBooking'])->name('manager.booking.cancel');
        Route::get('/manager-bookings/{id}/edit', [ManagerController::class, 'editBooking'])->name('manager.booking.edit');
        Route::post('/manager-bookings/{id}/update', [ManagerController::class, 'updateBooking'])->name('manager.booking.update');
        Route::get('/manager-bookings/seats/{id}', [ManagerController::class, 'seatSelection'])->name('manager.booking.seats');
        Route::post('/manager-bookings/swap-seat/{id}', [ManagerController::class, 'swapSeat'])->name('manager.booking.swap');

        Route::get('/manager-passengers', [ManagerController::class, 'passengers'])->name('manager.passengers');
        
        Route::get('/manager-checkin', [ManagerController::class, 'checkinShow'])->name('manager.checkin');
        Route::get('/manager-checkin/search', [ManagerController::class, 'checkinSearch'])->name('manager.checkin.search');
        Route::post('/manager-checkin/perform/{id}', [ManagerController::class, 'performCheckin'])->name('manager.checkin.perform');
        Route::post('/manager-checkin/undo/{id}', [ManagerController::class, 'undoCheckin'])->name('manager.checkin.undo');
        Route::post('/manager-checkin/board/{id}', [ManagerController::class, 'performBoarding'])->name('manager.checkin.board');
        Route::get('/manager-checkin/ticket/{id}', [ManagerController::class, 'viewTicket'])->name('manager.checkin.ticket');

        Route::post('/manager-baggage/register', [ManagerController::class, 'saveBaggage'])->name('manager.baggage.register');
        Route::post('/manager-baggage/issue/{id}', [ManagerController::class, 'reportBaggageIssue'])->name('manager.baggage.issue');

        Route::get('/manager-notifications', [ManagerController::class, 'notifications'])->name('manager.notifications');
        Route::post('/manager-notifications/read/{id}', [ManagerController::class, 'markNotificationRead'])->name('manager.notification.read');
        Route::post('/manager-notifications/read-all', [ManagerController::class, 'markAllNotificationsRead'])->name('manager.notifications.read_all');

        Route::get('/manager-activity-log', [ManagerController::class, 'activities'])->name('manager.activities');
        Route::get('/manager-profile', [ManagerController::class, 'profile'])->name('manager.profile');
        Route::post('/manager-profile/update', [ManagerController::class, 'profileUpdate'])->name('manager.profile.update');
        Route::post('/manager-password/update', [ManagerController::class, 'passwordUpdate'])->name('manager.password.update');
    });
});