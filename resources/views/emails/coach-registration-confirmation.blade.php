<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Alta de entrenador confirmada</title></head>
<body style="margin:0;padding:32px 12px;background:#f3f4f6;font-family:Arial,sans-serif;color:#1f2937;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr><td align="center">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#fff;border-radius:12px;overflow:hidden;">
                <tr><td style="padding:32px 24px;text-align:center;background:linear-gradient(135deg,{{ $school->primary_color ?: '#0f172a' }},{{ $school->secondary_color ?: '#3b82f6' }});color:#fff;">
                    @if ($school->logo)
                        <img src="{{ asset('storage/'.$school->logo) }}" alt="{{ $school->name }}" style="max-height:70px;max-width:180px;margin-bottom:16px;">
                    @endif
                    <h1 style="font-size:24px;">¡Alta de entrenador confirmada!</h1>
                    <p>{{ $school->name }}</p>
                </td></tr>
                <tr><td style="padding:32px;font-size:15px;line-height:1.6;">
                    <p>Hola <strong>{{ $coach->name }}</strong>,</p>
                    <p>Tu alta como entrenador en <strong>{{ $school->name }}</strong> se ha registrado correctamente.</p>
                    <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:20px;">
                        <p><strong>Entrenador:</strong> {{ $coach->full_name }}</p>
                        <p><strong>Temporada:</strong> {{ $season->season }}</p>
                    </div>
                    <p>El club gestionará tu ficha y la asignación de equipos. Esta inscripción no crea una cuenta de acceso al panel administrativo.</p>
                    <p>Si necesitas corregir tus datos, ponte en contacto con el club.</p>
                    <p>Un saludo,<br><strong>{{ $school->name }}</strong></p>
                </td></tr>
                <tr><td style="padding:20px 32px;background:#f9fafb;text-align:center;font-size:12px;color:#6b7280;">
                    {{ $school->email }} @if ($school->phone) · {{ $school->phone }} @endif
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
