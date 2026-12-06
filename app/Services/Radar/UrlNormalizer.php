<?php

namespace App\Services\Radar;

class UrlNormalizer
{
    /**
     * @param string $url
     * @return string
     */
    public function normalize($url)
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }

        $parts = parse_url($url);
        if ($parts === false || empty($parts['host'])) {
            return mb_strtolower($url, 'UTF-8');
        }

        $scheme = isset($parts['scheme']) ? strtolower($parts['scheme']) : 'https';
        $host = strtolower($parts['host']);
        $port = isset($parts['port']) ? (int) $parts['port'] : null;
        $path = isset($parts['path']) ? $parts['path'] : '/';
        $path = preg_replace('#/+#', '/', $path);
        if ($path !== '/' && substr($path, -1) === '/') {
            $path = substr($path, 0, -1);
        }

        $query = '';
        if (!empty($parts['query'])) {
            $params = [];
            parse_str($parts['query'], $params);
            $kept = [];
            foreach ($params as $key => $value) {
                if ($this->isTrackingParam((string) $key)) {
                    continue;
                }
                $kept[$key] = $value;
            }
            ksort($kept);
            if ($kept) {
                $query = http_build_query($kept);
            }
        }

        $normalized = $scheme . '://' . $host;
        if ($port && !in_array($port, [80, 443], true)) {
            $normalized .= ':' . $port;
        }
        $normalized .= $path;
        if ($query !== '') {
            $normalized .= '?' . $query;
        }

        return $normalized;
    }

    /**
     * @param string $url
     * @return string
     */
    public function hash($url)
    {
        return hash('sha256', $this->normalize($url));
    }

    /**
     * @param string $key
     * @return bool
     */
    private function isTrackingParam($key)
    {
        $key = strtolower($key);

        if (strpos($key, 'utm_') === 0) {
            return true;
        }

        return in_array($key, [
            'fbclid',
            'gclid',
            'gclsrc',
            'dclid',
            'mc_cid',
            'mc_eid',
            'igshid',
            'srsltid',
            'oc',
        ], true);
    }
}
