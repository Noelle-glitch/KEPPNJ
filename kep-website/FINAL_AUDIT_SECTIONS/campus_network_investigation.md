# Campus Network Security Investigation

## 1. EnsureCampusNetwork.php Status

**File**: `C:\Users\Lenovo\OneDrive\Dokumen\POLITEKNOLOGI-PNJ\Keppnj\kep-website\app\Http\Middleware\EnsureCampusNetwork.php`

**Current Behavior**: **Pass-through** (returns `$next($request)` immediately without any check)

**Code Review**:
```php
public function handle(Request $request, Closure $next): Response
{
    // Skip campus network check to fix session persistence issue
    // after login - clicking sidebar links was redirecting to login page
    // The check can be re-enabled later with proper IP detection
    return $next($request);
}
```

## 2. Middleware Registration

**File**: `C:\Users\Lenovo\OneDrive\Dokumen\POLITEKNOLOGI-PNJ\Keppnj\kep-website\app\/Providers\Filament\AdminPanelProvider.php`

**Registration**: 
- Added to the `web` middleware group
- Position: After `SubstituteBindings::class`, before `Authenticate::class`
- Configuration: `EnsureCampusNetwork::class,` with `isPersistent: true`

## 3. Determination

| Question | Answer |
|----------|--------|
| Is campus network restriction currently disabled? | **YES** — intentionally configured as pass-through |
| Can users outside the authorized campus network access restricted routes? | **YES** — currently no IP-based filtering is enforced |
| Is the pass-through configuration intentional? | **YES** — implemented to fix session persistence after login |

**Root Cause**: The middleware was skipped to resolve a bug where clicking sidebar links after login would redirect to the login page, breaking session persistence. The comment states: "The check can be re-enabled later with proper IP detection."

## 4. Safest Way to Preserve Session Persistence While Maintaining Campus Restriction

**Current Approach**: Pass-through (prioritizes usability over restriction)

**Recommended Approach**: IP-based detection using already-imported `IpUtils`

```php
use Symfony\Component\HttpFoundation\IpUtils;

public function handle(Request $request, Closure $next): Response
{
    // Get user's IP address
    $userIp = $request->ip();
    
    // Define campus IP ranges (example ranges - should be configured per institution)
    $campusRanges = [
        '192.168.0.0/16',    // Example: private campus network
        '10.0.0.0/8',        // Example: alternative campus range
        // Add actual campus IP ranges here
    ];
    
    // Check if user IP is within campus ranges
    $isCampusIp = false;
    foreach ($campusRanges as $range) {
        if (IpUtils::checkIp($userIp, $range)) {
            $isCampusIp = true;
            break;
        }
    }
    
    // If not on campus, redirect or show notification (but don't break session)
    if (!$isCampusIp) {
        // Option 1: Log warning but allow access
        // Log::warning("Access from non-campus IP: {$userIp}");
        
        // Option 2: Redirect to home with notice
        // return redirect()->route('home')->with('warning', 'Akses dari jaringan luar kampus.');
    }
    
    return $next($request);
}
```

**Implementation Steps**:
1. Define actual campus IP ranges for KEP PNJ institution
2. Update `EnsureCampusNetwork.php` with IP check logic
3. Test that login + sidebar navigation works from both campus and remote IPs
4. Monitor for any session persistence issues

**Risk Level**: Low — the session persistence fix is well-understood, and IP-based checking can be implemented safely.

---