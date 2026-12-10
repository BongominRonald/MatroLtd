<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password — BRX AGRO GLOBAL</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f8; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #2d3748; line-height: 1.6;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f4f6f8; padding: 30px 15px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 600px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 18px rgba(0,0,0,0.06); border: 1px solid #e2e8f0;">
                    <tr>
                        <td style="background: linear-gradient(135deg, #121820 0%, #1a232f 100%); padding: 32px 36px; text-align: center; border-bottom: 3px solid #78a22f;">
                            <div style="display: inline-block; background-color: #78a22f; color: #ffffff; font-weight: 800; font-size: 14px; letter-spacing: 2px; padding: 4px 12px; border-radius: 4px; text-transform: uppercase; margin-bottom: 12px;">
                                BRX AGRO GLOBAL
                            </div>
                            <h1 style="color: #ffffff; font-size: 22px; margin: 0; font-weight: 700; letter-spacing: -0.5px;">
                                Reset Your Password
                            </h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 36px 36px 28px 36px;">
                            <p style="font-size: 16px; margin: 0 0 16px 0; color: #1a202c;">
                                Dear <strong>{{ $user->name }}</strong>,
                            </p>
                            <p style="font-size: 14px; margin: 0 0 20px 0; color: #4a5568;">
                                We received a request to reset the password for your BRX Agro Global buyer account. Click the button below to choose a new password.
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin: 0 0 24px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $resetUrl }}" target="_blank" rel="noopener noreferrer" style="display: inline-block; background-color: #78a22f; color: #ffffff; text-decoration: none; font-weight: 700; font-size: 14px; padding: 12px 28px; border-radius: 6px; box-shadow: 0 2px 6px rgba(120, 162, 47, 0.3);">
                                            Reset My Password
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <div style="background-color: #f8fafc; border-radius: 8px; border: 1px solid #edf2f7; padding: 16px 18px; margin-bottom: 24px;">
                                <div style="font-size: 12px; font-weight: 700; color: #718096; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px;">
                                    Link expiration
                                </div>
                                <div style="font-size: 13px; color: #2d3748;">
                                    This link expires in {{ $expiresInMinutes }} minutes and can only be used once.
                                </div>
                            </div>

                            <p style="font-size: 13px; color: #718096; margin: 0 0 20px 0;">
                                If the button does not work, copy and paste this address into your browser:
                            </p>
                            <p style="font-size: 12px; word-break: break-all; margin: 0 0 24px 0;">
                                <a href="{{ $resetUrl }}" style="color: #157347; text-decoration: underline;">{{ $resetUrl }}</a>
                            </p>

                            <div style="background-color: #fff8e6; border-left: 4px solid #ca8a04; padding: 14px 18px; border-radius: 4px;">
                                <div style="font-weight: 700; color: #92660a; font-size: 13px; margin-bottom: 4px;">Did not request this?</div>
                                <div style="font-size: 13px; color: #4a5568;">
                                    You can safely ignore this email. Your password will not change until you open the link above and create a new one. If you are concerned about your account, contact our trade desk.
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color: #121820; padding: 24px 36px; text-align: center; border-top: 1px solid #2d3748; color: #a0aec0; font-size: 12px;">
                            <div style="font-weight: 700; color: #ffffff; margin-bottom: 4px;">
                                BRX AGRO GLOBAL IMPORTAÇÃO E EXPORTAÇÃO LTDA
                            </div>
                            <div style="margin-bottom: 8px;">
                                CNPJ: 38.471.480/0001-41 · Av. Brig. Faria Lima, 3064, São Paulo - SP, Brasil
                            </div>
                            <div style="font-size: 11px; color: #a0aec0;">
                                WhatsApp: <a href="https://wa.me/5511958353433" style="color: #4ade80; text-decoration: none; font-weight: bold;">+55 11 95835-3433</a> · Email: <a href="mailto:brxagroglobal@gmail.com" style="color: #4ade80; text-decoration: none;">brxagroglobal@gmail.com</a>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
