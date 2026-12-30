<?php

namespace Mpdf;

class PdfStringEscapingTest extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	private function render($html, array $config = [])
	{
		$mpdf = new Mpdf($config);
		$mpdf->SetCompression(false);
		$mpdf->WriteHTML($html);

		return $mpdf->Output('', 'S');
	}

	public function testLangIsEscaped()
	{
		$pdf = $this->render('<html lang="en) /Injected (lab"><body>x</body></html>', ['autoLangToFont' => true]);

		$this->assertStringContainsString('/Lang (en\) /Injected \(lab)', $pdf);
	}

	public function testAnnotationOpacityIsWrittenAsNumber()
	{
		$pdf = $this->render('<p>x</p><annotation content="x" opacity="0.5 /Injected 1" />');

		$this->assertStringContainsString('/CA 0.500', $pdf);
		$this->assertStringNotContainsString('/Injected', $pdf);
	}

	public function testFormActionIsEscaped()
	{
		$pdf = $this->render(
			'<form action="https://example.com/x)/S/JavaScript/JS(app.alert(1)" method="post">'
			. '<input type="text" name="email" value="" /> <input type="submit" name="send" value="Send" /></form>',
			['useActiveForms' => true]
		);

		$this->assertStringContainsString('/F (https://example.com/x\)/S/JavaScript/JS\(app.alert\(1\))', $pdf);
	}

	public function testDateAliasDoesNotUnescapeParentheses()
	{
		$pdf = $this->render('<p>{DATE )} {DATE Y}</p>', ['mode' => 'c']);

		$this->assertStringContainsString('{DATE \)} ' . date('Y'), $pdf);
	}

}
