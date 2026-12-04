<?php

namespace Mpdf;

class PDFATest extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	/**
	 * @var \Mpdf\Mpdf
	 */
	private $mpdf;

	protected function set_up()
	{
		$this->mpdf = new Mpdf();
		$this->mpdf->writeHtml('<html><body>PDFA Test</body></html>');
		$this->mpdf->PDFA = true;
		$this->mpdf->PDFAauto = true;
	}

	public function testOriginalPDFA_1B()
	{
		$output = $this->mpdf->Output(null, 'S');
		$output = preg_replace('/rdf:about="uuid:[\w-]+"/', 'rdf:about="uuid:fake-uuid"', $output);

		$expected = '   <rdf:Description rdf:about="uuid:fake-uuid" xmlns:pdfaid="http://www.aiim.org/pdfa/ns/id/" >' . "\n";
		$expected .= '    <pdfaid:part>1</pdfaid:part>' . "\n";
		$expected .= '    <pdfaid:conformance>B</pdfaid:conformance>' . "\n";
		$expected .= '    <pdfaid:amd>2005</pdfaid:amd>' . "\n";
		$expected .= '   </rdf:Description>' . "\n";

		$this->assertStringContainsString($expected, $output);
	}

	public function testPDFA_1B_DoesNotSetCatalogVersion()
	{
		$output = $this->mpdf->Output(null, 'S');

		$this->assertStringNotContainsString('/Version /1.7', $output);
	}

	public function testPDFA_2B_SetsCatalogVersion17()
	{
		$this->mpdf->PDFAversion = '2-B';

		$output = $this->mpdf->Output(null, 'S');

		$this->assertStringContainsString('/Version /1.7', $output);
	}

	public function testPDFA_3B_SetsCatalogVersion17()
	{
		$this->mpdf->PDFAversion = '3-B';

		$output = $this->mpdf->Output(null, 'S');

		$this->assertStringContainsString('/Version /1.7', $output);
	}

	public function testSvgFormXObjectHasExplicitResources()
	{
		$this->mpdf->PDFAversion = '3-B';
		$this->mpdf->WriteHTML('<svg width="10" height="10" xmlns="http://www.w3.org/2000/svg"><rect width="10" height="10" fill="#000000"/></svg>');

		$output = $this->mpdf->Output(null, 'S');

		$this->assertMatchesRegularExpression('~/Subtype /Form\s+/Resources (\d+) 0 R~', $output);
	}

	public function testSvgFormXObjectResourcesDoNotReferenceFormXObjects()
	{
		$this->mpdf->PDFAversion = '3-B';
		$this->mpdf->WriteHTML('<div style="background: linear-gradient(#000000, #ffffff);">Text</div><svg width="10" height="10" xmlns="http://www.w3.org/2000/svg"><rect width="10" height="10" fill="#000000"/></svg>');

		$output = $this->mpdf->Output(null, 'S');

		$this->assertMatchesRegularExpression('~/Subtype /Form\s+/Resources (\d+) 0 R~', $output);
		preg_match('~/Subtype /Form\s+/Resources (\d+) 0 R~', $output, $form);
		$this->assertNotSame('2', $form[1]);

		preg_match('~\n' . $form[1] . ' 0 obj\n(.*?)endobj~s', $output, $resources);
		$this->assertNotEmpty($resources);
		$this->assertStringNotContainsString('/FO', $resources[1]);
		$this->assertStringNotContainsString('/Pattern', $resources[1]);
	}

	public function testPDFA_Version_Fail()
	{
		$this->mpdf->PDFAversion = '11';
		try {
			$this->mpdf->Output(null, 'S');
		} catch (\Exception $e) {
			$this->assertSame('PDFA version (11) is not valid. (Use: 1-B, 3-B, etc.)', $e->getMessage());
		}
	}

	public function testOriginalPDFA_3B()
	{
		$this->mpdf->PDFAversion = '3-B';

		$output = $this->mpdf->Output(null, 'S');
		$output = preg_replace('/rdf:about="uuid:[\w-]+"/', 'rdf:about="uuid:fake-uuid"', $output);

		$expected = '   <rdf:Description rdf:about="uuid:fake-uuid" xmlns:pdfaid="http://www.aiim.org/pdfa/ns/id/" >' . "\n";
		$expected .= '    <pdfaid:part>3</pdfaid:part>' . "\n";
		$expected .= '    <pdfaid:conformance>B</pdfaid:conformance>' . "\n";
		$expected .= '   </rdf:Description>' . "\n";

		$this->assertStringContainsString($expected, $output);
	}

}
