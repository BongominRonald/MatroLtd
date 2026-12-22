@php
    $portalBase = rtrim((string) (config('services.company.portal_url') ?: 'https://www.brxagroglobal-exports.online'), '/');
    if ($portalBase === '' || str_contains($portalBase, 'localhost') || str_contains($portalBase, '127.0.0.1')) {
        $portalBase = 'https://www.brxagroglobal-exports.online';
    }
    $adminOrderUrl = $portalBase . '/admin/orders/' . $order->id;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Order Alert #{{ $order->order_number }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f8; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #2d3748; line-height: 1.6;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f4f6f8; padding: 30px 15px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" max-width="600" cellspacing="0" cellpadding="0" border="0" style="max-width: 600px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 18px rgba(0,0,0,0.06); border: 1px solid #e2e8f0;">
                    
                    <tr>
                        <td style="background: #121820; padding: 28px 36px; border-bottom: 3px solid #78a22f;">
                            <div style="font-size: 11px; font-weight: 800; color: #78a22f; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 6px;">
                                BRX AGRO GLOBAL — ORDER ALERT
                            </div>
                            <h2 style="color: #ffffff; font-size: 20px; margin: 0; font-weight: 700;">
                                New Commodity Order Placed #{{ $order->order_number }}
                            </h2>
                            <p style="color: #a0aec0; font-size: 13px; margin: 6px 0 0 0;">
                                Placed by <strong>{{ $order->customer_name }}</strong> · Direct Wholesale Contract Order
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 32px 36px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="6" border="0" style="font-size: 14px; background-color: #f8fafc; border-radius: 8px; border: 1px solid #edf2f7; margin-bottom: 24px;">
                                <tr>
                                    <td width="30%" style="color: #718096; font-weight: 600;">Customer:</td>
                                    <td width="70%" style="color: #1a202c; font-weight: 700;">{{ $order->customer_name }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #718096; font-weight: 600;">Email:</td>
                                    <td style="color: #1a202c;"><a href="mailto:{{ $order->customer_email }}" style="color: #2563eb; text-decoration: none;">{{ $order->customer_email }}</a></td>
                                </tr>
                                <tr>
                                    <td style="color: #718096; font-weight: 600;">Phone:</td>
                                    <td style="color: #1a202c;">{{ $order->customer_phone ?? 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #718096; font-weight: 600;">Shipping / Port:</td>
                                    <td style="color: #1a202c;">{{ $order->shipping_address }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #718096; font-weight: 600;">Payment Terms:</td>
                                    <td style="color: #1a202c;">{{ $order->payment_method }}</td>
                                </tr>
                                @if($order->notes)
                                <tr>
                                    <td style="color: #718096; font-weight: 600; vertical-align: top;">Notes:</td>
                                    <td style="color: #2d3748; vertical-align: top;">{{ $order->notes }}</td>
                                </tr>
                                @endif
                            </table>

                            <div style="font-size: 12px; font-weight: 700; color: #1a202c; text-transform: uppercase; margin-bottom: 8px;">Ordered Commodities &amp; Lots</div>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="8" border="0" style="border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; margin-bottom: 24px; border-collapse: collapse;">
                                <thead>
                                    <tr style="background-color: #f1f5f9; text-align: left; font-size: 11px; color: #475569; text-transform: uppercase;">
                                        <th style="padding: 8px; border-bottom: 1px solid #cbd5e1;">Commodity</th>
                                        <th style="padding: 8px; border-bottom: 1px solid #cbd5e1; text-align: center;">Qty / Lots</th>
                                        <th style="padding: 8px; border-bottom: 1px solid #cbd5e1; text-align: right;">Contract Terms</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                    <tr style="border-bottom: 1px solid #f1f5f9;">
                                        <td style="padding: 8px; font-weight: 600;">{{ $item->product_name }}</td>
                                        <td style="padding: 8px; text-align: center;">{{ $item->quantity }}</td>
                                        <td style="padding: 8px; text-align: right; color: #16a34a; font-weight: 600;">
                                            @if($item->price > 0)
                                                ${{ number_format($item->subtotal ?: ($item->price * $item->quantity), 2) }} (${{ number_format($item->price, 2) }}/MT)
                                            @else
                                                Direct Wholesale RFQ (FOB/CIF)
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div style="text-align: center; margin-top: 10px;">
                                <a href="mailto:{{ $order->customer_email }}?subject=RE: {{ urlencode('BRX Agro Global Order #' . $order->order_number) }}" style="display: inline-block; background-color: #121820; color: #ffffff; text-decoration: none; font-weight: 600; font-size: 13px; padding: 10px 18px; border-radius: 6px; margin: 4px;">
                                    Contact Customer
                                </a>
                                @if($order->customer_phone)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer_phone) }}" target="_blank" style="display: inline-block; background-color: #25d366; color: #ffffff; text-decoration: none; font-weight: 600; font-size: 13px; padding: 10px 18px; border-radius: 6px; margin: 4px;">
                                    WhatsApp Buyer
                                </a>
                                @endif
                                <a href="https://wa.me/5511958353433?text={{ urlencode('Order #' . $order->order_number . ' alert for ' . $order->customer_name) }}" target="_blank" style="display: inline-block; background-color: #78a22f; color: #ffffff; text-decoration: none; font-weight: 600; font-size: 13px; padding: 10px 18px; border-radius: 6px; margin: 4px;">
                                    Trade Desk Device (+55 11 95835-3433)
                                </a>
                                <a href="{{ $adminOrderUrl }}" style="display: inline-block; background-color: #2563eb; color: #ffffff; text-decoration: none; font-weight: 600; font-size: 13px; padding: 10px 18px; border-radius: 6px; margin: 4px;">
                                    View in Admin Portal
                                </a>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color: #edf2f7; padding: 16px 36px; text-align: center; color: #718096; font-size: 11px;">
                            Automated dispatch from BRX AGRO GLOBAL Order Execution System.
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
