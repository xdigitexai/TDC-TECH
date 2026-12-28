<?php
declare(strict_types=1);

/**
 * TDC Tech branded HTML email template.
 * Returns a complete HTML document. All dynamic content is already HTML-escaped
 * by the caller where needed; this function only builds the wrapper.
 */
function tdc_email_html(string $subject, string $bodyText, array $opts = []): string {
    $site = 'https://tdctech.org';
    $accent = '#C6FF00';

    // Optional site logo
    $logo = '';
    try {
        $logoUrl = db()->query("SELECT setting_value FROM site_settings WHERE setting_key='logo_url'")->fetchColumn();
        if ($logoUrl && preg_match('#^(https?://|/)[^\s<>"\']+$#', (string)$logoUrl)) {
            $logo = str_starts_with((string)$logoUrl, '/') ? $site . (string)$logoUrl : (string)$logoUrl;
        }
    } catch (Throwable $e) {}

    $subject = trim(preg_replace('/\s+/', ' ', (string)$subject));
    $title = preg_replace('/\s*·\s*TDC\s*Tech\s*$/i', '', $subject);
    $title = preg_replace('/^\[Admin\]\s*/i', '', $title);
    if ($title === '') $title = 'TDC Tech';

    $eyebrow = 'Update';
    if (preg_match('/order|invoice|receipt/i', $subject)) $eyebrow = 'Order Update';
    elseif (preg_match('/code|sign-in|sign in|security|passcode|password/i', $subject)) $eyebrow = 'Security';
    elseif (preg_match('/welcome/i', $subject)) $eyebrow = 'Welcome';
    elseif (preg_match('/payment|top-up|deposit|credit/i', $subject)) $eyebrow = 'Payment';
    elseif (preg_match('/royalt|withdrawal/i', $subject)) $eyebrow = 'Royalties';
    elseif (preg_match('/news|update/i', $subject)) $eyebrow = 'News & Updates';

    $cardRows = [];
    $paragraphs = [];
    foreach (preg_split('/\r\n|\r|\n/', (string)$bodyText) as $line) {
        $line = trim($line);
        if ($line === '') continue;
        if (preg_match('/^([A-Za-z][A-Za-z0-9 &\/\.\-]{1,40}):\s+(.{1,300})$/', $line, $m)) {
            $cardRows[] = [
                'label' => htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8'),
                'value' => htmlspecialchars($m[2], ENT_QUOTES, 'UTF-8'),
            ];
        } else {
            $paragraphs[] = htmlspecialchars($line, ENT_QUOTES, 'UTF-8');
        }
    }

    $cardHtml = '';
    if ($cardRows) {
        $cardHtml = '<div class="card">';
        foreach ($cardRows as $i => $row) {
            $cardHtml .= '<div style="padding:8px 0;' . ($i ? 'border-top:1px solid #222;' : '') . '">'
                . '<span style="color:#888;font-size:11px;text-transform:uppercase;letter-spacing:.6px;">' . $row['label'] . '</span>'
                . '<div style="color:#fff;font-size:15px;font-weight:600;margin-top:2px;">' . $row['value'] . '</div>'
                . '</div>';
        }
        $cardHtml .= '</div>';
    }

    $parasHtml = '';
    foreach ($paragraphs as $p) $parasHtml .= '<p>' . $p . '</p>';

    $ctaUrl = $opts['cta_url'] ?? 'https://tdctech.org/dashboard';
    $ctaLabel = $opts['cta_label'] ?? 'Open Dashboard';

    $logoHtml = $logo
        ? '<img class="logo" src="' . htmlspecialchars($logo, ENT_QUOTES, 'UTF-8') . '" alt="TDC TECH®" width="220">'
        : '<div style="color:#C6FF00;font-size:22px;font-weight:800;letter-spacing:1px;">TDC TECH<sup style="font-size:10px;">®</sup></div>';

    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TDC TECH</title>
  <style>
    body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
    table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
    img { border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; display: block; }
    body { margin: 0 !important; padding: 0 !important; width: 100% !important; background-color: #000000; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
    .wrapper { width: 100%; background-color: #000000; padding: 24px 0; }
    .container { max-width: 560px; margin: 0 auto; background-color: #000000; }
    .header { padding: 32px 24px 16px; text-align: center; }
    .logo { max-width: 220px; margin: 0 auto; }
    .content { padding: 8px 24px 32px; color: #ffffff; }
    .eyebrow { color: #C6FF00; font-size: 12px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; margin: 0 0 8px; }
    .content h1 { color: #ffffff; font-size: 28px; line-height: 1.2; font-weight: 800; margin: 0 0 12px; letter-spacing: -0.5px; }
    .content p { font-size: 15px; line-height: 1.55; margin: 0 0 16px; color: #cccccc; }
    .card { background: #111111; border-radius: 12px; padding: 20px; margin: 20px 0; border: 1px solid #222; }
    .card strong { color: #C6FF00; font-size: 16px; }
    .btn { display: inline-block; background-color: #C6FF00; color: #000000 !important; text-decoration: none; padding: 16px 36px; border-radius: 50px; font-weight: 800; font-size: 15px; letter-spacing: 0.3px; margin: 8px 0 4px; }
    .footer { background: #0a0a0a; padding: 28px 24px; text-align: center; }
    .social { margin: 12px 0 16px; }
    .social a { display: inline-block; margin: 0 10px; color: #C6FF00; text-decoration: none; font-size: 13px; font-weight: 600; }
    .footer p { color: #666; font-size: 11px; line-height: 1.5; margin: 6px 0; }
    .footer a { color: #C6FF00; text-decoration: none; }
    @media only screen and (max-width: 600px) {
      .content { padding: 8px 16px 28px !important; }
      .header { padding: 24px 16px 12px !important; }
      .content h1 { font-size: 24px !important; }
      .btn { display: block !important; text-align: center; }
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
      <tr>
        <td align="center">
          <table class="container" role="presentation" width="560" cellspacing="0" cellpadding="0" border="0" style="max-width:560px;">
            <tr>
              <td class="header">
                {$logoHtml}
              </td>
            </tr>
            <tr>
              <td class="content">
                <p class="eyebrow">{$eyebrow}</p>
                <h1>{$title}</h1>
                {$parasHtml}
                {$cardHtml}
                <p style="text-align:center; margin:28px 0 16px;">
                  <a href="{$ctaUrl}" class="btn">{$ctaLabel}</a>
                </p>
                <p style="margin-top:28px; font-size:14px;">Need anything? Reply to this email or open a ticket in your support inbox.</p>
                <p style="color:#888; font-size:13px; margin-top:24px;">Code . Transform . Lead<br>The TDC TECH Team</p>
              </td>
            </tr>
            <tr>
              <td class="footer">
                <div style="color:#C6FF00;font-size:16px;font-weight:800;letter-spacing:1px;">TDC TECH<sup style="font-size:9px;">®</sup></div>
                <div class="social">
                  <a href="https://www.tiktok.com/@tdctech.org">TikTok</a>
                  <a href="https://www.instagram.com/tdctech_org">Instagram</a>
                  <a href="https://www.facebook.com/share/1LVCEUQ8k5/?mibextid=wwXIfr">Facebook</a>
                  <a href="https://youtube.com/@tdctech_org">YouTube</a>
                </div>
                <p><a href="https://tdctech.org">tdctech.org</a></p>
                <p>TDC TECH® · Founded by Topistar Di Congo</p>
                <p style="margin-top:16px;">You’re receiving this because you have an account with TDC TECH.<br>
                <a href="https://tdctech.org/profile">Unsubscribe</a> · <a href="https://tdctech.org">Privacy</a></p>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </div>
</body>
</html>
HTML;
}
