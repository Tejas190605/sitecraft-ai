<?php
namespace App\Providers;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider {
 public function register(): void {}
 public function boot(): void {
  if ($this->app->environment('production')) {
   URL::forceScheme('https');
   if (env('SESSION_SECURE_COOKIE') === null) {
    config(['session.secure' => true]);
   }
  }
 }
}
