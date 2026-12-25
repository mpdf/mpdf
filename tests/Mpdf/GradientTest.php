<?php

namespace Mpdf;

class GradientTest extends BaseMpdfTest
{

	/**
	 * @dataProvider provideRepeatedGradients
	 */
	public function testIdenticalGradientsAreWrittenOnce($gradient, $shadings)
	{
		$pdf = $this->getPdf($this->getTable(array_fill(0, 20, $gradient)));

		$this->assertSame($shadings, substr_count($pdf, '/ShadingType'));
		$this->assertSame(20, substr_count($pdf, '/Sh1 sh'));
	}

	public function provideRepeatedGradients()
	{
		return [
			'linear' => ['linear-gradient(to bottom, #ffffff, #d0d8e8)', 1],
			'radial' => ['radial-gradient(#ffffff, #d0d8e8)', 1],
			'repeating' => ['repeating-linear-gradient(left, #ffffff, #d0d8e8 20%)', 1],
			'transparent' => ['linear-gradient(to right, rgba(0, 80, 160, 0.1), rgba(0, 80, 160, 0.7))', 2],
		];
	}

	public function testDifferentGradientsAreNotShared()
	{
		$gradients = [
			'linear-gradient(to bottom, #ffffff, #d0d8e8)',
			'linear-gradient(to right, #ffffff, #d0d8e8)',
			'linear-gradient(to bottom, #ffffff, #d0d8e9)',
			'linear-gradient(to bottom, #ffffff, #d0d8e8 30%, #d0d8e8)',
			'linear-gradient(to bottom, #ffffff, rgba(208, 216, 232, 0.5))',
			'linear-gradient(to bottom, #ffffff, rgba(208, 216, 232, 0.6))',
			'radial-gradient(#ffffff, #d0d8e8)',
		];

		$pdf = $this->getPdf($this->getTable($gradients));

		foreach (array_keys($gradients) as $i) {
			$this->assertSame(1, substr_count($pdf, '/Sh' . ($i + 1) . ' sh'));
		}
	}

	public function testImageMaskKeepsItsOwnGradient()
	{
		$gradient = 'linear-gradient(to bottom, #ffffff, rgba(208, 216, 232, 0.5))';
		$image = '<img src="' . __DIR__ . '/../data/img/issue1609.png" width="40" style="gradient-mask: ' . $gradient . '" />';

		$pdf = $this->getPdf($this->getTable([$gradient, $gradient]) . $image . $image);

		$this->assertSame(2, substr_count($pdf, '/TGS1 gs /Sh1 sh'));
		$this->assertSame(1, preg_match_all('~/TGS2 gs /I\d+ Do~', $pdf));
		$this->assertSame(1, preg_match_all('~/TGS3 gs /I\d+ Do~', $pdf));
	}

	private function getTable(array $gradients)
	{
		$html = '<table>';
		foreach ($gradients as $i => $gradient) {
			$html .= '<tr><td style="background: ' . $gradient . '">Row ' . $i . '</td></tr>';
		}

		return $html . '</table>';
	}

	private function getPdf($html)
	{
		$this->mpdf->SetCompression(false);
		$this->mpdf->WriteHTML($html);

		return $this->mpdf->OutputBinaryData();
	}

}
