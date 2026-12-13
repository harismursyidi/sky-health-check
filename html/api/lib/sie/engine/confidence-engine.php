<?php
/**
 * Confidence Engine
 *
 * NOT a statistical or ML confidence score. In a deterministic system a
 * check either matched or it did not — what varies is evidence
 * completeness: whether the modules a concept depends on actually
 * completed for this investigation. Produces one of three tiers, used only
 * to select hedging language in the Explanation Engine. Never rendered as
 * a number or percentage anywhere. See docs/14-SECURITY_INTELLIGENCE_ENGINE.md §13.
 */

/**
 * Concept id -> backing scanner module id. Used only to look up module
 * execution status; the mapping is intentionally simple and explicit
 * rather than inferred, since each concept in the initial Knowledge Base
 * corresponds to exactly one existing investigation module.
 */
function sieConceptModuleMap(): array {
    return [
        'hsts' => 'security_headers',
        'csp' => 'security_headers',
        'x_frame_options' => 'security_headers',
        'x_content_type_options' => 'security_headers',
        'referrer_policy' => 'security_headers',
        'permissions_policy' => 'security_headers',
        'cookie_security' => 'security_headers',
        'version_disclosure' => 'security_headers',
        'https_redirect' => 'security_headers',
        'ssl_certificate' => 'ssl',
        'ssl_certificate_expiry' => 'ssl',
        'www_consistency' => 'ssl',
        'tls_protocol' => 'ssl',
        'spf' => 'mx',
        'spf_hygiene' => 'mx',
        'dkim' => 'mx',
        'dmarc' => 'mx',
        'dmarc_reporting' => 'mx',
        'mx_records' => 'mx',
        'dangling_mail_host' => 'mx',
        'robots_txt' => 'robots',
        'page_speed' => 'speed',
        'subdomain_exposure' => 'subdomains',
        'dangling_dns' => 'subdomains',
        'open_ports' => 'ports',
        'dns_propagation' => 'dns_propagation',
        'network_path' => 'traceroute',
        'dns_a_record' => 'dns',
        'dnssec' => 'dns',
        'caa' => 'dns',
        'domain_expiry' => 'whois',
        'domain_transfer_lock' => 'whois',
    ];
}

function sieModuleStatus(array $modules, ?string $moduleId): string {
    if ($moduleId === null) {
        return 'skipped';
    }
    return $modules[$moduleId]['status'] ?? 'skipped';
}

/**
 * @return string One of 'confirmed' | 'partial' | 'not_evaluated'
 */
function sieConfidenceTier(string $conceptId, array $concept, array $modules): string {
    $moduleMap = sieConceptModuleMap();

    $ownStatus = sieModuleStatus($modules, $moduleMap[$conceptId] ?? null);
    if ($ownStatus !== 'ok') {
        return 'not_evaluated';
    }

    foreach ($concept['prerequisites'] ?? [] as $prereqConceptId) {
        $prereqModuleId = $moduleMap[$prereqConceptId] ?? null;
        if ($prereqModuleId === null) {
            continue;
        }
        if (sieModuleStatus($modules, $prereqModuleId) !== 'ok') {
            return 'partial';
        }
    }

    return 'confirmed';
}
