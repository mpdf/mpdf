<?php

namespace Issues;

class Issue2184Test extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	public function testJustifiedMultiCellWithArabicTextDoesNotWarnAndAppliesKashida()
	{
		$warnings = [];

		set_error_handler(function ($errno, $errstr, $errfile, $errline) use (&$warnings) {
			if (!(error_reporting() & $errno)) {
				return false;
			}

			$warnings[] = $errstr . ' in ' . $errfile . ':' . $errline;

			return true;
		});

		try {
			$mpdf = new \Mpdf\Mpdf(['default_font' => 'xbriyaz']);
			$mpdf->AddPage();
			$text = 'مرحبا بكم الاختبارالطويلجداجداجداجداالاختبارالطويلجداجداجداجدا';
			$mpdf->MultiCell(55, 6, $text, 0, 'J');
			$subset = isset($mpdf->CurrentFont['subset']) ? $mpdf->CurrentFont['subset'] : [];
			$pdf = $mpdf->Output('', 'S');
		} finally {
			restore_error_handler();
		}

		$this->assertSame([], $warnings, 'MultiCell raised PHP warnings: ' . implode('; ', $warnings));
		$this->assertArrayHasKey(0x0640, $subset, 'Expected kashida tatweel (U+0640) to be allocated during justified MultiCell');
		$this->assertNotEmpty($pdf);
	}

	public function testJustifiedMultiCellWithMixedTextAndDiacriticsDoesNotWarn()
	{
		$warnings = [];

		set_error_handler(function ($errno, $errstr, $errfile, $errline) use (&$warnings) {
			if (!(error_reporting() & $errno)) {
				return false;
			}

			$warnings[] = $errstr . ' in ' . $errfile . ':' . $errline;

			return true;
		});

		try {
			$mpdf = new \Mpdf\Mpdf(['default_font' => 'dejavusans']);
			$mpdf->AddPage();
			$text = 'Test مَرْحَباً بِكُمْ في اخْتِبارٍ طَويلٍ للتَّحَقُّقِ من تَبْريرِ النَّصِّ العَرَبيِّ 12345';
			$mpdf->MultiCell(55, 6, $text, 0, 'J', 0, '', 'rtl');
			$pdf = $mpdf->Output('', 'S');
		} finally {
			restore_error_handler();
		}

		$this->assertSame([], $warnings, 'MultiCell raised PHP warnings: ' . implode('; ', $warnings));
		$this->assertNotEmpty($pdf);
	}

}
