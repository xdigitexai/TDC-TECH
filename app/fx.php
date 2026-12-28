<?php
declare(strict_types=1);

function tdc_currency_symbol(string $code): string {
    $map = [
        "EUR" => "€", "USD" => "$", "GBP" => "£", "KES" => "KSh", "UGX" => "USh",
        "CDF" => "FC", "XOF" => "FCFA", "XAF" => "FCFA", "RWF" => "RWF",
        "ZMW" => "ZMW", "SLE" => "SLE", "NGN" => "₦", "TZS" => "TSh", "ZAR" => "R",
    ];
    return $map[$code] ?? $code;
}

function tdc_currency_name(string $code): string {
    $map = [
        "EUR" => "Euro", "USD" => "US Dollar", "GBP" => "British Pound",
        "KES" => "Kenyan Shilling", "UGX" => "Ugandan Shilling",
        "CDF" => "Congolese Franc", "XOF" => "West African CFA Franc",
        "XAF" => "Central African CFA Franc", "RWF" => "Rwandan Franc",
        "ZMW" => "Zambian Kwacha", "SLE" => "Sierra Leonean Leone",
        "NGN" => "Nigerian Naira", "TZS" => "Tanzanian Shilling", "ZAR" => "South African Rand",
    ];
    return $map[$code] ?? $code;
}

function tdc_currency_list(): array {
    $list = [["code" => "EUR", "units_per_eur" => 1.0, "symbol" => "€", "name" => "Euro"]];
    try {
        $rows = db()->query("SELECT currency, units_per_eur FROM gateway_fx_rates WHERE active=1 AND units_per_eur>0 ORDER BY currency")->fetchAll();
        foreach ($rows as $r) {
            $code = (string)$r["currency"];
            $list[] = [
                "code" => $code,
                "units_per_eur" => (float)$r["units_per_eur"],
                "symbol" => tdc_currency_symbol($code),
                "name" => tdc_currency_name($code),
            ];
        }
    } catch (Throwable $e) {
        // Keep the EUR base entry; display currency simply stays EUR if rates are unavailable.
    }
    return $list;
}
