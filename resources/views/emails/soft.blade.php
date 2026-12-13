<!DOCTYPE html>
<html lang="ro">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Safir Forest</title>
</head>
<body style="margin:0;padding:0;background:#f4f1eb;">
	<div style="display:none;max-height:0;overflow:hidden;opacity:0;">@yield('preheader')</div>
	<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f1eb;padding:32px 12px;">
		<tr>
			<td align="center">
				<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:20px;overflow:hidden;">
					<tr>
						<td style="padding:28px 32px 8px;font-family:Georgia,'Iowan Old Style',Palatino,serif;font-size:22px;letter-spacing:0.04em;color:#243128;">
							Safir Forest
						</td>
					</tr>
					<tr>
						<td style="padding:8px 32px 32px;font-family:'Segoe UI',Helvetica,Arial,sans-serif;font-size:16px;line-height:1.6;color:#2c2a26;">
							@yield('content')
						</td>
					</tr>
				</table>
				<p style="margin:18px 0 0;font-family:'Segoe UI',Helvetica,Arial,sans-serif;font-size:12px;line-height:1.5;color:#8a847b;">
					Safir Forest · România
				</p>
			</td>
		</tr>
	</table>
</body>
</html>
