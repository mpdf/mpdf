<?php

namespace Issues;

use Mpdf\Mpdf;
use setasign\Fpdi\PdfParser\Type\PdfIndirectObject;
use setasign\Fpdi\PdfParser\Type\PdfIndirectObjectReference;
use setasign\Fpdi\PdfParser\Type\PdfNumeric;

class Issue2012Test extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	/**
	 * @dataProvider protectionProvider
	 */
	public function testIndirectNumberEndsOnItsOwnLine($protected)
	{
		$mpdf = new Mpdf(['mode' => 'c']);
		if ($protected) {
			$mpdf->SetProtection(['print'], '', 'password');
		}

		// Register the object number as FPDI does when copying a reference.
		$mpdf->writePdfType(PdfIndirectObjectReference::create(1, 0));
		$mpdf->writePdfType(PdfIndirectObject::create(1, 0, PdfNumeric::create(42)));

		$this->assertMatchesRegularExpression('/\n42[ \t]*\nendobj\n\z/', $mpdf->buffer->writeToString());
	}

	/**
	 * @dataProvider protectionProvider
	 */
	public function testImportedObjectsHaveOneLineBreakBeforeEndobj($protected)
	{
		$mpdf = new Mpdf(['mode' => 'c']);
		if ($protected) {
			$mpdf->SetProtection(['print'], '', 'password');
		}

		$mpdf->setSourceFile(__DIR__ . '/../data/pdfs/ReferencesToInvalidObjects.pdf');
		$mpdf->AddPage();
		$mpdf->useTemplate($mpdf->importPage(1));
		$output = $mpdf->OutputBinaryData();

		$this->assertMatchesRegularExpression('/\/BaseFont \/Helvetica [^>]*>>\nendobj\b/', $output);
		$this->assertMatchesRegularExpression('/\/Subtype \/Form\b.*?endstream\nendobj\b/s', $output);
		// The missing font resource is copied as an indirect null object.
		$this->assertMatchesRegularExpression('/\bnull[ \t]*\nendobj\b/', $output);
	}

	public static function protectionProvider()
	{
		return [[false], [true]];
	}

}
