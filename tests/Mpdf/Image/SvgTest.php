<?php

namespace Mpdf\Image;

use Mockery;
use Mpdf\CssManager;
use Mpdf\Color\ColorConverter;
use Mpdf\Language\LanguageToFont;
use Mpdf\Language\ScriptToLanguage;
use Mpdf\Mpdf;
use Mpdf\Otl;
use Mpdf\SizeConverter;

class SvgTest extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	/**
	 * @var \Mpdf\Image\Svg
	 */
	private $svg;

	private $sizeConverter;

	private $colorConverter;

	protected function set_up()
	{
		parent::set_up();

		$mpdf = Mockery::mock(Mpdf::class);

		$mpdf->shouldIgnoreMissing();
		$mpdf->shouldReceive('AddExtGState')->andReturn(1);

		$mpdf->img_dpi = 72;
		$mpdf->PDFAXwarnings = [];

		$otl = Mockery::mock(Otl::class);
		$cssManager = Mockery::mock(CssManager::class);
		$imageProcessor = Mockery::mock(ImageProcessor::class);
		$this->sizeConverter = Mockery::mock(SizeConverter::class);
		$this->colorConverter = Mockery::mock(ColorConverter::class);
		$languageToFontInterface = Mockery::mock(LanguageToFont::class);
		$scriptToLanguageInterface = Mockery::mock(ScriptToLanguage::class);

		$this->svg = new Svg(
			$mpdf,
			$otl,
			$cssManager,
			$imageProcessor,
			$this->sizeConverter,
			$this->colorConverter,
			$languageToFontInterface,
			$scriptToLanguageInterface
		);
	}

	protected function tear_down()
	{
		parent::tear_down();

		Mockery::close();
	}

	public function testSvgImage()
	{
		$data = file_get_contents(__DIR__ . '/../../data/img/demo.svg');

		$this->sizeConverter->shouldReceive('convert')->twice()->andReturn(0);
		$this->colorConverter->shouldReceive('convert')->times(140)->andReturn(0);

		$this->svg->ImageSVG($data);
	}

	public function testLogoManageroneSvgImage()
	{
		$data = file_get_contents(__DIR__ . '/../../data/img/logo_managerone.svg');

		$this->sizeConverter->shouldReceive('convert')->times(2)->andReturn(0);
		$this->colorConverter->shouldReceive('convert')->times(1)->andReturn(0);

		$this->svg->ImageSVG($data);
	}

	public function testLogoLivingparisianSvgImage()
	{
		$data = file_get_contents(__DIR__ . '/../../data/img/logo_livingparisian.svg');

		$this->colorConverter->shouldReceive('convert')->times(28)->andReturn(0);

		$this->svg->ImageSVG($data);
	}

	/**
	 * @dataProvider zeroRadiusArcProvider
	 */
	public function testZeroRadiusArcRendersAsLine($arcPath, $linePath)
	{
		$this->sizeConverter->shouldReceive('convert')->andReturn(7.935);
		$this->colorConverter->shouldReceive('convert')->andReturn(0);

		$svg = '<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" overflow="hidden"><path d="%s"/></svg>';
		$expected = $this->svg->ImageSVG(sprintf($svg, $linePath));
		$actual = $this->svg->ImageSVG(sprintf($svg, $arcPath));

		$this->assertSame($expected['data'], $actual['data']);
	}

	public static function zeroRadiusArcProvider()
	{
		return [
			'zero horizontal radius' => ['M5 5 a0 10 0 0 1 10 5', 'M5 5 L15 10'],
			'zero vertical radius' => ['M5 5 A10 0 0 0 1 15 10', 'M5 5 L15 10'],
			'both radii zero' => ['M5 5 a0 0 0 0 1 10 5', 'M5 5 L15 10'],
			'repeated relative arcs and continuation' => ['M5 5 a0 10 0 0 1 10 5 10 0 30 1 0 -3 4 l2 -1', 'M5 5 L15 10 12 14 14 13'],
			'repeated absolute arcs and continuation' => ['M5 5 A0 10 0 0 1 15 10 0 0 0 0 1 12 14 l2 -1', 'M5 5 L15 10 12 14 14 13'],
			'coincident endpoints' => ['M5 5 A0 10 0 0 1 5 5 l2 -1', 'M5 5 L7 4'],
			'overflow and continuation' => ['M5 5 a0 10 0 0 1 35 35 l-20 -20', 'M5 5 L40 40 20 20'],
		];
	}

}
