<?php
namespace App\Support;

/**
 * Lightweight website audit with SSRF protection.
 * Validates scheme, resolves the host and blocks private/reserved IPs,
 * re-validates every redirect hop, 5s timeout. Note: DNS is resolved
 * before fetching, so a small DNS-rebinding (TOCTOU) window remains;
 * result is always labelled an estimate.
 */
class SiteAuditor
{
    /** @return array{ok:bool,error:?string,url:string,score:int,checks:array,note:string} */
    public function audit(string $url): array
    {
        $error = $this->validateUrl($url);
        if ($error) {
            return ['ok' => false, 'error' => $error, 'url' => $url, 'score' => 0, 'checks' => [], 'note' => 'Estimate only.'];
        }
        $html = $this->fetch($url, $finalUrl, $status);
        if ($html === null) {
            $checks = $this->checklist($url, null);
            return ['ok' => true, 'error' => null, 'url' => $url, 'score' => $this->score($checks),
                'checks' => $checks,
                'note' => 'Estimate only: the site could not be fetched, so this checklist is based on the URL alone. A manual review will give the full picture.'];
        }
        $checks = $this->checklist($finalUrl ?? $url, $html, $status);
        return ['ok' => true, 'error' => null, 'url' => $finalUrl ?? $url, 'score' => $this->score($checks),
            'checks' => $checks, 'note' => 'Estimate only, based on a quick automated check of the homepage.'];
    }

    public function validateUrl(string $url): ?string
    {
        $parts = parse_url($url);
        if (!$parts || !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true) || empty($parts['host'])) {
            return 'Please enter a valid http:// or https:// website URL.';
        }
        $host = trim($parts['host'], '[]');
        if (strtolower($host) === 'localhost') return 'That address cannot be audited.';
        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : $this->resolve($host);
        if (!$ips) return 'That website could not be found. Please check the URL.';
        foreach ($ips as $ip) {
            if (!$this->isPublicIp($ip)) return 'That address cannot be audited.';
        }
        return null;
    }

    private function resolve(string $host): array
    {
        $ips = gethostbynamel($host) ?: [];
        $aaaa = @dns_get_record($host, DNS_AAAA) ?: [];
        foreach ($aaaa as $r) { if (!empty($r['ipv6'])) $ips[] = $r['ipv6']; }
        return array_values(array_unique($ips));
    }

    private function isPublicIp(string $ip): bool
    {
        $flags = FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE;
        if (str_contains($ip, ':')) $flags |= FILTER_FLAG_IPV6; else $flags |= FILTER_FLAG_IPV4;
        return filter_var($ip, FILTER_VALIDATE_IP, $flags) !== false;
    }

    private function fetch(string $url, ?string &$finalUrl, ?int &$status, int $hops = 0): ?string
    {
        $finalUrl = $url; $status = null;
        if ($hops > 3) return null;
        $context = stream_context_create([
            'http' => ['method' => 'GET', 'timeout' => 5, 'follow_location' => 0, 'ignore_errors' => true,
                'header' => "User-Agent: PortfolioAuditBot/1.0\r\nAccept: text/html\r\n"],
            'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
        ]);
        $html = @file_get_contents($url, false, $context, 0, 512 * 1024);
        $headers = $http_response_header ?? [];
        foreach ($headers as $h) {
            if (preg_match('#^HTTP/\S+ (\d+)#', $h, $m)) $status = (int) $m[1];
            if (stripos($h, 'Location:') === 0 && $status >= 300 && $status < 400) {
                $location = trim(substr($h, 9));
                $next = $this->absoluteUrl($url, $location);
                if ($next === null || $this->validateUrl($next) !== null) return null; // never redirect to private
                return $this->fetch($next, $finalUrl, $status, $hops + 1);
            }
        }
        return ($html === false || $html === '') ? null : $html;
    }

    private function absoluteUrl(string $base, string $location): ?string
    {
        if (preg_match('#^https?://#i', $location)) return $location;
        $p = parse_url($base);
        if (!$p) return null;
        if (str_starts_with($location, '//')) return ($p['scheme'] ?? 'https') . ':' . $location;
        if (str_starts_with($location, '/')) return ($p['scheme'] ?? 'https') . '://' . $p['host'] . $location;
        return null;
    }

    private function checklist(string $url, ?string $html, ?int $status = null): array
    {
        $https = str_starts_with(strtolower($url), 'https://');
        $checks = [];
        $add = function (string $label, ?bool $passed, string $note) use (&$checks) {
            $checks[] = ['label' => $label, 'passed' => $passed, 'note' => $note];
        };
        $add('HTTPS enabled', $https, $https ? 'Site loads over a secure connection.' : 'No HTTPS: visitors and Google both distrust this.');
        if ($html === null) {
            foreach (['Page title', 'Meta description', 'Single H1 heading', 'Image alt text', 'Mobile viewport', 'Canonical URL'] as $label) {
                $add($label, null, 'Could not be checked automatically.');
            }
            return $checks;
        }
        if ($status !== null) $add('Homepage responds OK', $status >= 200 && $status < 300, "HTTP status {$status}.");
        $title = preg_match('#<title[^>]*>(.*?)</title>#is', $html, $m) ? trim(html_entity_decode(strip_tags($m[1]))) : '';
        $add('Page title', $title !== '' && mb_strlen($title) >= 10 && mb_strlen($title) <= 70,
            $title === '' ? 'No title tag found.' : 'Title: "' . mb_substr($title, 0, 80) . '" (' . mb_strlen($title) . ' chars).');
        $desc = '';
        if (preg_match('#<meta[^>]+name=["\']description["\'][^>]*content=["\']([^"\']*)["\']#i', $html, $m)
            || preg_match('#<meta[^>]+content=["\']([^"\']*)["\'][^>]*name=["\']description["\']#i', $html, $m)) {
            $desc = trim(html_entity_decode($m[1]));
        }
        $add('Meta description', $desc !== '' && mb_strlen($desc) >= 50 && mb_strlen($desc) <= 170,
            $desc === '' ? 'No meta description found.' : mb_strlen($desc) . ' characters.');
        $h1 = preg_match_all('#<h1[\s>]#i', $html);
        $add('Single H1 heading', $h1 === 1, "{$h1} H1 heading(s) found.");
        $imgs = preg_match_all('#<img[^>]*>#i', $html, $imgTags);
        $withAlt = 0;
        foreach ($imgTags[0] ?? [] as $tag) { if (preg_match('#alt=["\'][^"\']+["\']#i', $tag)) $withAlt++; }
        $add('Image alt text', $imgs === 0 ? null : $withAlt === $imgs,
            $imgs === 0 ? 'No images found on the homepage.' : "{$withAlt} of {$imgs} sampled images have alt text.");
        $add('Mobile viewport', (bool) preg_match('#<meta[^>]+name=["\']viewport["\']#i', $html), 'Viewport meta tag for mobile layout.');
        $add('Canonical URL', (bool) preg_match('#<link[^>]+rel=["\']canonical["\']#i', $html), 'Canonical tag helps avoid duplicate-content issues.');
        return $checks;
    }

    private function score(array $checks): int
    {
        $scored = array_filter($checks, fn ($c) => $c['passed'] !== null);
        if (!$scored) return 0;
        $passed = count(array_filter($scored, fn ($c) => $c['passed']));
        return (int) round($passed / count($scored) * 100);
    }
}
