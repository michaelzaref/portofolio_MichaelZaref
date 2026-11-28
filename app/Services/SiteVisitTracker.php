<?php

namespace App\Services;

use App\Models\SiteDailyStat;
use App\Models\SiteVisit;
use App\Models\SiteVisitorDay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class SiteVisitTracker
{
    public const COOKIE = 'mz_vid';

    public const EXCLUDE_COOKIE = 'mz_notrack';

    public function record(Request $request, Response $response): Response
    {
        if ($this->wantsOptOut($request)) {
            return $this->attachExcludeCookie($response, $request);
        }

        if ($this->shouldExclude($request)) {
            // Keep owner opted out whenever they hit the site while logged into admin.
            if ($this->isAdmin($request)) {
                return $this->attachExcludeCookie($response, $request);
            }

            return $response;
        }

        if (! $this->shouldTrack($request)) {
            return $response;
        }

        try {
            $today = now()->toDateString();
            [$visitorKey, $rawCookie] = $this->resolveVisitorKey($request);

            if ($rawCookie !== null) {
                $response->headers->setCookie(new Cookie(
                    name: self::COOKIE,
                    value: $rawCookie,
                    expire: now()->addYear()->getTimestamp(),
                    path: '/',
                    secure: $request->isSecure(),
                    httpOnly: true,
                    raw: false,
                    sameSite: Cookie::SAMESITE_LAX,
                ));
            }

            $isNewToday = $this->markUniqueVisitor($visitorKey, $today);
            $this->bumpDailyStat($today, $isNewToday);
            $this->logVisit($request, $response, $visitorKey);
            SiteDailyStat::clearStatCache();
        } catch (Throwable $e) {
            Log::warning('Site visit tracking failed', [
                'error' => $e->getMessage(),
            ]);
        }

        return $response;
    }

    private function logVisit(Request $request, Response $response, string $visitorKey): void
    {
        $ua = (string) $request->userAgent();
        $referrer = (string) $request->headers->get('referer', '');

        SiteVisit::query()->create([
            'visitor_key' => $visitorKey,
            'ip' => $request->ip(),
            'path' => '/'.ltrim($request->path(), '/'),
            'method' => strtoupper($request->method()),
            'status' => $response->getStatusCode(),
            'referrer' => $referrer !== '' ? Str::limit($referrer, 500, '') : null,
            'user_agent' => $ua !== '' ? Str::limit($ua, 500, '') : null,
            'device' => $this->detectDevice($ua),
            'country' => null,
            'visited_at' => now(),
        ]);
    }

    private function detectDevice(string $ua): string
    {
        $ua = Str::lower($ua);

        if ($ua === '') {
            return 'unknown';
        }

        if (str_contains($ua, 'ipad') || (str_contains($ua, 'android') && ! str_contains($ua, 'mobile'))) {
            return 'tablet';
        }

        if (str_contains($ua, 'mobi') || str_contains($ua, 'iphone') || str_contains($ua, 'android')) {
            return 'mobile';
        }

        return 'desktop';
    }

    private function wantsOptOut(Request $request): bool
    {
        $flag = $request->query('notrack');

        return $flag === '1' || $flag === 'true';
    }

    private function shouldExclude(Request $request): bool
    {
        if ($request->cookie(self::EXCLUDE_COOKIE) === '1') {
            return true;
        }

        if ($this->isAdmin($request)) {
            return true;
        }

        $ip = (string) $request->ip();
        $excluded = collect(explode(',', (string) config('portfolio.visitor_exclude_ips', '')))
            ->map(fn ($value) => trim($value))
            ->filter()
            ->all();

        return $ip !== '' && in_array($ip, $excluded, true);
    }

    private function isAdmin(Request $request): bool
    {
        try {
            $user = Auth::user() ?? $request->user();

            return $user !== null && (bool) ($user->is_admin ?? false);
        } catch (Throwable) {
            return false;
        }
    }

    private function attachExcludeCookie(Response $response, Request $request): Response
    {
        $response->headers->setCookie(new Cookie(
            name: self::EXCLUDE_COOKIE,
            value: '1',
            expire: now()->addYears(2)->getTimestamp(),
            path: '/',
            secure: $request->isSecure(),
            httpOnly: true,
            raw: false,
            sameSite: Cookie::SAMESITE_LAX,
        ));

        return $response;
    }

    private function bumpDailyStat(string $today, bool $isNewToday): void
    {
        $stat = SiteDailyStat::query()
            ->whereDate('visit_date', $today)
            ->first();

        if ($stat === null) {
            try {
                $stat = SiteDailyStat::query()->create([
                    'visit_date' => $today,
                    'page_views' => 0,
                    'unique_visitors' => 0,
                ]);
            } catch (Throwable) {
                $stat = SiteDailyStat::query()
                    ->whereDate('visit_date', $today)
                    ->firstOrFail();
            }
        }

        $stat->increment('page_views');

        if ($isNewToday) {
            $stat->increment('unique_visitors');
        }
    }

    private function shouldTrack(Request $request): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        if ($request->ajax() || $request->prefetch()) {
            return false;
        }

        $path = trim($request->path(), '/');

        if ($path !== '' && (
            str_starts_with($path, 'admin')
            || str_starts_with($path, 'livewire')
            || str_starts_with($path, 'filament')
            || $path === 'up'
            || $path === 'contact'
        )) {
            return false;
        }

        $ua = Str::lower((string) $request->userAgent());
        foreach (['bot', 'spider', 'crawl', 'slurp', 'facebookexternalhit', 'preview'] as $needle) {
            if (str_contains($ua, $needle)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return array{0: string, 1: ?string}
     */
    private function resolveVisitorKey(Request $request): array
    {
        $existing = $request->cookie(self::COOKIE);
        if (is_string($existing) && preg_match('/^[a-f0-9-]{16,64}$/i', $existing)) {
            return [hash('sha256', $existing), null];
        }

        $raw = (string) Str::uuid();

        return [hash('sha256', $raw), $raw];
    }

    private function markUniqueVisitor(string $visitorKey, string $today): bool
    {
        try {
            SiteVisitorDay::query()->create([
                'visitor_key' => $visitorKey,
                'visit_date' => $today,
            ]);

            return true;
        } catch (Throwable) {
            return false;
        }
    }
}
