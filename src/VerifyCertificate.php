<?php

namespace Spinotek\CertificateGenerator;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class VerifyCertificate
{
    public function __invoke(Request $request, ?string $code = null): Response
    {
        $query = trim((string) ($code ?? $request->query('q', $request->query('number', ''))));
        $searched = $query !== '';
        $certificate = null;

        if ($searched) {
            $certificate = Certificate::query()
                ->with(['snapshot', 'design'])
                ->where('code', $query)
                ->orWhere('certificate_number', $query)
                ->first();
        }

        $publicVariableLabels = [];
        $allowedPublic = config('certificate-generator.public_variables', []);
        if (is_array($allowedPublic) && $allowedPublic !== []) {
            $allVars = Support\VariableRegistry::all();
            foreach ($allowedPublic as $key) {
                if (is_string($key) && isset($allVars[$key])) {
                    $publicVariableLabels[$key] = $allVars[$key];
                }
            }
        }

        $status = ($searched && ! $certificate && $code !== null) ? 404 : 200;

        $clientName = trim((string) (config('certificate-generator.client.name') ?: config('app.name', 'Portal Sertifikat')));
        $clientTagline = trim((string) (config('certificate-generator.client.tagline') ?: 'Portal Verifikasi Sertifikat Resmi'));
        $clientWebsiteUrl = config('certificate-generator.client.website_url') ?: url('/');

        return response()->view('spinotek-certificates::verify', [
            'certificate' => $certificate,
            'preview' => $certificate ? $this->buildPreviewPayload($certificate) : null,
            'query' => $query,
            'searched' => $searched,
            'publicVariableLabels' => $publicVariableLabels,
            'clientName' => $clientName,
            'clientTagline' => $clientTagline,
            'clientWebsiteUrl' => $clientWebsiteUrl,
        ], $status);
    }

    /**
     * Build scaled visual preview metadata matching the certificate's issued layout snapshot.
     */
    protected function buildPreviewPayload(Certificate $certificate): array
    {
        $layout = $certificate->snapshot?->layout
            ?? $certificate->design?->layout
            ?? CertificateDesign::current();

        $width = max(1.0, (float) ($layout['page']['width'] ?? 297.0));
        $height = max(1.0, (float) ($layout['page']['height'] ?? 210.0));
        $theme = CertificateDesign::resolveTheme($layout);
        $showFrame = (bool) ($layout['frame'] ?? true);
        $fields = $certificate->templateFields();
        $qrDataUri = 'data:image/png;base64,' . base64_encode(CertificatePdf::qrImage($certificate->verificationUrl()));
        $pdfHelper = new CertificatePdf();
        $fontMetrics = CertificatePdf::createDompdf()->getFontMetrics();
        $pointsPerMillimeter = 72 / 25.4;

        $fonts = [
            'sans' => 'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
            'serif' => 'Georgia, "Times New Roman", serif',
            'mono' => 'ui-monospace, SFMono-Regular, Menlo, monospace',
        ];

        $elements = [];
        foreach ($layout['elements'] ?? [] as $el) {
            $type = $el['type'] ?? 'text';
            $elWidth = (float) ($el['width'] ?? 20);
            $elHeight = (float) ($el['height'] ?? 10);
            $base = [
                'type' => $type,
                'left' => ((float) ($el['x'] ?? 0) / $width * 100),
                'top' => ((float) ($el['y'] ?? 0) / $height * 100),
                'width' => ($elWidth / $width * 100),
                'height' => ($elHeight / $height * 100),
            ];

            if ($type === 'qr') {
                $elements[] = $base + [
                    'src' => $qrDataUri,
                    'border' => (! $theme['legacy'] && $showFrame)
                        ? ((0.25 / $width * 100) . 'cqw solid ' . $theme['accent'])
                        : 'none',
                ];
                continue;
            }

            if ($type === 'image') {
                $elements[] = $base + [
                    'src' => (string) ($el['image'] ?? ''),
                    'label' => (string) ($el['label'] ?? 'Gambar'),
                ];
                continue;
            }

            $text = $type === 'variable'
                ? (string) ($fields[$el['field'] ?? ''] ?? '')
                : (string) ($el['text'] ?? '');

            $fontKey = $el['font'] ?? 'sans';
            $fontSize = $pdfHelper->fitText(
                $fontMetrics,
                CertificatePdf::fontFamilyName($fontKey),
                $text,
                (float) ($el['font_size'] ?? 12),
                $elWidth * $pointsPerMillimeter,
                $elHeight * $pointsPerMillimeter
            );
            $color = CertificateDesign::isHexColor($el['color'] ?? null)
                ? $el['color']
                : $theme['text'];

            $elements[] = $base + [
                'text' => $text,
                'fontFamily' => $fonts[$fontKey] ?? $fonts['sans'],
                'fontSizeCqw' => ($fontSize * 25.4 / 72 / $width * 100),
                'align' => in_array($el['align'] ?? '', ['center', 'right'], true) ? $el['align'] : 'left',
                'color' => $color,
            ];
        }

        return [
            'width' => $width,
            'height' => $height,
            'background' => $layout['background'] ?? null,
            'theme' => $theme,
            'showFrame' => $showFrame,
            'frameLines' => CertificateDesign::frameLines($width, $height),
            'elements' => $elements,
        ];
    }
}
