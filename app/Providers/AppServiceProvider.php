<?php

namespace App\Providers;

use App\Models\ContractMilestone;
use App\Models\Escrow;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\InvoicePayment;
use App\Models\Kyc;
use App\Models\Proposal;
use App\Models\Service;
use App\Models\SmsVerification;
use App\Models\Wallet;
use App\Observers\ContractMilestoneObserver;
use App\Observers\EscrowObserver;
use App\Observers\InvoiceItemsObserver;
use App\Observers\InvoiceObserver;
use App\Observers\InvoicePaymentObserver;
use App\Observers\KycObserver;
use App\Observers\ProposalObserver;
use App\Observers\ServiceObserver;
use App\Observers\SmsVerificationObserver;
use App\Observers\WalletObserver;
use Illuminate\Support\ServiceProvider;

/**
 * A class defines the app service provider
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
        $this->app->register(TelescopeServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
    }
}
