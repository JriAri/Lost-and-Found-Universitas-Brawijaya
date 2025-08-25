<?php

use App\Controllers\User;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

 $routes->get('/', 'Home::index');
 $routes->get('logout', 'Auth::logout');

$routes->group('auth', function ($routes) {
    $routes->get('login', 'Auth::index');
    $routes->post('attemptLogin', 'Auth::attemptLogin');
    $routes->get('register', 'Auth::register');
    $routes->post('attemptRegister', 'Auth::attemptRegister');
    $routes->get('verify', 'Auth::verify');
    $routes->post('checkOTP', 'Auth::checkOTP');
    $routes->post('resendOTP', 'Auth::resendOTP');
    $routes->get('forgot-password', 'Auth::forgotPassword');
    $routes->post('sendResetOTP', 'Auth::sendResetOTP');
    $routes->post('verifyResetOTP', 'Auth::verifyResetOTP');
    $routes->post('resetPassword', 'Auth::resetPassword');
    $routes->get('logout', 'Auth::logout');
});

$routes->group('guest', function($routes) {
    $routes->get('/', 'Guest::index');
    $routes->get('laporan-kehilangan', 'Guest::laporanKehilangan');
    $routes->get('laporan-temuan', 'Guest::laporanTemuan');
});

$routes->group('admin', ['filter' => 'authFilter'], function($routes) {
    $routes->get('dashboard', 'Admin::index');
    
    $routes->get('laporan-barang-hilang', 'Admin::laporanBarangHilang');
    $routes->get('detailBarangHilang/(:num)', 'Admin::detailBarangHilang/$1');
    $routes->post('updateStatusLostItem/(:num)', 'Admin::updateStatusLostItem/$1');
    $routes->get('hapus-barang-hilang/(:num)', 'Admin::hapusBarangHilang/$1');
    
    $routes->get('laporan-barang-temuan', 'Admin::laporanBarangTemuan');
    $routes->get('detail-barang-temuan/(:num)', 'Admin::detailBarangTemuan/$1');
    $routes->post('updateStatusFoundItem/(:num)', 'Admin::updateStatusFoundItem/$1');
    $routes->get('hapus-barang-temuan/(:num)', 'Admin::hapusBarangTemuan/$1');
    
    $routes->get('verifikasi', 'Admin::verifikasi');
    
    $routes->get('pengguna', 'Admin::pengguna');
    
    $routes->get('kategori', 'Admin::kategori');
    $routes->post('kategori/add', 'Admin::addKategori');
    $routes->get('kategori/get/(:num)', 'Admin::getKategori/$1');
    $routes->post('kategori/update', 'Admin::updateKategori');
    $routes->get('kategori/delete/(:num)', 'Admin::deleteKategori/$1');

    $routes->get('lokasi', 'Admin::lokasi');
    $routes->post('lokasi/add', 'Admin::addLokasi');
    $routes->get('lokasi/get/(:num)', 'Admin::getLokasi/$1');
    $routes->post('lokasi/update', 'Admin::updateLokasi');
    $routes->get('lokasi/delete/(:num)', 'Admin::deleteLokasi/$1');

    $routes->get('faq', 'Admin::faq');
    $routes->post('faqStore', 'Admin::faqStore');
    $routes->post('faqUpdate/(:num)', 'Admin::faqUpdate/$1');
    $routes->post('faqDelete/(:num)', 'Admin::faqDelete/$1');
    $routes->get('faqGet/(:num)', 'Admin::faqGet/$1');
});

$routes->group('user',  function($routes) {
    $routes->get('dashboard', 'User::index');
    $routes->get('profile', 'User::profile');
    $routes->get('laporan-kehilangan', 'User::laporanKehilangan');
    $routes->get('laporan-temuan', 'User::laporanTemuan');
    $routes->get('laporan-saya', 'User::laporanSaya');
    $routes->get('messages', 'User::messages');
    $routes->get('notifikasi', 'User::notifikasi');
    $routes->get('bantuan', 'User::bantuan');
    $routes->get('buat-laporan-kehilangan', 'User::buatLaporanKehilangan');
    $routes->get('buat-laporan-temuan', 'User::buatLaporanTemuan');
    
    $routes->get('get-lost-item-detail/(:num)', 'User::getLostItemDetail/$1');
    $routes->get('get-found-item-detail/(:num)', 'User::getFoundItemDetail/$1');

    $routes->post('submit-kehilangan', 'User::submitKehilangan');
    $routes->post('submit-temuan', 'User::submitTemuan');
    $routes->post('update-profile', 'User::updateProfile');

    $routes->get('view-lost-item/(:num)', 'User::viewLostItem/$1');
    $routes->get('view-found-item/(:num)', 'User::viewFoundItem/$1');

    $routes->get('cancel-report/lost/(:num)', 'User::cancelLostReport/$1');
    $routes->get('cancel-report/found/(:num)', 'User::cancelFoundReport/$1');

    $routes->get('cancelLostReport/(:num)', 'User::cancelLostReport/$1');
    $routes->get('cancelFoundReport/(:num)', 'User::cancelFoundReport/$1');

    $routes->get('mark-resolved/lost/(:num)', 'User::markLostItemResolved/$1');
    $routes->get('mark-resolved/found/(:num)', 'User::markFoundItemResolved/$1');

    $routes->get('submit-lost-draft/(:num)', 'User::submitLostDraft/$1');
    $routes->get('submit-found-draft/(:num)', 'User::submitFoundDraft/$1');

    $routes->get('messages/lost/(:num)', 'User::messages/$1/lost');
    $routes->get('messages/found/(:num)', 'User::messages/$1/found');

    $routes->get('markNotificationRead/(:num)', 'User::markNotificationRead/$1');
    $routes->get('markAllNotificationsRead', 'User::markAllNotificationsRead');
    $routes->get('notifikasi/view/(:num)', 'User::viewNotification/$1');

    $routes->get('messages', 'User::messages');
    $routes->get('messages/create/(:num)', 'Message::create/$1');
    $routes->get('messages/view/(:num)', 'Message::view/$1');
    $routes->post('messages/send', 'Message::send');
    $routes->post('messages/reply', 'Message::reply');
});