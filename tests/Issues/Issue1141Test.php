<?php

namespace Issues;

class Issue1141Test extends \Mpdf\BaseMpdfTest
{

	/**
	 * @dataProvider useElements
	 */
	public function testUseResolvesCaseSensitiveIds($definitions, $uses)
	{
		$this->mpdf->WriteHTML('<svg width="20" height="20" xmlns:xlink="http://www.w3.org/1999/xlink">'
			. '<defs>' . $definitions . '</defs>' . $uses . '</svg>');

		$image = reset($this->mpdf->formobjects);
		preg_match_all('/[\d.]+ [\d.]+ [\d.]+ rg/', $image['data'], $colors);
		$this->assertSame(['1.000 0.000 0.000 rg', '0.000 0.000 1.000 rg'], $colors[0]);
	}

	public static function useElements()
	{
		return [
			[
				'<g id="eA"><rect width="10" height="10" fill="#00F"/></g>'
				. '<g id="ea"><circle cx="5" cy="5" r="5" fill="#F00"/></g>',
				'<use xlink:href="#ea"></use><use xlink:href="#eA"></use>',
			],
			[
				'<rect id="eA" width="10" height="10" fill="#00F"/>'
				. '<circle id="ea" cx="5" cy="5" r="5" fill="#F00"/>',
				'<use xlink:href="#EA"/><use xlink:href="#ea"/><use xlink:href="#eA"/>',
			],
		];
	}
}
