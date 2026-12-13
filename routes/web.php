<?php

use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MerchantFeedController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('feed/google-merchant.xml', [MerchantFeedController::class, 'google'])->name('merchant.feed');
Route::get('feed/{slug}.xml', [MerchantFeedController::class, 'category'])
    ->where('slug', '[a-z0-9-]+')
    ->name('merchant.category-feed');
Route::get('sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('negozio', [ShopController::class, 'shop'])->name('shop');
Route::get('categoria-prodotto/{slug}', [ShopController::class, 'category'])->name('category');
Route::get('prodotto/{slug}', [ShopController::class, 'product'])->name('product');
Route::get('prodotto/{slug}/anteprima', [ShopController::class, 'quickview'])->name('product.quickview');

Route::get('carrello', [CartController::class, 'index'])->name('cart');
Route::post('carrello/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('carrello/update/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('carrello/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('cassa', [CheckoutController::class, 'index'])->name('checkout');
Route::post('cassa', [CheckoutController::class, 'store'])
    ->middleware('throttle:8,1')
    ->name('checkout.store');
Route::get('ordine-confermato/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('ordine-confermato/{order}/confirmare', [CheckoutController::class, 'thanks'])->name('checkout.thanks');
Route::post('ordine-confermato/{order}/dovada', [CheckoutController::class, 'submitProof'])
    ->middleware('throttle:5,1')
    ->name('checkout.proof');

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('il-mio-account', [AuthController::class, 'account'])->name('account');

Route::get('lista-desideri', [FavoriteController::class, 'index'])->name('wishlist');
Route::get('lista-desideri/render', [FavoriteController::class, 'renderGuest'])->name('wishlist.render');
Route::post('lista-desideri/toggle/{product}', [FavoriteController::class, 'toggle'])->name('wishlist.toggle');

Route::get('traccia-ordine', [OrderTrackingController::class, 'show'])->name('tracking-order');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminContentController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminContentController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::middleware('admin')->group(function () {
        Route::get('commandes', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('commandes/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::get('commandes/{order}/preuves/{proof}', [AdminOrderController::class, 'downloadProof'])->name('orders.proofs.download');
        Route::post('commandes/{order}/paiement', [AdminOrderController::class, 'confirmPayment'])->name('orders.payment.confirm');
        Route::post('commandes/{order}/preuve/refuser', [AdminOrderController::class, 'rejectProof'])->name('orders.proofs.reject');
        Route::post('commandes/{order}/verification', [AdminOrderController::class, 'verify'])->name('orders.verify');
        Route::post('commandes/{order}/statut', [AdminOrderController::class, 'advance'])->name('orders.advance');
        Route::post('commandes/{order}/annuler', [AdminOrderController::class, 'cancel'])->name('orders.cancel');
        Route::post('commandes/{order}/note', [AdminOrderController::class, 'note'])->name('orders.note');
        Route::get('/', [AdminContentController::class, 'edit'])->name('edit');
        Route::post('/', [AdminContentController::class, 'update'])->name('update');
        Route::delete('rib', [AdminContentController::class, 'destroyBankDetails'])->name('bank.destroy');
        Route::post('logout', [AdminContentController::class, 'logout'])->name('logout');
    });
});
Route::get('centro-assistenza', fn () => view('pages.help-center'))->name('help-center');
Route::get('contattaci', [ContactController::class, 'show'])->name('contact');
Route::post('contattaci', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

// === Redirections 301 des anciens slugs italiens vers les nouveaux slugs roumains ===
// IMPORTANT : placer AVANT la route {slug} pour garantir l'exécution
Route::redirect('chi-siamo', 'despre-noi', 301);
Route::redirect('privacy', 'confidentialitate', 301);
Route::redirect('spedizione-e-consegna', 'expediere-si-livrare', 301);
Route::redirect('resi-e-rimborsi', 'returnari-si-rambursari', 301);
Route::redirect('note-legali', 'note-legale', 301);
Route::redirect('metodi-di-pagamento', 'metode-de-plata', 301);
Route::redirect('termini-e-condizioni', 'termeni-si-conditii', 301);

// === Pages statiques (slugs roumains) ===
$staticPages = [
    'termeni-si-conditii', 'returnari-si-rambursari', 'expediere-si-livrare',
    'confidentialitate', 'note-legale', 'metode-de-plata', 'despre-noi',
];

Route::get('{slug}', [PageController::class, 'show'])
    ->where('slug', implode('|', $staticPages))
    ->name('page');
