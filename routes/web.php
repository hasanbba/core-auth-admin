<?php

use App\Http\Controllers\Account\AvatarController;
use App\Http\Controllers\Account\PasswordController;
use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\HealthController;
use App\Http\Controllers\Admin\BrandingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PluginController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Middleware\EnforcePasswordChange;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\RequirePrivateFrontendPreview;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public home page. An active plugin that provides provides.home replaces the core welcome page
// (see HomePageResolver). Plugin problems always fall back to welcome.
Route::get('/', function () {
    $verifier = new \App\Plugins\PluginPackageVerifier(
        (array) config('psd.plugin_publishers', []),
        config('psd.plugin_package'),
    );

    $resolver = new \App\Plugins\HomePageResolver($verifier, (string) config('psd.plugins_path'));
    $home = $resolver->resolve();

    return view($home['view'], $home['data']);
});

Route::middleware(['guest', HandleInertiaRequests::class])->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'show'])
        ->where('token', '[a-f0-9]{64}')
        ->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

// Public on purpose: login pages show the logo and favicon. The controller serves only the current files.
Route::get('/branding/{filename}', [BrandingController::class, 'show'])
    ->where('filename', '[A-Za-z0-9._-]+')
    ->name('branding.show');

Route::middleware(['auth', EnforcePasswordChange::class, HandleInertiaRequests::class])->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/account/password', [PasswordController::class, 'edit'])->name('account.password.edit');
    Route::put('/account/password', [PasswordController::class, 'update'])->name('account.password.update');

    Route::get('/account/profile', [ProfileController::class, 'edit'])->name('account.profile.edit');
    Route::patch('/account/profile/name', [ProfileController::class, 'updateName'])->name('account.profile.name.update');
    Route::post('/account/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('account.profile.avatar.update');
    Route::delete('/account/profile/avatar', [ProfileController::class, 'removeAvatar'])->name('account.profile.avatar.destroy');

    // Signed-in only: the controller checks ownership or core.user.read before serving a picture.
    Route::get('/avatars/{filename}', [AvatarController::class, 'show'])
        ->where('filename', '[A-Za-z0-9._-]+')
        ->name('avatars.show');

    Route::get('/admin/audit', [AuditController::class, 'index'])
        ->middleware('can:core.audit.read')->name('admin.audit.index');

    Route::get('/admin/settings', [SettingsController::class, 'index'])
        ->middleware('can:core.settings.read')->name('admin.settings.index');

    // Read-only; see HealthController. Guarded by the same permission as the settings screen.
    Route::get('/admin/health', [HealthController::class, 'index'])
        ->middleware('can:core.settings.read')->name('admin.health.index');
    Route::patch('/admin/settings', [SettingsController::class, 'update'])
        ->middleware('can:core.settings.write')->name('admin.settings.update');

    Route::post('/admin/settings/branding/{asset}', [BrandingController::class, 'update'])
        ->whereIn('asset', ['logo', 'favicon'])
        ->middleware('can:core.settings.write')->name('admin.settings.branding.update');
    Route::delete('/admin/settings/branding/{asset}', [BrandingController::class, 'destroy'])
        ->whereIn('asset', ['logo', 'favicon'])
        ->middleware('can:core.settings.write')->name('admin.settings.branding.destroy');

    Route::get('/admin/plugins', [PluginController::class, 'index'])
        ->middleware('can:plugins.view')->name('admin.plugins.index');
    Route::middleware('can:core.role.define')->prefix('/admin/roles')->name('admin.roles.')->group(function (): void {
        Route::get('/', [\App\Http\Controllers\Admin\RoleController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\RoleController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\RoleController::class, 'store'])->name('store');
        // Declared before {role} so "export" is not read as a role id.
        Route::get('/export', [\App\Http\Controllers\Admin\RoleController::class, 'export'])->name('export');
        Route::get('/{role}',[\App\Http\Controllers\Admin\RoleController::class, 'edit'])->name('edit');
        Route::patch('/{role}', [\App\Http\Controllers\Admin\RoleController::class, 'update'])->name('update');
        Route::post('/bulk-status', [\App\Http\Controllers\Admin\RoleController::class, 'bulkStatus'])->name('bulk-status');
        // Import routes are declared before {role} so "import" is not read as a role id.
        Route::post('/import/preview', [\App\Http\Controllers\Admin\RoleController::class, 'importPreview'])->name('import.preview');
        Route::post('/import', [\App\Http\Controllers\Admin\RoleController::class, 'importApply'])->name('import.apply');
        // Purge targets trashed roles, which implicit binding would otherwise hide.
        Route::delete('/{role}/purge', [\App\Http\Controllers\Admin\RoleController::class, 'purge'])
            ->withTrashed()->name('purge');
    });

    Route::delete('/admin/plugins/{pluginKey}/data', [PluginController::class, 'purge'])
        ->middleware('can:plugins.manage')->name('admin.plugins.purge');
    Route::get('/admin/plugins/home', [PluginController::class, 'homeName'])
        ->middleware('can:plugins.view')->name('admin.plugins.home.edit');
    Route::patch('/admin/plugins/home', [PluginController::class, 'updateHomeName'])
        ->middleware('can:plugins.manage')->name('admin.plugins.home.update');
    Route::post('/admin/plugins/packages/verify', [PluginController::class, 'verifyPackage'])
        ->middleware('can:plugins.manage')->name('admin.plugins.packages.verify');
    Route::post('/admin/plugins/packages/install', [PluginController::class, 'installPackage'])
        ->middleware('can:plugins.manage')->name('admin.plugins.packages.install');
    Route::delete('/admin/plugins/{pluginKey}/install', [PluginController::class, 'uninstall'])
        ->where('pluginKey', '[a-z][a-z0-9-]{2,63}')
        ->middleware('can:plugins.manage')->name('admin.plugins.uninstall');
    Route::patch('/admin/plugins/{pluginKey}/intent', [PluginController::class, 'updateIntent'])
        ->where('pluginKey', '[a-z][a-z0-9-]{2,63}')
        ->middleware('can:plugins.manage')->name('admin.plugins.intent.update');
    Route::post('/admin/plugins/{pluginKey}/activation', [PluginController::class, 'activate'])
        ->where('pluginKey', '[a-z][a-z0-9-]{2,63}')
        ->middleware('can:plugins.manage')->name('admin.plugins.activate');
    Route::delete('/admin/plugins/{pluginKey}/activation', [PluginController::class, 'deactivate'])
        ->where('pluginKey', '[a-z][a-z0-9-]{2,63}')
        ->middleware('can:plugins.manage')->name('admin.plugins.deactivate');
    Route::get('/admin/plugins/{pluginKey}/runtime', [PluginController::class, 'runtime'])
        ->where('pluginKey', '[a-z][a-z0-9-]{2,63}')
        ->middleware('can:plugins.view')->name('admin.plugins.runtime');
    Route::get('/admin/plugin-pages/{pluginKey}/{page}', [PluginController::class, 'page'])
        ->where('pluginKey', '[a-z][a-z0-9-]{2,63}')
        ->where('page', '[A-Za-z0-9][A-Za-z0-9._-]{0,80}')
        ->middleware('can:plugins.view')->name('admin.plugins.page');
    Route::get('/plugin-assets/{pluginKey}/{version}/{file}', [PluginController::class, 'asset'])
        ->where('pluginKey', '[a-z][a-z0-9-]{2,63}')
        ->where('version', '\d+\.\d+\.\d+')
        ->where('file', '[A-Za-z0-9][A-Za-z0-9._-]{0,80}\.js')
        ->middleware('can:plugins.view')->name('plugin.assets');

    Route::prefix('admin/users')->name('admin.users.')->group(function (): void {
        Route::get('/', [UserController::class, 'index'])
            ->middleware('can:core.user.read')->name('index');

        // Declared before {user} so "create" is not read as a user id.
        Route::middleware('can:core.user.create')->group(function (): void {
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
        });

        Route::middleware(['can:core.user.update', 'can:core.user.status.manage'])->group(function (): void {
            Route::patch('/{user}', [UserController::class, 'update'])->name('update');
        });

        Route::middleware('can:core.user.update')->group(function (): void {
            Route::put('/{user}/password', [UserController::class, 'resetPassword'])->name('password.reset');
        });

        Route::middleware('can:core.user.status.manage')->group(function (): void {
            Route::post('/bulk-status', [UserController::class, 'bulkStatus'])->name('bulk-status');
            Route::post('/{user}/identifiers/release', [UserController::class, 'releaseIdentifiers'])
                ->name('identifiers.release');
        });

        // Declared before {user} so "export" is not read as a user id.
        Route::get('/export', [UserController::class, 'export'])
            ->middleware('can:core.user.read')->name('export');

        Route::get('/{user}', [UserController::class, 'show'])
            ->middleware('can:core.user.read')->name('show');

        Route::middleware('can:core.role.assign')->group(function (): void {
            Route::post('/{user}/roles', [UserController::class, 'grantRole'])->name('roles.grant');
            Route::delete('/{user}/roles/{role}', [UserController::class, 'revokeRole'])->name('roles.revoke');
        });
    });
});

// Preview pages stay local-only through RequirePrivateFrontendPreview, and additionally
// need a signed-in, password-compliant administrator with core.role.define. Authorization is
// server-side here; the navigation filter in HandleInertiaRequests is presentation only.
Route::prefix('foundation')->name('foundation.')
    ->middleware([RequirePrivateFrontendPreview::class, 'auth', EnforcePasswordChange::class, 'can:core.role.define', HandleInertiaRequests::class])
    ->group(function (): void {
        Route::get('/', fn () => Inertia::render('Foundation/Overview', [
            'title' => 'Overview',
        ]))->name('overview');

        Route::get('/details', fn () => Inertia::render('Foundation/Details', [
            'title' => 'Details',
        ]))->name('details');

        Route::get('/design-system', fn () => Inertia::render('Foundation/DesignSystem', [
            'title' => 'Design system',
        ]))->name('design-system');
    });
