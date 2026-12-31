<?php

namespace Mpdf\Image;

use Mpdf\Mpdf;
use Mpdf\TestLogger;

class SvgExpansionTest extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	private function render($html)
	{
		$mpdf = new Mpdf();
		$mpdf->SetCompression(false);
		$mpdf->WriteHTML($html);

		return $mpdf->Output('', 'S');
	}

	private function svgImage($svg)
	{
		return '<img src="data:image/svg+xml;base64,' . base64_encode($svg) . '" />';
	}

	public function testSvgEntityExpansionIsLimited()
	{
		$entities = '';
		for ($i = 12; $i > 0; $i--) {
			$entities .= '<!ENTITY e' . chr(97 + $i) . ' "' . str_repeat('&e' . chr(96 + $i) . ';', 10) . '">';
		}
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><!ENTITY ea "aaaaaaaaaa">' . $entities . '<text x="1" y="1">&em;</text></svg>';

		$this->assertStringStartsWith('%PDF', $this->render($this->svgImage($svg)));
	}

	public function testSvgUseExpansionIsLimited()
	{
		$defs = '';
		for ($i = 7; $i > 0; $i--) {
			$defs .= '<g id="u' . $i . '">' . str_repeat('<use xlink:href="#u' . ($i - 1) . '"/>', 10) . '</g>';
		}
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="10" height="10"><use xlink:href="#u7"/><defs>' . $defs . '<rect id="u0" width="1" height="1"/></defs></svg>';

		$this->assertStringStartsWith('%PDF', $this->render($this->svgImage($svg)));
	}

	public function testSvgReferencesAreStillExpanded()
	{
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="10" height="10">'
			. '<defs><rect id="r" width="5" height="5" fill="#123456" /></defs><use xlink:href="#r" x="2" y="2"/></svg>';

		$pdf = $this->render($this->svgImage($svg));

		$this->assertStringContainsString('0.071 0.204 0.337 rg', $pdf);
	}

}
