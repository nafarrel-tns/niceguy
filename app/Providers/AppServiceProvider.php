<?php

namespace App\Providers;

use App\Models\ExpenditureReport;
use App\Models\FacilityReview;
use App\Policies\ExpenditureReportPolicy;
use App\Policies\FacilityReviewPolicy;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(ExpenditureReport::class, ExpenditureReportPolicy::class);
        Gate::policy(FacilityReview::class, FacilityReviewPolicy::class);

        View::composer('layouts.app', function ($view) {
            $view->with('ticker', ExpenditureReport::verified()->with('sector')->latest('verified_at')->limit(8)->get());
        });

        Blade::directive('rupiah', fn ($e) => "<?php echo \\App\\Support\\Fmt::rupiah($e); ?>");
        Blade::directive('pct', fn ($e) => "<?php echo \\App\\Support\\Fmt::pct($e); ?>");
    }
}
